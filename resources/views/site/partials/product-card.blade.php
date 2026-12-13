<article class="content-card reveal">
    @if(data_get($product->images, 0))<img src="{{ str_starts_with(data_get($product->images, 0), '/') ? data_get($product->images, 0) : '/storage/'.data_get($product->images, 0) }}" alt="">@endif
    <div class="content-card-body"><span class="eyebrow">{{ $product->sku ?: 'Produk' }}</span><h3>{{ $product->name }}</h3><p>{{ $product->summary }}</p>@if($product->price)<strong class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>@endif<a class="text-link" href="{{ $product->landing_path ?: '/products/'.$product->slug }}">{{ $product->landing_path ? 'Lihat landing page' : 'Detail produk' }} →</a></div>
</article>
