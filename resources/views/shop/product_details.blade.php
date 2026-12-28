@extends('layouts.frontend')

@section('title', 'Categories')

@section('content')

    <h1>{{ $product->name }}</h1>

    <img src="{{ asset('uploads/products/' . $product->image) }}">

    <h3>${{ $product->regular_price }}</h3>

    <p>
        {{ $product->description }}
    </p>

    <button>Add to Cart</button>
@endsection
