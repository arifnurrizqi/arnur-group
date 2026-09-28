@extends('layouts.site')
@section('title', 'Artikel — '.$company->name)
@section('description', 'Insight, berita, dan artikel terbaru dari '.$company->name.'.')
@section('content')
<section class="listing-hero"><div class="container"><span class="eyebrow">Insight & berita</span><h1>Artikel terbaru.</h1><p class="lead">Gagasan, kabar, dan pengetahuan dari {{ $company->name }}.</p></div></section>
<section class="section"><div class="container"><div class="content-grid">@forelse($posts as $post) @include('site.partials.post-card', ['post' => $post]) @empty <div class="empty-state"><h2>Belum ada artikel</h2><p>Konten baru sedang kami persiapkan.</p></div> @endforelse</div>{{ $posts->links() }}</div></section>
@include('site.partials.inquiry-form')
@endsection
