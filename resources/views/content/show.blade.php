<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $post->seo_title ?: $post->title }}</title>
    <meta name="description" content="{{ $post->seo_description ?: $post->excerpt }}">
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
    <main class="section">
        <article class="container">
            <a class="text-link" href="{{ route('blog.index') }}">← Semua artikel</a>
            <span class="eyebrow">{{ optional($post->published_at)->format('d M Y') }}</span>
            <h1>{{ $post->title }}</h1>
            <div class="lead">{!! $post->content !!}</div>
        </article>
    </main>
</body>
</html>
