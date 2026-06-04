@extends('app')

@section('title', 'Catégories — Le Blog')

@section('content')
<div class="page-header">
        <div class="page-tag">Explorer</div>
        <h1 class="page-title">Catégories</h1>
        <p class="page-desc">Parcourez notre contenu organisé en {{ $categories->count() }} thématiques distinctes, chacune explorée avec rigueur
            et passion.</p>
    </div>

    <div class="cats-hero">
        @foreach ($categories as $category)
        <a href="#{{ $category->slug }}" class="cat-hero-card">
            <div class="ch-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
            <div>
                <div class="ch-name">{{ $category->name }}</div>
                <div class="ch-count">{{ $category->posts_count }} {{ Str::plural('article', $category->posts_count) }}</div>
                <div class="ch-arrow">→</div>
            </div>
        </a>
        @endforeach
    </div>
@endsection
