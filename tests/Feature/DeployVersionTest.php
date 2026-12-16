<?php

namespace Tests\Feature;

use App\Http\Controllers\Public\DeployVersionController;
use Tests\TestCase;

class DeployVersionTest extends TestCase
{
    private string $file;

    protected function setUp(): void
    {
        parent::setUp();
        $this->file = storage_path(DeployVersionController::FILE);
        @unlink($this->file);
    }

    protected function tearDown(): void
    {
        @unlink($this->file);
        parent::tearDown();
    }

    public function test_it_reports_the_deployed_commit_uncached(): void
    {
        file_put_contents($this->file, str_repeat('a1', 20)."\n");

        $response = $this->get('/deploy/version')->assertOk();

        $this->assertSame(str_repeat('a1', 20), $response->getContent());
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $this->assertStringStartsWith('text/plain', (string) $response->headers->get('Content-Type'));
    }

    public function test_it_never_echoes_anything_but_a_commit_id(): void
    {
        $this->get('/deploy/version')->assertOk()->assertSee('unknown');

        file_put_contents($this->file, '<script>alert(1)</script>');
        $this->get('/deploy/version')->assertOk()->assertSee('unknown')->assertDontSee('<script>', false);
    }
}
