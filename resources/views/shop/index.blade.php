@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/products.css') }}">

@php
    $currentCategory = $categories->firstWhere('id', (int)$categoryId);
@endphp

<div class="shop-page" dir="rtl">

    {{-- INTRO --}}
    <section class="shop-intro">
        <h1 class="shop-intro__title">زموږ محصولات</h1>
        <p class="shop-intro__subtitle">
            د باکیفیتو محصولاتو غوره ټولګه — په اسانۍ سره وګورئ او پیرود وکړئ.
        </p>
        <span class="shop-intro__badge">
            📦 {{ number_format($totalProducts) }} محصولات موجود دي
        </span>
    </section>

    {{-- LAYOUT --}}
    <div class="shop-layout">

        {{-- SIDEBAR (right in RTL) --}}
        <aside class="shop-sidebar" id="shopSidebar">
            <div class="shop-sidebar__header">
                <span class="shop-sidebar__icon">🗂️</span>
                <h2 class="shop-sidebar__title">کتګورۍ</h2>
            </div>

            <ul class="category-list">
                <li>
                    <a href="{{ route('shop.index', array_filter(['search' => $search, 'sort' => $sort])) }}"
                       class="category-item {{ !$categoryId ? 'category-item--active' : '' }}">
                        <span class="category-item__name">ټول محصولات</span>
                        <span class="category-item__count">{{ $totalProducts }}</span>
                    </a>
                </li>

                @foreach($categories as $category)
                    <li>
                        <a href="{{ route('shop.index', array_filter(['category' => $category->id, 'search' => $search, 'sort' => $sort])) }}"
                           class="category-item {{ (int)$categoryId === $category->id ? 'category-item--active' : '' }}">
                            <span class="category-item__name">{{ $category->name }}</span>
                            <span class="category-item__count">{{ $category->products_count }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>

        {{-- MAIN --}}
        <main class="shop-main">

            {{-- TOOLBAR --}}
            <div class="shop-toolbar">
                <form action="{{ route('shop.index') }}" method="GET" class="shop-search">
                    @if($categoryId)
                        <input type="hidden" name="category" value="{{ $categoryId }}">
                    @endif
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="د محصول نوم ولټوئ…" class="shop-search__input">
                    <button type="submit" class="shop-search__btn">لټون</button>
                </form>

                <form action="{{ route('shop.index') }}" method="GET" class="shop-sort">
                    @if($categoryId)
                        <input type="hidden" name="category" value="{{ $categoryId }}">
                    @endif
                    @if($search)
                        <input type="hidden" name="search" value="{{ $search }}">
                    @endif
                    <select name="sort" class="shop-sort__select" onchange="this.form.submit()">
                        <option value="newest"     @selected($sort === 'newest')>نوي لومړی</option>
                        <option value="price_asc"  @selected($sort === 'price_asc')>بیه: ټیټه → لوړه</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>بیه: لوړه → ټیټه</option>
                    </select>
                </form>

                <button type="button" class="shop-category-toggle"
                        onclick="document.getElementById('shopSidebar').classList.toggle('shop-sidebar--open')">
                    🗂️ کتګورۍ
                </button>
            </div>

            {{-- ACTIVE FILTERS --}}
            @if($search || $currentCategory)
                <div class="shop-active-filters">
                    @if($currentCategory)
                        <span class="shop-filter-pill">کتګوري: {{ $currentCategory->name }}</span>
                    @endif
                    @if($search)
                        <span class="shop-filter-pill">لټون: "{{ $search }}"</span>
                    @endif
                    <a href="{{ route('shop.index') }}" class="shop-filter-clear">پاکول ✕</a>
                </div>
            @endif

            {{-- PRODUCTS --}}
            @if($products->count() > 0)
                <div class="product-grid">
                    @foreach($products as $product)
                        <article class="product-card">
                            <a href="{{ route('products.show', $product->id) }}" class="product-card__image-link">
                                <div class="product-card__image-wrap">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="product-card__image" loading="lazy">
                                    @else
                                        <div class="product-card__image-placeholder">📦</div>
                                    @endif
                                </div>
                            </a>

                            <div class="product-card__body">
                                @if($product->category)
                                    <span class="product-card__category">{{ $product->category->name }}</span>
                                @endif

                                <h3 class="product-card__name">
                                    <a href="{{ route('products.show', $product->id) }}">{{ $product->name }}</a>
                                </h3>

                                @if($product->description)
                                    <p class="product-card__description">{{ $product->description }}</p>
                                @endif

                                {{-- Static visual stars (decoration only) --}}
                                <div class="product-card__rating">
                                    <span class="stars">★★★★★</span>
                                    <span class="rating-text">4.8</span>
                                </div>

                                <div class="product-card__footer">
                                    <div class="product-card__price">
                                        {{ number_format($product->price, 0) }}
                                        <span class="product-card__currency">افغانۍ</span>
                                    </div>

                                    <div class="product-card__actions">
                                        <a href="{{ route('products.show', $product->id) }}"
                                           class="product-btn product-btn--secondary">جزیات</a>
                                        <a href="{{ route('orders.create', $product->id) }}"
                                           class="product-btn product-btn--primary">پیرود</a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- SHOW MORE --}}
                <div class="shop-pagination">
                    @if($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="shop-show-more">
                            نور محصولات وګورئ <span class="shop-show-more__icon">↓</span>
                        </a>
                    @else
                        <p class="shop-pagination__end">ټول محصولات وښودل شول ✓</p>
                    @endif
                </div>
            @else
                <div class="shop-empty">
                    <div class="shop-empty__icon">🔍</div>
                    <h3 class="shop-empty__title">هیڅ محصول ونه موندل شو</h3>
                    <p class="shop-empty__text">د لټون یا کتګورۍ فیلټر بدل کړئ.</p>
                    <a href="{{ route('shop.index') }}" class="shop-empty__btn">ټول محصولات وګورئ</a>
                </div>
            @endif

        </main>
    </div>
</div>

<script>
    document.addEventListener('click', function (e) {
        const sidebar = document.getElementById('shopSidebar');
        const toggle  = e.target.closest('.shop-category-toggle');
        if (!toggle && sidebar.classList.contains('shop-sidebar--open')) {
            if (!sidebar.contains(e.target)) sidebar.classList.remove('shop-sidebar--open');
        }
    });
</script>
@endsection