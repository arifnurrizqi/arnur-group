@extends('layouts.site')
@section('title', $product->name.' — '.$company->name)
@section('description', $product->summary)
@section('content')
<section class="product-detail section"><div class="container product-detail-grid"><div class="product-gallery">@forelse($product->images ?? [] as $image)<img src="{{ str_starts_with($image, '/') ? $image : '/storage/'.$image }}" alt="{{ $product->name }}">@empty<div class="product-placeholder">{{ $product->name }}</div>@endforelse</div><div><a class="text-link" href="/products">← Semua produk</a><span class="eyebrow">{{ $product->sku ?: 'Produk Arnur' }}</span><h1>{{ $product->name }}</h1><p class="lead">{{ $product->summary }}</p>@if($product->price)<div class="detail-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>@endif<div class="rich-content">{!! $product->description !!}</div>@if($product->specifications)<dl class="spec-list">@foreach($product->specifications as $key => $value)<div><dt>{{ $key }}</dt><dd>{{ $value }}</dd></div>@endforeach</dl>@endif<a class="btn btn-primary" href="#inquiry">Tanyakan produk</a></div></div></section>
@include('site.partials.inquiry-form')
@endsection
