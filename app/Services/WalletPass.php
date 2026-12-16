<?php

namespace App\Services;

use App\Enums\NfcMode;
use App\Models\Card;
use App\Models\NfcProfile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

/**
 * Builds a card's Apple Wallet pass (.pkpass).
 *
 * The pass is a "generic" pass: the holder's name large, their role beneath
 * it, email and phone along the bottom, and a QR code that opens the card's
 * own page. The QR carries ?via=wallet, which is how Insights tells a scan of
 * the Wallet pass apart from a tap of the physical card. Every link the card
 * serves goes on the back of the pass.
 *
 * Built fresh on every download from what the card holds right now - nothing
 * is stored - and signed with the Pass Type ID certificate configured in
 * config/wallet.php. No certificate, no pass: isConfigured() is false and
 * every entry point hides itself.
 *
 * Apple's format, in short: a zip holding pass.json, the images, a
 * manifest.json of every file's SHA-1, and `signature` - a detached CMS
 * signature of manifest.json made with the pass certificate, with Apple's
 * WWDR intermediate included in the chain.
 */
class WalletPass
{
    public const MIME = 'application/vnd.apple.pkpass';

    public function isConfigured(): bool
    {
        $c = config('wallet');

        return filled($c['pass_type_id'] ?? null)
            && filled($c['team_id'] ?? null)
            && $this->readable($c['certificate'] ?? null)
            && $this->readable(($c['key'] ?? null) ?: ($c['certificate'] ?? null))
            && $this->readable($c['wwdr'] ?? null);
    }

    /** Can this card be turned into a pass at all? */
    public function supports(Card $card): bool
    {
        return $this->details($card) !== null;
    }

    /** True when the button should be shown for this card. */
    public function availableFor(Card $card): bool
    {
        return $this->isConfigured() && $this->supports($card);
    }

