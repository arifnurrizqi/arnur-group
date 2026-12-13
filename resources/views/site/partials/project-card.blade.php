<article class="content-card reveal">
    @if(data_get($project->images, 0))<img src="{{ str_starts_with(data_get($project->images, 0), '/') ? data_get($project->images, 0) : '/storage/'.data_get($project->images, 0) }}" alt="">@endif
    <div class="content-card-body"><span class="eyebrow">{{ $project->client ?: 'Arnur Project' }}</span><h3>{{ $project->title }}</h3><p>{{ $project->summary }}</p><a class="text-link" href="{{ $project->landing_path ?: '/projects/'.$project->slug }}">{{ $project->landing_path ? 'Lihat produk' : 'Lihat project' }} →</a></div>
</article>
