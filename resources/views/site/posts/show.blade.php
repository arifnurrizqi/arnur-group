@extends('layouts.site')
@section('title', ($post->seo_title ?: $post->title).' — '.$company->name)
@section('description', $post->seo_description ?: $post->excerpt)
@section('content')
<article><header class="article-hero"><div class="narrow-container"><a class="text-link" href="/blog">← Semua artikel</a><span class="eyebrow">{{ $post->category?->name ?? 'Artikel' }} · {{ $post->published_at?->format('d M Y') }}</span><h1>{{ $post->title }}</h1><p class="lead">{{ $post->excerpt }}</p></div></header>@if($post->featured_image)<div class="narrow-container article-cover"><img src="{{ str_starts_with($post->featured_image, '/') ? $post->featured_image : '/storage/'.$post->featured_image }}" alt="{{ $post->title }}"></div>@endif<div class="narrow-container article-body">{!! $post->content !!}</div></article>
@include('site.partials.inquiry-form')
@endsection
