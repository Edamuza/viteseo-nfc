<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_the_home_page_is_the_landing_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('public.landing')
            ->assertSee('<link rel="canonical" href="'.url('/').'">', false);
    }

    public function test_the_old_preview_address_redirects_home(): void
    {
        $this->get('/landing')->assertStatus(301)->assertRedirect('/');
    }

    public function test_desktop_and_mobile_navigation_link_to_each_section(): void
    {
        $page = $this->homePage();

        foreach (['how-it-works', 'card-types', 'themes', 'add-card', 'setup'] as $id) {
            $this->assertCount(1, $page->query("//section[@id='{$id}']"), $id);
            foreach (['site-nav', 'mobile-menu'] as $menu) {
                $this->assertCount(1, $page->query("//*[@id='{$menu}']//nav//a[@href='#{$id}']"), "{$menu} link to #{$id}");
            }
        }
    }

    public function test_every_add_my_card_link_opens_the_add_card_page(): void
    {
        $page = $this->homePage();
        $selector = '//a[normalize-space(.)="Add my card"]';
        $this->assertCount(1, $page->query('//section[@id="add-card"]'.$selector));

        foreach ($page->query($selector) as $link) {
            $this->assertContains($link->getAttribute('href'), ['/add-card', route('add-card')]);
        }
    }

    public function test_the_mobile_menu_button_starts_collapsed_and_controls_the_menu(): void
    {
        $page = $this->homePage();
        $this->assertCount(1, $page->query('//button[@id="nav-toggle" and @aria-controls="mobile-menu" and @aria-expanded="false"]'));
        $this->assertCount(1, $page->query('//*[@id="mobile-menu" and @hidden]'));
    }

    public function test_the_skip_link_targets_the_main_content(): void
    {
        $page = $this->homePage();
        $this->assertCount(1, $page->query('//a[@href="#main-content" and normalize-space(.)!=""]'));
        $this->assertCount(1, $page->query('//main[@id="main-content"]'));
    }

    public function test_the_hero_video_is_decorative_and_does_not_autoplay(): void
    {
        $page = $this->homePage();
        $videos = $page->query('//video[@id="hero-video"]');
        $this->assertCount(1, $videos);
        $video = $videos->item(0);

        $this->assertTrue($video->hasAttribute('muted'));
        $this->assertTrue($video->hasAttribute('playsinline'));
        $this->assertFalse($video->hasAttribute('autoplay'));
        $this->assertTrue($page->evaluate('boolean(ancestor::*[@aria-hidden="true"])', $video));
    }

    public function test_the_hero_uses_the_finished_poster_and_serves_the_narrow_video_first(): void
    {
        $page = $this->homePage();
        $video = $page->query('//video[@id="hero-video"]')->item(0);
        $this->assertNotNull($video);
        $this->assertSame(asset('video/nfc-tap-end.jpg'), $video->getAttribute('poster'));
        $this->assertSame(asset('video/nfc-tap-start.jpg'), $video->getAttribute('data-start-poster'));

        $sources = $page->query('./source', $video);
        $this->assertCount(2, $sources);
        foreach ($sources as $source) {
            $this->assertSame('video/mp4', $source->getAttribute('type'));
        }

        [$narrow, $wide] = iterator_to_array($sources);
        $this->assertSame(asset('video/nfc-tap-960.mp4'), $narrow->getAttribute('src'));
        $this->assertSame('(max-width: 860px)', $narrow->getAttribute('media'));
        $this->assertSame(asset('video/nfc-tap-1920.mp4'), $wide->getAttribute('src'));
        $this->assertFalse($wide->hasAttribute('media'));
    }

    public function test_the_hero_video_and_poster_files_exist_and_are_non_empty(): void
    {
        $page = $this->homePage();
        $assets = $page->query('//video[@id="hero-video"]/@poster | //video[@id="hero-video"]/@data-start-poster | //video[@id="hero-video"]/source/@src');
        $this->assertCount(4, $assets);

        foreach ($assets as $asset) {
            $file = public_path(ltrim(parse_url($asset->value, PHP_URL_PATH), '/'));
            $this->assertFileExists($file);
            $this->assertTrue(is_file($file), $file);
            $this->assertGreaterThan(0, filesize($file), $file);
        }
    }

    public function test_the_hero_calls_to_action_link_to_existing_sections(): void
    {
        $page = $this->homePage();
        foreach (['how-it-works', 'card-types'] as $id) {
            $this->assertCount(1, $page->query("//header//a[not(ancestor::nav) and @href='#{$id}']"));
            $this->assertCount(1, $page->query("//*[@id='{$id}']"));
        }
    }

    public function test_the_hero_checks_for_reduced_motion(): void
    {
        $this->get('/')->assertSee("matchMedia('(prefers-reduced-motion: reduce)')", false);
    }

    private function homePage(): DOMXPath
    {
        $html = $this->get('/')->assertOk()->getContent();
        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            // libxml's HTML4 parser otherwise nests consecutive HTML5 source elements.
            $document->loadHTML(preg_replace('~(<source\b[^>]*?)(?<!/)>~i', '$1/>', $html));
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        return new DOMXPath($document);
    }
}
