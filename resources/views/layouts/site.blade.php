<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', $company->name.' — '.$company->tagline)</title>
    <meta name="description" content="@yield('description', data_get($company->seo_settings, 'description', $company->tagline))">
    <meta name="robots" content="index,follow">
    <meta name="theme-color" content="{{ $company->primary_color }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/styles.css">
    <style>:root{--green:{{ $company->primary_color }};--accent:{{ $company->accent_color }};--lime:{{ $company->accent_color }}}</style>
    <script type="application/ld+json">{!! json_encode(['@'.'context' => 'https://schema.org', '@'.'type' => $company->type === 'group' ? 'Organization' : 'Brand', 'name' => $company->name, 'url' => url('/'), 'email' => $company->email], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
</head>
<body class="dynamic-site site-{{ $company->slug }}">
@php
    $logoPath = $company->slug === 'tech'
        ? '/prototype/arnur-tech-erp/assets/arnur-tech.png'
        : '/assets/images/arnur-group-mark-concept-c.png';
@endphp
<header class="site-header">
    <div class="container nav">
        <a class="brand" href="/" aria-label="Beranda {{ $company->name }}">
            <img class="brand-logo" src="{{ $logoPath }}" alt="Logo {{ $company->name }}">
            <span class="brand-unit">{{ $company->name }}<small>{{ $company->type === 'group' ? 'Indonesia' : 'An Arnur Group Company' }}</small></span>
        </a>
        <button class="menu-toggle" aria-label="Buka menu" aria-expanded="false"><span></span><span></span><span></span></button>
        <nav class="nav-links" aria-label="Navigasi utama">
            <a href="/">Beranda</a>
            <a href="/blog">Artikel</a>
            <a href="/projects">Project</a>
            <a href="/products">Produk</a>
            <a href="#contact">Kontak</a>
            @if ($company->type !== 'group')<a class="btn btn-primary" href="{{ config('sites.urls.group') }}">Arnur Group <span class="arrow">↗</span></a>@endif
        </nav>
    </div>
</header>

<main>@yield('content')</main>

<footer id="contact">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand" href="/"><img class="brand-logo" src="{{ $logoPath }}" alt="Logo {{ $company->name }}"><span class="brand-unit">{{ $company->name }}<small>Arnur Group Indonesia</small></span></a>
                <p>{{ $company->tagline }}</p>
            </div>
            <div class="footer-col"><h3>Jelajahi</h3><a href="/blog">Artikel</a><a href="/projects">Project</a><a href="/products">Produk</a></div>
            <div class="footer-col"><h3>Terhubung</h3>@if($company->email)<a href="mailto:{{ $company->email }}">Email</a>@endif @if($company->phone)<a href="https://wa.me/{{ $company->phone }}">WhatsApp</a>@endif @if($company->instagram)<a href="{{ $company->instagram }}" target="_blank" rel="noopener">Instagram</a>@endif</div>
        </div>
        <div class="footer-bottom">© <span data-year></span> {{ $company->name }}.<span>Bagian dari Arnur Group.</span></div>
    </div>
</footer>
<script src="/script.js" defer></script>
</body>
</html>