    /** The finished .pkpass file, as bytes. */
    public function build(Card $card): string
    {
        $details = $this->details($card);

        if ($details === null || ! $this->isConfigured()) {
            throw new RuntimeException('This card cannot be turned into a Wallet pass.');
        }

        $files = ['pass.json' => json_encode($this->passJson($card, $details), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]
            + $this->images($details);

        $manifest = json_encode(array_map('sha1', $files), JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

        $dir = $this->tempDir();

        try {
            file_put_contents($dir.'/manifest.json', $manifest);
            $signature = $this->sign($dir.'/manifest.json', $dir.'/signature');

            $zipPath = $dir.'/pass.pkpass';
            $zip = new ZipArchive();

            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException('Could not create the pass archive.');
            }

            foreach ($files as $name => $bytes) {
                $zip->addFromString($name, $bytes);
            }
            $zip->addFromString('manifest.json', $manifest);
            $zip->addFromString('signature', $signature);
            $zip->close();

            return (string) file_get_contents($zipPath);
        } finally {
            $this->removeDir($dir);
        }
    }

    /**
     * What goes on the pass, normalised from whichever kind of card this is.
     * Profile cards use their profile page; Contact cards use the same merged
     * details their .vcf is built from. Other modes have no person to show.
     *
     * @return array{name: string, role: string, email: string, phone: string, about: string, photo: string, color: string, links: list<array{0: string, 1: string}>}|null
     */
    public function details(Card $card): ?array
    {
        if ($card->nfcMode() === NfcMode::Profile) {
            $p = $card->profile;

            if (! $p || ! $p->isMeaningful()) {
                return null;
            }

            return [
                'name'  => trim((string) $p->display_name),
                'role'  => trim((string) $p->headline),
                'email' => trim((string) $p->email),
                'phone' => trim((string) $p->phone),
                'about' => trim((string) $p->tagline),
                'photo' => (string) $p->avatar_path,
                'color' => $p->brandColor(),
                'links' => $card->activeNfcLinks()->get()
                    ->map(fn ($l) => [trim((string) $l->title) ?: 'Link', trim((string) $l->url)])
                    ->filter(fn ($l) => $l[1] !== '' && LinkPlatform::safeHref($l[1]) !== '#')
                    ->values()->all(),
            ];
        }

        if ($card->nfcMode() === NfcMode::Contact && ($contact = ContactCard::for($card))) {
            $d = $contact->details;
            $name = $d->displayName() ?: (string) $d->company;
            $role = implode(', ', array_filter([
                trim((string) $d->job_title),
                $d->displayName() !== '' ? trim((string) $d->company) : '',
            ]));

            $links = [];
            foreach ($d->socials() as $label => $url) {
                $links[] = [$label, $url];
            }
            if ((string) $d->website !== '') {
                $links[] = ['Website', (string) $d->website];
            }
            foreach ($contact->urls as $url) {
                $links[] = ['Link', $url];
            }

            return [
                'name'  => $name,
                'role'  => $role,
                'email' => (string) (array_values($d->emails())[0] ?? ''),
                'phone' => (string) (array_values($d->phones())[0] ?? ''),
                'about' => '',
                'photo' => (string) $d->photo_path,
                'color' => $card->profile?->brandColor() ?? NfcProfile::DEFAULT_BRAND_COLOR,
                'links' => array_values(array_filter($links, fn ($l) => LinkPlatform::safeHref($l[1]) !== '#')),
            ];
        }

        return null;
    }

    /** @return array<string, mixed> */
    private function passJson(Card $card, array $d): array
    {
        $secondary = $d['role'] !== '' ? [['key' => 'role', 'label' => 'Role', 'value' => $d['role']]] : [];

        $auxiliary = array_values(array_filter([
            $d['email'] !== '' ? ['key' => 'email', 'label' => 'Email', 'value' => $d['email']] : null,
            $d['phone'] !== '' ? ['key' => 'phone', 'label' => 'Phone', 'value' => $d['phone']] : null,
        ]));

        $back = [];
        if ($d['about'] !== '') {
            $back[] = ['key' => 'about', 'label' => 'About', 'value' => $d['about']];
        }
        foreach (array_slice($d['links'], 0, 12) as $i => [$label, $url]) {
            $back[] = ['key' => 'link'.$i, 'label' => $label, 'value' => $url];
        }
        $back[] = ['key' => 'card', 'label' => 'Digital card', 'value' => $card->nfcUrl()];
        $back[] = ['key' => 'by', 'label' => 'Made with', 'value' => 'ViteSEO NFC Cards'];

        return [
            'formatVersion'      => 1,
            'passTypeIdentifier' => (string) config('wallet.pass_type_id'),
            'teamIdentifier'     => (string) config('wallet.team_id'),
            'serialNumber'       => $card->public_id,
            'organizationName'   => (string) config('wallet.organization'),
            'description'        => $d['name'].' - digital business card',
            'logoText'           => (string) config('wallet.organization'),
            'foregroundColor'    => 'rgb(255, 255, 255)',
            'labelColor'         => 'rgb(186, 230, 226)',
            'backgroundColor'    => $this->rgb($d['color']),
            'sharingProhibited'  => false,
            'generic'            => array_filter([
                'primaryFields'   => [['key' => 'name', 'label' => 'Name', 'value' => $d['name']]],
                'secondaryFields' => $secondary,
                'auxiliaryFields' => $auxiliary,
                'backFields'      => $back,
            ]),
            'barcodes' => [[
                'format'          => 'PKBarcodeFormatQR',
                'message'         => $card->nfcUrl().'?via=wallet',
                'messageEncoding' => 'iso-8859-1',
                'altText'         => 'Scan to open my card',
            ]],
        ];
    }

    /** @return array<string, string> filename => PNG bytes */
    private function images(array $d): array
    {
        $images = [
            'icon.png'    => $this->mark(29),
            'icon@2x.png' => $this->mark(58),
            'icon@3x.png' => $this->mark(87),
            'logo.png'    => $this->mark(50),
            'logo@2x.png' => $this->mark(100),
        ];

        $disk = Storage::disk('public');

        if ($d['photo'] !== '' && $disk->exists($d['photo'])) {
            $source = @imagecreatefromstring((string) $disk->get($d['photo']));

            if ($source instanceof \GdImage) {
                $images['thumbnail.png'] = $this->square($source, 90);
                $images['thumbnail@2x.png'] = $this->square($source, 180);
            }
        }

        return $images;
    }

    /**
     * The ViteSEO mark - a teal rounded square with a dark V - drawn at 4x and
     * scaled down, which is how GD gets clean edges without anti-aliased
     * primitives.
     */
    private function mark(int $size): string
    {
        $s = $size * 4;
        $big = imagecreatetruecolor($s, $s);
        imagesavealpha($big, true);
        imagealphablending($big, false);
        imagefill($big, 0, 0, imagecolorallocatealpha($big, 0, 0, 0, 127));
        imagealphablending($big, true);

        $teal = imagecolorallocate($big, 0x4f, 0xdb, 0xd7);
        $ink = imagecolorallocate($big, 0x0a, 0x2e, 0x34);
        $r = (int) round($s * 0.24);

        imagefilledrectangle($big, $r, 0, $s - $r - 1, $s - 1, $teal);
        imagefilledrectangle($big, 0, $r, $s - 1, $s - $r - 1, $teal);
        foreach ([[$r, $r], [$s - $r - 1, $r], [$r, $s - $r - 1], [$s - $r - 1, $s - $r - 1]] as [$cx, $cy]) {
            imagefilledellipse($big, $cx, $cy, $r * 2, $r * 2, $teal);
        }

        // The V: two strokes with round ends, from the same geometry as the
        // SVG mark on the site (M12 13 l8 15 8-15 on a 40-unit square).
        $u = $s / 40;
        $w = (int) round(3.4 * $u);
        $points = [[12 * $u, 13 * $u], [20 * $u, 28 * $u], [28 * $u, 13 * $u]];
        imagesetthickness($big, $w);
        imageline($big, (int) $points[0][0], (int) $points[0][1], (int) $points[1][0], (int) $points[1][1], $ink);
        imageline($big, (int) $points[1][0], (int) $points[1][1], (int) $points[2][0], (int) $points[2][1], $ink);
        imagesetthickness($big, 1);
        foreach ($points as [$x, $y]) {
            imagefilledellipse($big, (int) $x, (int) $y, $w, $w, $ink);
        }

        $out = imagecreatetruecolor($size, $size);
        imagesavealpha($out, true);
        imagealphablending($out, false);
        imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
        imagecopyresampled($out, $big, 0, 0, 0, 0, $size, $size, $s, $s);

        return $this->png($out);
    }

    /** A centre-cropped square of the photo. */
    private function square(\GdImage $src, int $size): string
    {
        $w = imagesx($src);
        $h = imagesy($src);
        $side = min($w, $h);
        $out = imagecreatetruecolor($size, $size);
        imagecopyresampled($out, $src, 0, 0, (int) (($w - $side) / 2), (int) (($h - $side) / 2), $size, $size, $side, $side);

        return $this->png($out);
    }

    private function png(\GdImage $image): string
    {
        ob_start();
        imagepng($image);

        return (string) ob_get_clean();
    }

    /** Detached CMS signature of the manifest, DER-encoded, chain included. */
    private function sign(string $manifestPath, string $signaturePath): string
    {
        $c = config('wallet');
        $certificate = openssl_x509_read((string) file_get_contents($c['certificate']));
        $key = openssl_pkey_get_private(
            (string) file_get_contents(($c['key'] ?? null) ?: $c['certificate']),
            (string) ($c['key_password'] ?? '')
        );

        if ($certificate === false || $key === false) {
            throw new RuntimeException('The Wallet certificate or key could not be read.');
        }

        $signed = openssl_cms_sign(
            $manifestPath,
            $signaturePath,
            $certificate,
            $key,
            [],
            OPENSSL_CMS_DETACHED | OPENSSL_CMS_BINARY,
            OPENSSL_ENCODING_DER,
            $c['wwdr'],
        );

        if (! $signed) {
            throw new RuntimeException('Signing the Wallet pass failed: '.openssl_error_string());
        }

        return (string) file_get_contents($signaturePath);
    }

    private function rgb(string $hex): string
    {
        [$r, $g, $b] = sscanf(preg_match('/^#[0-9a-fA-F]{6}$/', $hex) ? $hex : NfcProfile::DEFAULT_BRAND_COLOR, '#%02x%02x%02x');

        return "rgb({$r}, {$g}, {$b})";
    }

    private function readable(?string $path): bool
    {
        return is_string($path) && $path !== '' && is_file($path) && is_readable($path);
    }

    private function tempDir(): string
    {
        $dir = sys_get_temp_dir().'/pkpass-'.bin2hex(random_bytes(8));

        if (! mkdir($dir, 0700) && ! is_dir($dir)) {
            throw new RuntimeException('Could not create a working directory for the pass.');
        }

        return $dir;
    }

    private function removeDir(string $dir): void
    {
        foreach (glob($dir.'/*') ?: [] as $file) {
            @unlink($file);
        }
        @rmdir($dir);
    }
}
