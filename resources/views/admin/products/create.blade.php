@extends('layouts.app')

@section('title', 'Add product')

@section('content')
    <div class="page-heading"><div><span class="eyebrow">Products</span><h1>Add product</h1></div></div>
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="form-card">
        @csrf
        @include('admin.products._form')
        <div class="form-actions"><a class="button button--secondary" href="{{ route('admin.products.index') }}">Cancel</a><button class="button">Create product</button></div>
    </form>
@endsection
