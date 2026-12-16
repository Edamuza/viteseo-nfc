<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

/**
 * The commit this server is running, as plain text.
 *
 * Written by the deploy agent (deploy/nfc-deploy.sh) after every successful
 * deploy; read by CI, which waits for the commit it promoted to appear here
 * before it calls a run green. The repository is public, so the commit id
 * reveals nothing that is not already public.
 */
class DeployVersionController extends Controller
{
    public const FILE = 'app/deployed-sha';

    public function __invoke(): Response
    {
        $sha = trim((string) @file_get_contents(storage_path(self::FILE)));

        return response(preg_match('/^[0-9a-f]{40}$/', $sha) === 1 ? $sha : 'unknown', 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Cache-Control' => 'no-store, max-age=0',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
