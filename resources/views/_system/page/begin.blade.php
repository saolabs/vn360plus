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
    $ogImage = $__site->seo->og_image_url;
    $ogImage = str_starts_with($ogImage, '/') ? $origin.$ogImage : $ogImage;
    $embed = $isWeb ? \App\Support\SiteSettings::values('embed-code') : [];
@endphp
<!DOCTYPE html>
<html lang="@yield('html:lang', $locale)">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('meta:title', $defaultTitle)</title>
    <meta name="description" content="@yield('meta:description', $defaultDescription)">
    <meta name="keywords" content="@yield('meta:keywords', $__site->seo->meta_keywords)">
    <meta name="author" content="@yield('meta:author', $siteName)">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('meta:og:type', 'website')">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:title" content="@yield('meta:og:title', $__env->yieldContent('meta:title', $defaultTitle))">
    <meta property="og:description" content="@yield('meta:og:description', $__env->yieldContent('meta:description', $defaultDescription))">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="{{ config('site.locales')[$locale]['og'] ?? $locale }}">
    @hasSection('meta:og:image')
    <meta property="og:image" content="@yield('meta:og:image')">
    @elseif($ogImage !== '')
    <meta property="og:image" content="{{ $ogImage }}">
    @endif
    @if($isWeb && ! $__site->seo->indexable)
    <meta name="robots" content="noindex,nofollow">
    @endif

    <!-- Twitter Card -->
    <meta name="twitter:card" content="@yield('meta:twitter:card', 'summary_large_image')">
    <meta name="twitter:url" content="{{ $canonical }}">
    <meta name="twitter:title" content="@yield('meta:twitter:title', $__env->yieldContent('meta:title', $defaultTitle))">
    <meta name="twitter:description" content="@yield('meta:twitter:description', $__env->yieldContent('meta:description', $defaultDescription))">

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
