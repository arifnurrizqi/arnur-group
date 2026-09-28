@extends('layouts.site')
@section('title', 'Produk — '.$company->name)
@section('description', 'Katalog produk dan solusi dari '.$company->name.'.')
@section('content')
<section class="listing-hero"><div class="container"><span class="eyebrow">Katalog</span><h1>Produk yang berguna.</h1><p class="lead">Temukan produk dan solusi yang sesuai dengan kebutuhan Anda.</p><form class="catalog-search" method="get"><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk..."><button class="btn btn-primary">Cari</button></form></div></section>
<section class="section"><div class="container"><div class="content-grid">@forelse($products as $product) @include('site.partials.product-card', ['product' => $product]) @empty <div class="empty-state"><h2>Produk tidak ditemukan</h2><p>Coba gunakan kata pencarian lain.</p></div> @endforelse</div>{{ $products->links() }}</div></section>
@include('site.partials.inquiry-form')
@endsection
