@extends('layouts.app')

@section('title', 'Products · '.config('app.name'))

@section('content')
    <section class="hero">
        <span class="eyebrow">Designed for your space</span>
        <h1>Explore every angle.</h1>
        <p>Open a product in 3D, then preview it at real scale in your room on a supported phone or tablet.</p>
    </section>

    @if ($products->isEmpty())
        <div class="empty-state">
            <h2>No products yet</h2>
            <p>An administrator can add products and their GLB/USDZ model files.</p>
        </div>
    @else
        <div class="product-grid">
            @foreach ($products as $product)
                <article class="product-card">
                    <div class="product-card__media">
                        @if ($product->image)
                            <img src="{{ $product->publicUrl($product->image) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <div class="product-placeholder" aria-hidden="true">{{ mb_substr($product->name, 0, 1) }}</div>
                        @endif
                        @if ($product->hasModelViewer())
                            <span class="model-badge">3D View</span>
                        @endif
                    </div>
                    <div class="product-card__body">
                        <h2><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h2>
                        <p class="price">${{ number_format((float) $product->price, 2) }}</p>
                        <div class="card-actions">
                            <a class="button button--secondary" href="{{ route('products.show', $product) }}">Details</a>
                            @if ($product->hasModelViewer())
                                <button
                                    type="button"
                                    class="button js-open-3d-viewer"
                                    data-product-name="{{ $product->name }}"
                                    data-glb-url="{{ $product->publicUrl($product->model_glb) }}"
                                    data-usdz-url="{{ $product->publicUrl($product->model_usdz) }}"
                                    data-thumbnail-url="{{ $product->publicUrl($product->model_thumbnail) }}"
                                    data-default-scale="{{ $product->model_scale }}">View in 3D</button>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        {{ $products->links() }}
    @endif
@endsection
