@extends('layouts.site')
@section('title', $project->title.' — '.$company->name)
@section('description', $project->summary)
@section('content')
<article><header class="article-hero"><div class="narrow-container"><a class="text-link" href="/projects">← Semua project</a><span class="eyebrow">{{ $project->client ?: 'Arnur Project' }}</span><h1>{{ $project->title }}</h1><p class="lead">{{ $project->summary }}</p>@if($project->technologies)<div class="tag-row">@foreach($project->technologies as $technology)<span>{{ $technology }}</span>@endforeach</div>@endif</div></header>@if($project->images)<div class="container gallery-grid">@foreach($project->images as $image)<img src="{{ str_starts_with($image, '/') ? $image : '/storage/'.$image }}" alt="{{ $project->title }}">@endforeach</div>@endif<div class="narrow-container article-body">{!! $project->description !!}</div></article>
@include('site.partials.inquiry-form')
@endsection
