@extends('layouts.app')

@section('title', 'Manage products')

@section('content')
    <div class="page-heading">
        <div><span class="eyebrow">Administration</span><h1>Products</h1></div>
        <a class="button" href="{{ route('admin.products.create') }}">Add product</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Price</th><th>3D / AR</th><th><span class="sr-only">Actions</span></th></tr></thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>${{ number_format((float) $product->price, 2) }}</td>
                        <td>{{ $product->hasModelViewer() ? 'Enabled' : 'Disabled' }}</td>
                        <td class="table-actions"><a href="{{ route('admin.products.edit', $product) }}">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4">No products yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
@endsection
