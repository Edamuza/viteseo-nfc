<?php

namespace App\Services;

use App\Enums\NfcMode;
use App\Models\Card;
use Illuminate\Support\Facades\Storage;

/**
 * Square PNG icons for a card: the home-screen app icon, and the marks on
 * its Apple Wallet pass.
 *
 * A card's app icon is its owner's photo when there is one - that is what
 * makes a saved card recognisable among a phone's apps - and the ViteSEO mark
 * otherwise. App icons are full-bleed and opaque: the phone rounds the corners
 * itself, and iOS paints any transparent pixel black.
 */
class CardIcon
{
    public const APP_SIZES = [180, 192, 512];

    /** The photo shown for this card, if any: the storage path on the public disk. */
    public function photoPath(Card $card): ?string
    {
        $path = $card->nfcMode() === NfcMode::Contact
            ? ((string) $card->contactProfile?->photo_path ?: (string) $card->profile?->avatar_path)
            : (string) $card->profile?->avatar_path;

        return $path !== '' && Storage::disk('public')->exists($path) ? $path : null;
    }

    public function appIcon(Card $card, int $size): string
    {
        $path = $this->photoPath($card);

        if ($path !== null) {
            $source = @imagecreatefromstring((string) Storage::disk('public')->get($path));

            if ($source instanceof \GdImage) {
                return $this->square($source, $size);
            }
        }

        return $this->mark($size, rounded: false);
    }

    /**
     * The ViteSEO mark - a teal square with a dark V - drawn at 4x and scaled
     * down, which is how GD gets clean edges without anti-aliased primitives.
     * Rounded with transparent corners for Wallet; full-bleed for app icons.
     */
    public function mark(int $size, bool $rounded = true): string
    {
        $s = $size * 4;
        $big = imagecreatetruecolor($s, $s);
        imagesavealpha($big, true);
        imagealphablending($big, false);
        imagefill($big, 0, 0, imagecolorallocatealpha($big, 0, 0, 0, 127));
        imagealphablending($big, true);

        $teal = imagecolorallocate($big, 0x4f, 0xdb, 0xd7);
        $ink = imagecolorallocate($big, 0x0a, 0x2e, 0x34);

        if ($rounded) {
            $r = (int) round($s * 0.24);
            imagefilledrectangle($big, $r, 0, $s - $r - 1, $s - 1, $teal);
            imagefilledrectangle($big, 0, $r, $s - 1, $s - $r - 1, $teal);
            foreach ([[$r, $r], [$s - $r - 1, $r], [$r, $s - $r - 1], [$s - $r - 1, $s - $r - 1]] as [$cx, $cy]) {
                imagefilledellipse($big, $cx, $cy, $r * 2, $r * 2, $teal);
            }
        } else {
            imagefilledrectangle($big, 0, 0, $s - 1, $s - 1, $teal);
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

    /** A centre-cropped square of a photo. */
    public function square(\GdImage $src, int $size): string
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
}
