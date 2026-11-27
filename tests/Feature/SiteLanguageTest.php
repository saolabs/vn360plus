<?php

namespace Tests\Feature;

use App\Support\Site;
use Tests\TestCase;

class SiteLanguageTest extends TestCase
{
    private function pages(): array
    {
        $pages = [];
        foreach (config('site.pages') as $slug => $view) {
            foreach (array_keys(config('site.locales')) as $locale) {
                $pages[Site::url($slug, $locale)] = [$locale, $slug, $view];
            }
        }

        return $pages;
    }

    public function test_all_public_pages_render_with_reciprocal_language_links(): void
    {
        config(['app.url' => 'http://127.0.0.1:8000']);
        $origin = 'http://127.0.0.1:8000';

        foreach ($this->pages() as $path => [$locale, $slug, $view]) {
            $response = $this->get($path)->assertOk()
                ->assertSee('<html lang="'.$locale.'">', false)
                ->assertSee('data-server-rendered="true"', false)
                ->assertSee('<link rel="canonical" href="'.$origin.$path.'">', false)
                ->assertSee('hreflang="en" href="'.$origin.'/'.($slug ? $slug.'.html' : '').'"', false)
                ->assertSee('hreflang="vi" href="'.$origin.'/vn'.($slug ? '/'.$slug.'.html' : '').'"', false)
                ->assertSee('hreflang="x-default" href="'.$origin.'/'.($slug ? $slug.'.html' : '').'"', false);

            $document = new \DOMDocument;
            $document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
            $xpath = new \DOMXPath($document);

            $this->assertCount(1, $xpath->query('//*[@id="app-root"]'));

            $oppositeLocale = $locale === 'vi' ? 'en' : 'vi';
            $languageLink = $xpath->query('//div[contains(@class, "footer-languages")]/a[@lang="'.$oppositeLocale.'"]')->item(0);
            $this->assertNotNull($languageLink, 'Missing language link for '.$oppositeLocale.' on '.$path);
            $expectedOppositeUrl = $locale === 'vi' ? '/'.($slug ? $slug.'.html' : '') : '/vn'.($slug ? '/'.$slug.'.html' : '');
            $this->assertSame($expectedOppositeUrl, $languageLink->getAttribute('href'));
        }
    }

    public function test_views_render_localized_content_for_each_language(): void
    {
        // Trích xuất DOM textContent trong #app-root (loại trừ script payload)
        $extractContent = function (string $html): string {
            $document = new \DOMDocument;
            $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);
            $xpath = new \DOMXPath($document);
            $root = $xpath->query('//*[@id="app-root"]')->item(0);
            return $root ? $root->textContent : '';
        };

        // Kiểm tra trang chủ tiếng Anh: hiển thị text tiếng Anh, không hiển thị text tiếng Việt
        $enHomeContent = $extractContent($this->get('/')->assertOk()->getContent());
        $this->assertStringContainsString(__('site.home.hero.lead', [], 'en'), $enHomeContent);
        $this->assertStringContainsString(__('site.home.principle.line1', [], 'en'), $enHomeContent);
        $this->assertStringNotContainsString(__('site.home.hero.lead', [], 'vi'), $enHomeContent);
        $this->assertStringNotContainsString(__('site.home.principle.line1', [], 'vi'), $enHomeContent);

        // Kiểm tra trang chủ tiếng Việt: hiển thị text tiếng Việt, không hiển thị text tiếng Anh
        $viHomeContent = $extractContent($this->get('/vn')->assertOk()->getContent());
        $this->assertStringContainsString(__('site.home.hero.lead', [], 'vi'), $viHomeContent);
        $this->assertStringContainsString(__('site.home.principle.line1', [], 'vi'), $viHomeContent);
        $this->assertStringNotContainsString(__('site.home.hero.lead', [], 'en'), $viHomeContent);
        $this->assertStringNotContainsString(__('site.home.principle.line1', [], 'en'), $viHomeContent);

        // Kiểm tra About tiếng Anh & tiếng Việt
        $enAboutContent = $extractContent($this->get('/about.html')->assertOk()->getContent());
        $this->assertStringContainsString(__('site.about.title', [], 'en'), $enAboutContent);
        $this->assertStringNotContainsString(__('site.about.title', [], 'vi'), $enAboutContent);

        $viAboutContent = $extractContent($this->get('/vn/about.html')->assertOk()->getContent());
        $this->assertStringContainsString(__('site.about.title', [], 'vi'), $viAboutContent);
        $this->assertStringNotContainsString(__('site.about.title', [], 'en'), $viAboutContent);
    }

    private function extractAppConfigs(string $html): array
    {
        $marker = 'window.APP_CONFIGS=';
        $start = strpos($html, $marker);
        $this->assertNotFalse($start, 'window.APP_CONFIGS not found in HTML');

        $jsonStart = $start + strlen($marker);
        $end = strpos($html, '</script>', $jsonStart);
        $this->assertNotFalse($end, 'Closing </script> after window.APP_CONFIGS not found');

        $json = substr($html, $jsonStart, $end - $jsonStart);
        return json_decode($json, true, flags: JSON_THROW_ON_ERROR);
    }

    public function test_saola_boot_registers_every_page_in_both_languages(): void
    {
        $this->get('/vn/about.html')->assertOk();
        $this->get('/about.html')->assertOk();

        $html = $this->get('/')->assertOk()->getContent();
        $boot = $this->extractAppConfigs($html);

        $this->assertSame('#app-root', $boot['container']);
        $this->assertSame('en', $boot['i18n']['locale']);
        $this->assertArrayHasKey('en', $boot['i18n']['messages']);
        $this->assertArrayHasKey('vi', $boot['i18n']['messages']);
        $this->assertArrayHasKey('__site__', $boot['view']['systemData']);
        $this->assertSame(config('site.locales'), $boot['view']['systemData']['__site__']['locales']);

        $routes = array_column($boot['router']['routes'], 'component', 'path');
        foreach ($this->pages() as $path => [$locale, $slug, $view]) {
            $this->assertSame('web.themes.default.views.modules.home.'.$view, $routes[$path]);
        }

        $translatedBoot = $this->extractAppConfigs($this->get('/vn')->getContent());
        $this->assertSame('vi', $translatedBoot['i18n']['locale']);
        $this->assertSame(
            __('site.navigation.docs', [], 'vi'),
            $translatedBoot['i18n']['messages']['vi']['groups']['site']['navigation']['docs']
        );
    }

    public function test_site_helpers_resolve_correct_paths_and_languages(): void
    {
        $this->assertSame(['en', ''], Site::resolve('/'));
        $this->assertSame(['vi', ''], Site::resolve('/vn'));
        $this->assertSame(['en', 'about'], Site::resolve('/about.html'));
        $this->assertSame(['vi', 'about'], Site::resolve('/vn/about.html'));

        $this->assertSame('/', Site::url('', 'en'));
        $this->assertSame('/vn', Site::url('', 'vi'));
        $this->assertSame('/about.html', Site::url('about', 'en'));
        $this->assertSame('/vn/about.html', Site::url('about', 'vi'));

        $this->assertSame('/', site_url('', 'en'));
        $this->assertSame('/vn', site_url('', 'vi'));
        $this->assertSame('/about.html', site_url('about', 'en'));
        $this->assertSame('/vn/about.html', site_url('about', 'vi'));
    }
}
