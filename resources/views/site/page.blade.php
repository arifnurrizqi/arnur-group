@extends('layouts.site')
@section('title', ($page->seo_title ?: $page->title).' — '.$company->name)
@section('description', $page->seo_description ?: $company->tagline)
@section('content')
<article><header class="article-hero"><div class="narrow-container"><span class="eyebrow">{{ $company->name }}</span><h1>{{ $page->title }}</h1></div></header><div class="narrow-container article-body">{!! $page->content !!}</div></article>
@include('site.partials.inquiry-form')
@endsection
