@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/product-details.css') }}">

<div class="pd-page" dir="rtl">

    <a href="{{ route('shop.index') }}" class="pd-back">→ بېرته محصولاتو ته</a>

    <div class="pd-main">

        {{-- IMAGE GALLERY --}}
        <div class="pd-gallery">
            <div class="pd-gallery__main">
                <img id="pdMainImage"
                     src="{{ $product->image ? asset('storage/' . $product->image) : '' }}"
                     alt="{{ $product->name }}"
                     class="pd-gallery__img">
                @if(!$product->image)
                    <div class="pd-gallery__placeholder">📦</div>
                @endif
            </div>

            @if($product->image)
                <div class="pd-gallery__thumbs">
                    <button type="button" class="pd-thumb pd-thumb--active"
                            onclick="pdSwap(this, '{{ asset('storage/' . $product->image) }}')">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="">
                    </button>
                </div>
            @endif
        </div>

        {{-- INFO --}}
        <div class="pd-info">
            @if($product->category)
                <span class="pd-category">{{ $product->category->name }}</span>
            @endif

            <h1 class="pd-title">{{ $product->name }}</h1>

            <div class="pd-rating">
                <span class="stars">★★★★★</span>
                <span class="pd-rating__text">4.8</span>
            </div>

            <div class="pd-price">
                {{ number_format($product->price, 0) }}
                <span class="pd-price__currency">افغانۍ</span>
            </div>

            <p class="pd-description">
                {{ $product->description ?? 'د محصول په اړه معلومات نشته.' }}
            </p>

            <div class="pd-actions">
                @auth
                    <a href="{{ route('orders.create', $product->id) }}" class="pd-btn pd-btn--primary">
                        همدا اوس یې واخلئ
                    </a>
                @else
                    <a href="{{ route('login') }}" class="pd-btn pd-btn--primary">
                        د پېرلو لپاره ننوتل
                    </a>
                @endauth
                <a href="{{ route('shop.index') }}" class="pd-btn pd-btn--secondary">
                    نور محصولات
                </a>
            </div>
        </div>
    </div>

    {{-- RELATED PRODUCTS --}}
    @if($related->count() > 0)
        <section class="pd-related">
            <h2 class="pd-related__title">اړوند محصولات</h2>
            <div class="pd-related__grid">
                @foreach($related as $rel)
                    <a href="{{ route('products.show', $rel->id) }}" class="pd-related-card">
                        <div class="pd-related-card__img-wrap">
                            @if($rel->image)
                                <img src="{{ asset('storage/' . $rel->image) }}"
                                     alt="{{ $rel->name }}"
                                     class="pd-related-card__img" loading="lazy">
                            @else
                                <div class="pd-related-card__placeholder">📦</div>
                            @endif
                        </div>
                        <div class="pd-related-card__body">
                            <h3 class="pd-related-card__name">{{ $rel->name }}</h3>
                            <p class="pd-related-card__price">
                                {{ number_format($rel->price, 0) }} افغانۍ
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

</div>

<script>
    function pdSwap(btn, src) {
        document.getElementById('pdMainImage').src = src;
        document.querySelectorAll('.pd-thumb').forEach(t => t.classList.remove('pd-thumb--active'));
        btn.classList.add('pd-thumb--active');
    }
</script>
@endsection