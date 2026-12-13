@extends('layouts.store')
@section('title', 'AMD Perfumes | Fragrance')
@section('content')
@php
    $heroImage = !empty($banner?->image)
        ? asset(ltrim($banner->image, '/'))
        : asset('assets/images/banners/hero.svg');
    $buttonLink = !empty($banner?->button_link) ? $banner->button_link : route('shop');
    $buttonText = !empty($banner?->button_text) ? $banner->button_text : 'EXPLORE COLLECTION';
@endphp
<main>
    <section class="hero" style="background-image: linear-gradient(90deg, rgba(12,28,26,.73), rgba(12,28,26,.08)), url('{{ $heroImage }}')">
        <div class="hero-copy">
            <p class="eyebrow">THE ART OF FRAGRANCE</p>
            <h1>{!! !empty($banner?->title) ? nl2br(e($banner->title)) : 'Beyond the<br>ordinary.' !!}</h1>
            <p>{{ $banner->subtitle ?? 'Discover a world of distinctive fragrances, thoughtfully selected to make every moment memorable.' }}</p>
            <a class="button light" href="{{ $buttonLink }}">{{ $buttonText }}</a>
        </div>
    </section>

    @if($bestVisible)
    <section class="section">
        <div class="section-heading">
            <p class="eyebrow">CURATED FOR YOU</p>
            <h2>{{ $sectionRows['best_sellers']->title ?? 'Featured fragrances' }}</h2>
            <p>Find the scent that tells your story.</p>
        </div>
        @if($products->isNotEmpty())
            <div class="product-grid">
                @foreach($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @else
            <div class="empty">No products have been added yet. Add products from the admin dashboard.</div>
        @endif
    </section>
    @endif

    @if($newVisible && $newProducts->isNotEmpty())
    <section class="section">
        <div class="section-heading">
            <p class="eyebrow">JUST ARRIVED</p>
            <h2>{{ $sectionRows['new_arrivals']->title ?? 'New arrivals' }}</h2>
        </div>
        <div class="product-grid">
            @foreach($newProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
    @endif

    @if($collectionsVisible && $collections->isNotEmpty())
    <section class="section">
        <div class="section-heading">
            <p class="eyebrow">DISCOVER AMD</p>
            <h2>{{ $sectionRows['collections']->title ?? 'Explore collections' }}</h2>
        </div>
        <div class="product-grid">
            @foreach($collections as $collection)
                <a class="admin-card" href="{{ route('shop', ['category' => $collection->id]) }}">
                    <h3>{{ $collection->name }}</h3>
                    <p>{{ $collection->description ?? 'Explore this collection' }}</p>
                    <span class="text-link">SHOP COLLECTION</span>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    <section class="story-strip" id="story">
        <p class="eyebrow">AMD PERFUMES</p>
        <h2>A fragrance is an expression of you.</h2>
        <a class="button" href="{{ route('shop') }}">OUR STORY</a>
    </section>
</main>
@endsection
