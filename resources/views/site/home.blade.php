@extends('layouts.site')

@section('title', $company->name.' — '.$company->tagline)
@section('description', data_get($company->seo_settings, 'description', strip_tags($home?->content ?? $company->tagline)))

@section('content')
@php
    $heroImages = ['group' => 'arnur-group-hero-v2.png', 'tech' => 'arnur-tech-hero-v1.png', '3dprint' => 'arnur-3dprint-hero-v1.png', 'sugar' => 'arnur-sugar-hero.png', 'store' => 'arnur-store-hero-v1.png'];
    $heroImage = '/assets/images/'.($heroImages[$company->slug] ?? $heroImages['group']);
@endphp
<section class="dynamic-hero" style="--hero-image:url('{{ $heroImage }}')">
    <div class="container hero-content reveal">
        <span class="eyebrow">{{ $company->type === 'group' ? 'Building useful businesses' : 'Arnur Group Company' }}</span>
        <h1>{{ $home?->title ?? $company->name }}</h1>
        <div class="hero-lead">{!! $home?->content ?? e($company->tagline) !!}</div>
        <div class="hero-actions"><a class="btn btn-primary" href="#explore">Jelajahi <span class="arrow">↓</span></a><a class="btn btn-ghost" href="#contact">Hubungi kami</a></div>
    </div>
</section>

@if($about)
<section class="section"><div class="container intro-grid"><span class="eyebrow">Tentang kami</span><div class="intro-copy reveal"><h2>{{ $about->title }}</h2><div class="lead rich-content">{!! $about->content !!}</div></div></div></section>
@endif

@if($companies->isNotEmpty())
<section class="section dark-section" id="explore"><div class="container"><div class="section-head"><div><span class="eyebrow">Portofolio usaha</span><h2>Satu ekosistem, banyak kapabilitas.</h2></div></div><div class="venture-grid">
@foreach($companies as $item)<article class="venture-card reveal"><span class="venture-no">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $item->name }}</h3><p>{{ $item->tagline }}</p><a class="text-link" href="{{ config('sites.urls.'.$item->slug) }}">Kunjungi website <span class="arrow">→</span></a></article>@endforeach
</div></div></section>
@endif

<section class="section" id="projects"><div class="container"><div class="section-head"><div><span class="eyebrow">Yang kami kerjakan</span><h2>Project terbaru.</h2></div><a class="text-link" href="/projects">Semua project →</a></div><div class="content-grid">
@forelse($projects as $project) @include('site.partials.project-card', ['project' => $project]) @empty <p class="muted">Project akan segera hadir.</p> @endforelse
</div></div></section>

<section class="section soft-section"><div class="container"><div class="section-head"><div><span class="eyebrow">Katalog</span><h2>Produk pilihan.</h2></div><a class="text-link" href="/products">Semua produk →</a></div><div class="content-grid">
@forelse($products as $product) @include('site.partials.product-card', ['product' => $product]) @empty <p class="muted">Produk akan segera hadir.</p> @endforelse
</div></div></section>

<section class="section"><div class="container"><div class="section-head"><div><span class="eyebrow">Insight</span><h2>Artikel terbaru.</h2></div><a class="text-link" href="/blog">Semua artikel →</a></div><div class="content-grid">
@forelse($posts as $post) @include('site.partials.post-card', ['post' => $post]) @empty <p class="muted">Artikel akan segera hadir.</p> @endforelse
</div></div></section>

@include('site.partials.inquiry-form')
@endsection
