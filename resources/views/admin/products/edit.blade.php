@extends('layouts.app')

@section('title', 'Edit '.$product->name)

@section('content')
    <div class="page-heading"><div><span class="eyebrow">Products</span><h1>Edit {{ $product->name }}</h1></div></div>
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="form-card">
        @csrf @method('PUT')
        @include('admin.products._form')
        <div class="form-actions"><a class="button button--secondary" href="{{ route('admin.products.index') }}">Cancel</a><button class="button">Save changes</button></div>
    </form>
    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="danger-zone" onsubmit="return confirm('Delete this product and all uploaded media?')">
        @csrf @method('DELETE')
        <button class="button button--danger">Delete product</button>
    </form>
@endsection
