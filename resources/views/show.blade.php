@extends('layouts.app')

@section('content')
<h2>{{ $product->name }}</h2>

<p>{{ $product->description }}</p>
<p>{{ $product->price }}</p>

<h4>QR Code:</h4>
{!! $qr !!}

@endsection