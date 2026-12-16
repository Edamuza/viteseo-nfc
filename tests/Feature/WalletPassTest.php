<?php

namespace Tests\Feature;

use App\Models\Card;
use App\Models\CardEvent;
use App\Services\CardGenerationService;
use App\Services\WalletPass;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use ZipArchive;

/**
 * Apple Wallet passes. Signed here with a throwaway self-signed certificate:
 * Apple's own is never in the repo, and what these pin is the format - the
 * manifest matches every file and the signature verifies over the manifest.
 */
class WalletPassTest extends TestCase
{
    use RefreshDatabase;

    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dir = sys_get_temp_dir().'/wallet-test-'.bin2hex(random_bytes(4));
        mkdir($this->dir);
    }

    protected function tearDown(): void
    {
        array_map('unlink', glob($this->dir.'/*') ?: []);
        @rmdir($this->dir);
        parent::tearDown();
    }

    private function configureSigning(): void
    {
        foreach (['pass', 'wwdr'] as $name) {
            $key = openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
            $csr = openssl_csr_new(['commonName' => $name.' test'], $key);
            $cert = openssl_csr_sign($csr, null, $key, 1);
            openssl_x509_export_to_file($cert, $this->dir."/{$name}-cert.pem");
            openssl_pkey_export_to_file($key, $this->dir."/{$name}-key.pem");
        }

        config([
            'wallet.pass_type_id' => 'pass.test.nfc',
            'wallet.team_id'      => 'TEAM123456',
            'wallet.certificate'  => $this->dir.'/pass-cert.pem',
            'wallet.key'          => $this->dir.'/pass-key.pem',
            'wallet.wwdr'         => $this->dir.'/wwdr-cert.pem',
        ]);
    }

    private function profileCard(): Card
    {
        $card = app(CardGenerationService::class)->generate(1)->first();
        $card->forceFill(['nfc_mode' => 'profile'])->save();
        $card->profile()->save($card->profile()->make([
            'display_name' => 'Uriel Papa',
            'headline'     => 'Builder, ViteSEO',
            'email'        => 'hi@example.com',
        ]));
        $card->nfcLinks()->create(['title' => 'Website', 'url' => 'https://example.com', 'sort_order' => 1, 'is_active' => true]);

        return $card->fresh();
    }

    public function test_without_a_certificate_the_feature_is_hidden_and_404s(): void
    {
        $card = $this->profileCard();

        $this->assertFalse(app(WalletPass::class)->isConfigured());
        $this->get('/n/'.$card->public_id)->assertOk()->assertDontSee('Add to Apple Wallet');
        $this->get('/n/'.$card->public_id.'/wallet.pkpass')->assertNotFound();
    }

    public function test_a_signed_pass_is_served_with_a_matching_manifest_and_valid_signature(): void
    {
        $this->configureSigning();
        $card = $this->profileCard();

        $this->get('/n/'.$card->public_id)->assertSee('Add to Apple Wallet');

        $response = $this->get('/n/'.$card->public_id.'/wallet.pkpass')
            ->assertOk()
            ->assertHeader('Content-Type', WalletPass::MIME);

        file_put_contents($this->dir.'/p.pkpass', $response->getContent());
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($this->dir.'/p.pkpass'));

        $pass = json_decode($zip->getFromName('pass.json'), true);
        $this->assertSame('pass.test.nfc', $pass['passTypeIdentifier']);
        $this->assertSame($card->public_id, $pass['serialNumber']);
        $this->assertSame('Uriel Papa', $pass['generic']['primaryFields'][0]['value']);
        $this->assertSame($card->nfcUrl().'?via=wallet', $pass['barcodes'][0]['message']);
        $this->assertContains('https://example.com', array_column($pass['generic']['backFields'], 'value'));

        $manifest = json_decode($zip->getFromName('manifest.json'), true);
        foreach (['pass.json', 'icon.png', 'icon@2x.png', 'logo.png'] as $file) {
            $this->assertSame(sha1($zip->getFromName($file)), $manifest[$file], $file);
        }

        // The signature is a detached DER CMS over manifest.json.
        file_put_contents($this->dir.'/manifest.json', $zip->getFromName('manifest.json'));
        file_put_contents($this->dir.'/signature', $zip->getFromName('signature'));
        $zip->close();
        // For a detached signature PHP takes the signed content as the input
        // and the signature as $sigfile.
        $this->assertTrue(openssl_cms_verify(
            $this->dir.'/manifest.json', OPENSSL_CMS_NOVERIFY | OPENSSL_CMS_BINARY | OPENSSL_CMS_DETACHED,
            null, [], null, null, null, $this->dir.'/signature', OPENSSL_ENCODING_DER,
        ), (string) openssl_error_string());

        $this->assertSame(CardEvent::WALLET_ADD, CardEvent::where('type', CardEvent::WALLET_ADD)->sole()->type);
    }

    public function test_a_card_with_no_person_on_it_gets_no_pass(): void
    {
        $this->configureSigning();
        $card = app(CardGenerationService::class)->generate(1)->first();

        $this->get('/n/'.$card->public_id.'/wallet.pkpass')->assertNotFound();
    }
}
