@php
    $origin = rtrim(config('app.url'), '/');
    $locale = app()->getLocale();
    $slug = trim($__env->yieldContent('seo:path', site_slug()), '/');
    $canonical = $origin.site_url($slug);
    $defaultPath = site_url($slug, \App\Support\Site::resolve('/')[0]);
@endphp
<!DOCTYPE html>
<html lang="@yield('html:lang', $locale)">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('meta:title', 'Saola - Advanced SPA Framework')</title>
    <meta name="description" content="@yield('meta:description', 'Saola is an advanced SPA framework that seamlessly integrates Laravel backend with reactive frontend capabilities.')">
    <meta name="keywords" content="@yield('meta:keywords', 'Laravel, SPA, PHP, JavaScript, Framework, Reactive, Saola')">
    <meta name="author" content="@yield('meta:author', 'Saola')">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('meta:og:type', 'website')">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:title" content="@yield('meta:og:title', $__env->yieldContent('meta:title', 'Saola - Advanced SPA Framework'))">
    <meta property="og:description" content="@yield('meta:og:description', $__env->yieldContent('meta:description', 'Saola is an advanced SPA framework that seamlessly integrates Laravel backend with reactive frontend capabilities.'))">
    <meta property="og:site_name" content="Saola Ecosystem">
    <meta property="og:locale" content="{{ config('site.locales')[$locale]['og'] ?? $locale }}">
    @hasSection('meta:og:image')
    <meta property="og:image" content="@yield('meta:og:image')">
    @endif

    <!-- Twitter Card -->
    <meta name="twitter:card" content="@yield('meta:twitter:card', 'summary_large_image')">
    <meta name="twitter:url" content="{{ $canonical }}">
    <meta name="twitter:title" content="@yield('meta:twitter:title', $__env->yieldContent('meta:title', 'Saola - Advanced SPA Framework'))">
    <meta name="twitter:description" content="@yield('meta:twitter:description', $__env->yieldContent('meta:description', 'Saola is an advanced SPA framework that seamlessly integrates Laravel backend with reactive frontend capabilities.'))">

    <!-- Canonical & Alternates -->
    <link rel="canonical" href="@yield('meta:canonical', $canonical)">
    @if(config('site.locales'))
    @foreach (config('site.locales') as $code => $settings)
    <link rel="alternate" hreflang="{{ $code }}" href="{{ $origin }}{{ site_url($slug, $code) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $origin }}{{ $defaultPath }}">
    @endif
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ $__env->yieldContent('favicon', asset('favicon.svg')) }}">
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
</head>
<body>
    <!-- body top -->

    <!-- begin application content -->
    <div id="app-root" data-server-rendered="true">
