<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// DESIGN §4: Inter and Plus Jakarta Sans are self-hosted WOFF2 files in public/fonts.
class FontTest extends TestCase
{
    use RefreshDatabase;

    private const BERKAS = [
        'inter-latin-wght-normal.woff2', 'inter-latin-ext-wght-normal.woff2',
        'plus-jakarta-sans-latin-wght-normal.woff2', 'plus-jakarta-sans-latin-ext-wght-normal.woff2',
    ];

    public function test_font_files_and_licences_are_shipped(): void
    {
        foreach (self::BERKAS as $f) {
            $this->assertFileExists(public_path("fonts/{$f}"));
            $this->assertSame('wOF2', file_get_contents(public_path("fonts/{$f}"), false, null, 0, 4), $f);
        }
        $this->assertFileExists(public_path('fonts/LICENSE-inter.txt'));
        $this->assertFileExists(public_path('fonts/LICENSE-plus-jakarta-sans.txt'));
    }

    public function test_every_font_url_in_app_css_exists(): void
    {
        preg_match_all('~url\("(/fonts/[^"]+)"\)~', file_get_contents(resource_path('css/app.css')), $m);

        $this->assertCount(4, $m[1]);
        foreach ($m[1] as $url) {
            $this->assertFileExists(public_path($url));
        }
    }

    public function test_public_and_login_pages_preload_the_latin_fonts(): void
    {
        foreach ([route('beranda'), route('login')] as $halaman) {
            $html = $this->withoutVite()->get($halaman)->assertOk()->getContent();

            $this->assertSame(2, substr_count($html, 'rel="preload" as="font" type="font/woff2"'), $halaman);
            $this->assertStringContainsString('href="/fonts/inter-latin-wght-normal.woff2" crossorigin', $html);
            $this->assertStringContainsString('href="/fonts/plus-jakarta-sans-latin-wght-normal.woff2" crossorigin', $html);
        }
    }

    public function test_every_layout_preloads_the_fonts(): void
    {
        foreach (['layouts/app', 'layouts/auth', 'layouts/public', 'errors/layout'] as $layout) {
            $this->assertStringContainsString("@include('partials.font')", file_get_contents(resource_path("views/{$layout}.blade.php")), $layout);
        }
    }
}
