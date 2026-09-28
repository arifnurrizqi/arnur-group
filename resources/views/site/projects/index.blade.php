@extends('layouts.site')
@section('title', 'Project — '.$company->name)
@section('description', 'Project dan portfolio terbaru dari '.$company->name.'.')
@section('content')
<section class="listing-hero"><div class="container"><span class="eyebrow">Portfolio</span><h1>Project yang memberi dampak.</h1><p class="lead">Pilihan pekerjaan, eksperimen, dan solusi yang telah kami kembangkan.</p></div></section>
<section class="section"><div class="container"><div class="content-grid">@forelse($projects as $project) @include('site.partials.project-card', ['project' => $project]) @empty <div class="empty-state"><h2>Belum ada project</h2><p>Portfolio baru sedang kami persiapkan.</p></div> @endforelse</div>{{ $projects->links() }}</div></section>
@include('site.partials.inquiry-form')
@endsection
