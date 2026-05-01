@extends('layouts.app')

@section('content')
<h2>Products</h2>

<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Add Product</a>

@foreach($products as $product)
<div class="card mb-3 p-3">
    <h4>{{ $product->name }}</h4>
    <p>{{ $product->price }}</p>

    {!! $product->qr !!}

    <br>
    <a href="{{ route('products.show', $product->id) }}" class="btn btn-info">View</a>
    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>

    <form action="{{ route('products.destroy', $product->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger mt-2">Delete</button>
    </form>
</div>
@endforeach
@endsection