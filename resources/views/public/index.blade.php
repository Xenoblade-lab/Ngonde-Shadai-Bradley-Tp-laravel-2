@extends('app')

@section('title', 'Le Blog — Accueil')

@section('content')
<section class="hero">
        <div>
            <p class="hero-tag">Bienvenue sur notre blog</p>
            <h1 class="hero-title">Des idées qui valent la peine d'être lues</h1>
            <p class="hero-desc">Un espace de réflexion, d'exploration et de partage. Nous publions des articles soignés
                sur des sujets qui comptent vraiment.</p>
            <div class="hero-stats">
                <div>
                    <div class="stat-num">{{ $postsCount }}</div>
                    <div class="stat-label">Articles publiés</div>
                </div>
                <div>
                    <div class="stat-num">{{ $categoriesCount }}</div>
                    <div class="stat-label">Catégories</div>
                </div>
                <div>
                    <div class="stat-num">{{ $commentsCount }}</div>
                    <div class="stat-label">Commentaires</div>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            @foreach ($articles as $article)
            <div class="stack-card">
                <div class="card-label" @if($loop->last) style="color:var(--accent)" @endif>
                    {{ $article->category->name }}@if($loop->last) &bull; À la une @endif
                </div>
                <div class="card-title-sm" @if($loop->last) style="color:#F5F0E8" @endif>{{ $article->title }}</div>
                <div class="card-excerpt-sm" @if($loop->last) style="color:#8C7B6B" @endif>{{ Str::limit($article->content, 80) }}</div>
            </div>
            @endforeach
        </div>
    </section>

    <section class="section" style="padding-bottom:0">
        <div class="section-header">
            <h2 class="section-title">Catégories</h2>
            <a href="{{ route('categories.index') }}" class="section-link">Voir toutes →</a>
        </div>
        <div class="categories-row">
            <a href="{{ route('articles.index') }}" class="cat-pill active">Tout</a>
            @foreach ($categories as $category)
            <a href="{{ route('articles.index') }}" class="cat-pill">{{ $category->name }}</a>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Derniers articles</h2>
            <a href="{{ route('articles.index') }}" class="section-link">Voir tout →</a>
        </div>
        <div class="articles-grid">
            @foreach ($articles as $article)
            <a href="{{ route('articles.show', $article->slug) }}" class="article-card {{ $loop->first ? 'featured' : '' }}">
                <div class="article-cat">{{ $article->category->name }}@if($loop->first) &bull; À la une @endif</div>
                @if($loop->first)
                <h2 class="article-title">{{ $article->title }}</h2>
                @else
                <h3 class="article-title">{{ $article->title }}</h3>
                @endif
                <p class="article-excerpt">{{ Str::limit($article->content, 200) }}</p>
                <div class="article-meta">
                    <span>{{ $article->user->name }}</span>
                    @if($article->published_at)
                    <span>{{ $article->published_at->translatedFormat('j F Y') }}</span>
                    @endif
                    @if($article->comments_count > 0)
                    <span>{{ $article->comments_count }} {{ Str::plural('commentaire', $article->comments_count) }}</span>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <div class="newsletter">
        <div>
            <h2 class="newsletter-title">Ne manquez aucun <em>article</em></h2>
            <p class="newsletter-sub">Inscrivez-vous et recevez nos meilleurs articles directement dans votre boîte
                mail.</p>
        </div>
        <div>
            <div class="newsletter-form">
                <input type="email" class="newsletter-input" placeholder="votre@email.com">
                <button class="newsletter-btn">S'inscrire</button>
            </div>
            <p style="color:#5A4A38;font-size:0.72rem;margin-top:0.7rem">Pas de spam. Désabonnement en un clic.</p>
        </div>
    </div>
@endsection
