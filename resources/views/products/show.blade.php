@extends('layouts.app')

@section('title', $product->name.' · '.config('app.name'))

@section('content')
    <a class="back-link" href="{{ route('products.index') }}">← All products</a>
    <article class="product-detail">
        <div class="product-detail__media">
            @if ($product->image)
                <img src="{{ $product->publicUrl($product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="product-placeholder" aria-hidden="true">{{ mb_substr($product->name, 0, 1) }}</div>
            @endif
        </div>
        <div class="product-detail__content">
            <span class="eyebrow">Product detail</span>
            <h1>{{ $product->name }}</h1>
            <p class="price price--large">${{ number_format((float) $product->price, 2) }}</p>
            @if ($product->description)<div class="product-copy">{!! nl2br(e($product->description)) !!}</div>@endif
            @if ($product->hasModelViewer())
                <button
                    type="button"
                    class="button button--large js-open-3d-viewer"
                    data-product-name="{{ $product->name }}"
                    data-glb-url="{{ $product->publicUrl($product->model_glb) }}"
                    data-usdz-url="{{ $product->publicUrl($product->model_usdz) }}"
                    data-thumbnail-url="{{ $product->publicUrl($product->model_thumbnail) }}"
                    data-default-scale="{{ $product->model_scale }}">View in 3D &amp; AR</button>
            @endif
        </div>
    </article>
@endsection
