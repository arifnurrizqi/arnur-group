<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $currentCompany?->name ?? 'Arnur Group' }} — Artikel</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
    <main class="section">
        <div class="container">
            <a class="text-link" href="/">← Kembali</a>
            <div class="section-head">
                <div><span class="eyebrow">Insight</span><h1>Artikel terbaru</h1></div>
            </div>
            <div class="service-grid">
                @forelse ($posts as $post)
                    <article class="service-card">
                        <span class="eyebrow">{{ optional($post->published_at)->format('d M Y') }}</span>
                        <h2>{{ $post->title }}</h2>
                        <p>{{ $post->excerpt }}</p>
                        <a class="text-link" href="{{ route('blog.show', $post->slug) }}">Baca artikel →</a>
                    </article>
                @empty
                    <p>Belum ada artikel yang diterbitkan.</p>
                @endforelse
            </div>
            {{ $posts->links() }}
        </div>
    </main>
</body>
</html>
