@php
    $origin = rtrim(config('app.url'), '/');
    $locale = app()->getLocale();
    $slug = trim($__env->yieldContent('seo:path', site_slug()), '/');
    $canonical = $origin.site_url($slug);
    $defaultPath = site_url($slug, \App\Support\Site::resolve('/')[0]);
    // Thiết lập website (Admin → Thiết lập). Giá trị trang khai báo luôn thắng mặc định chung.
    $__site ??= \Saola\Core\Engines\ViewContextManager::siteObject(viewContextManager()->site());
    $isWeb = ($__context__ ?? '') === 'web';
    $siteName = $__site->general->website_name;
    $defaultTitle = $__site->seo->meta_title ?: $siteName;
    $defaultDescription = $__site->seo->meta_description ?: $__site->general->description;
    // Section đã được Blade thoát sẵn nên in thẳng; mặc định tự thoát bằng e(). Trang khai rỗng thì dùng mặc định.
    $meta = fn (string $name, string $fallback) => trim($__env->yieldContent($name)) ?: $fallback;
    // Tiêu đề và mô tả chia sẻ riêng (Admin → SEO) chỉ áp cho trang chủ của khách.
    $guestHome = request()->routeIs('web.home.index') && ! auth()->check();
    $home = fn (string $value, string $else) => $guestHome && $value !== '' ? e($value) : $else;
    $pageTitle = $meta('meta:title', e($defaultTitle));
    $pageDescription = $meta('meta:description', e($defaultDescription));
    $pageImage = $meta('meta:og:image', e($__site->seo->og_image_url));
    $pageImage = str_starts_with($pageImage, '/') && ! str_starts_with($pageImage, '//') ? $origin.$pageImage : $pageImage;
    // Trang riêng của thành viên và trang tài khoản không đưa lên công cụ tìm kiếm.
    $private = request()->routeIs('login', 'web.auth.forgot', 'web.auth.reset', 'web.blog.create', 'web.blog.edit', 'web.friends.index',
        'web.home.notices', 'web.profile.settings', 'web.profile.blog-settings', 'web.users.profile');
    $embed = $isWeb ? \App\Support\SiteSettings::values('embed-code') : [];
@endphp
<!DOCTYPE html>
<html lang="@yield('html:lang', $locale)">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{!! $pageTitle !!}</title>
    <meta name="description" content="{!! $pageDescription !!}">
    <meta name="keywords" content="@yield('meta:keywords', $__site->seo->meta_keywords)">
    <meta name="author" content="@yield('meta:author', $siteName)">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('meta:og:type', 'website')">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:title" content="{!! $home($__site->seo->og_title, $meta('meta:og:title', $pageTitle)) !!}">
    <meta property="og:description" content="{!! $home($__site->seo->og_description, $meta('meta:og:description', $pageDescription)) !!}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="{{ config('site.locales')[$locale]['og'] ?? $locale }}">
    @if($pageImage !== '')
    <meta property="og:image" content="{!! $pageImage !!}">
    <meta name="twitter:image" content="{!! $pageImage !!}">
    @endif
    @if($isWeb && (! $__site->seo->indexable || $private))
    <meta name="robots" content="noindex,nofollow">
    @endif

    <!-- Twitter Card -->
    <meta name="twitter:card" content="@yield('meta:twitter:card', 'summary_large_image')">
    <meta name="twitter:url" content="{{ $canonical }}">
    <meta name="twitter:title" content="{!! $meta('meta:twitter:title', $pageTitle) !!}">
    <meta name="twitter:description" content="{!! $meta('meta:twitter:description', $pageDescription) !!}">

    <!-- Canonical & Alternates -->
    <link rel="canonical" href="@yield('meta:canonical', $canonical)">
    @if(config('site.locales'))
    @foreach (config('site.locales') as $code => $settings)
    <link rel="alternate" hreflang="{{ $code }}" href="{{ $origin }}{{ site_url($slug, $code) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $origin }}{{ $defaultPath }}">
    @endif
    
    <!-- Favicon -->
    <link rel="icon" href="{{ $__env->yieldContent('favicon', $__site->branding->favicon_url ?: asset('favicon.svg')) }}">
    {!! \Saola\Admin\Pwa::headTags() !!}
    @include($__partial__.'head')

    {{-- Saola assets (CSS + JS), dev-aware: Vite HMR khi `npm run dev`, static khi build --}}
    @include($__system__.'partials.assets')

    {{-- CSS do view khai báo (`<link rel=stylesheet>` trong .sao → `@addCssLink`).
         View con của `@extends` chạy TRƯỚC layout nên tới đây đã đăng ký xong;
         phần đăng ký muộn hơn (chính layout, block render sau <head>) được
         `_system.partials.scripts` in nốt ở cuối <body>. --}}
    {!! $__helper->renderHeadAssets('css') !!}

    @if(isset($blog) && is_array($blog) && !empty($blog['css_url']))
        <link id="y360-blog-theme-link" rel="stylesheet" href="{{ $blog['css_url'] }}">
    @endif

    @yield('styles')
    {!! $embed['head'] ?? '' !!}
</head>
<body>
    {!! $embed['top'] ?? '' !!}
    <!-- body top -->

    <!-- begin application content -->
    <div id="app-root" data-server-rendered="true">
