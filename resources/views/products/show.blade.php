
@extends('layouts.app')

@section('content')

<div class="product-details-container">

    <div class="product-details-image">
        <img src="{{ asset('storage/' . $product->image) }}"
             alt="{{ $product->name }}">
    </div>

    <div class="product-details-info">

        <h1>{{ $product->name }}</h1>

        <p class="product-details-price">
            {{ $product->price }} افغانۍ
        </p>

        <p>{{ $product->description ?? 'د محصول په اړه معلومات نشته.' }}</p>
        @auth
            <a href="{{ route('orders.create', $product->id) }}"
            class="buy-now-button">
                همدا اوس یې واخلئ
            </a>
        @else
            <a href="{{ route('login') }}" class="buy-now-button">
                د پېرلو لپاره ننوتل
            </a>
        @endauth
        <a href="{{ route('shop.index') }}" class="shop-card-button">
            بېرته محصولاتو ته
        </a>

    </div>

</div>

@endsection
