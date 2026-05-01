@extends('layouts.app')

@section('content')
<h2>Edit Product</h2>

<form method="POST" action="{{ route('products.update', $product->id) }}">
@csrf
@method('PUT')

<input type="text" name="name" value="{{ $product->name }}" class="form-control mb-2">
<input type="text" name="description" value="{{ $product->description }}" class="form-control mb-2">
<input type="number" name="price" value="{{ $product->price }}" class="form-control mb-2">

<button class="btn btn-success">Update</button>
</form>
@endsection