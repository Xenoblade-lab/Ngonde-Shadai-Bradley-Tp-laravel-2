@extends('app')

@section('title', 'Articles — Le Blog')

@section('content')
<div class="page-header">
        <div class="page-tag">Blog</div>
        <h1 class="page-title">Tous les articles</h1>
        <p class="page-count">{{ $postsCount }} articles publiés dans {{ $categoriesCount }} catégories</p>
    </div>

    <div class="filters-bar">
        <div class="search-wrap">
            <input type="search" placeholder="Rechercher un article...">
        </div>
        <div class="filter-cats">
            <a href="{{ route('articles.index') }}" class="cat-pill active">Tout</a>
            @foreach ($categories as $category)
            <a href="#" class="cat-pill">{{ $category->name }}</a>
            @endforeach
        </div>
        <select class="sort-select">
            <option>Plus récents</option>
            <option>Plus anciens</option>
            <option>Plus commentés</option>
        </select>
    </div>

    <div class="main-layout">
        <div class="articles-col">
            <div class="articles-list">
                @forelse ($articles as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="article-item">
                    <div>
                        <div class="ai-cat">{{ $article->category->name }}</div>
                        <div class="ai-title">{{ $article->title }}</div>
                        <div class="ai-excerpt">{{ Str::limit($article->content, 180) }}</div>
                        <div class="ai-meta">
                            <span>{{ $article->user->name }}</span>
                            @if($article->published_at)
                            <span>{{ $article->published_at->translatedFormat('j F Y') }}</span>
                            @endif
                            @if($article->comments_count > 0)
                            <span>{{ $article->comments_count }} {{ Str::plural('commentaire', $article->comments_count) }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="ai-thumb c{{ ($loop->iteration % 5) + 1 }}">{{ Str::upper(Str::substr($article->title, 0, 1)) }}</div>
                </a>
                @empty
                <p>Aucun article publié pour le moment.</p>
                @endforelse
            </div>
        </div>

        <aside class="sidebar-col">
            <div class="sidebar-block">
                <div class="sidebar-label">Catégories</div>
                @foreach ($categories as $category)
                <a href="#" class="cat-item">
                    {{ $category->name }}
                    <span class="cat-count">{{ $category->posts_count }} {{ Str::plural('article', $category->posts_count) }}</span>
                </a>
                @endforeach
            </div>

            <div class="sidebar-block">
                <div class="sidebar-label">Articles populaires</div>
                @foreach ($articles->take(5) as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="popular-item">
                    <div class="pop-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                    <div>
                        <div class="pop-title">{{ Str::limit($article->title, 50) }}</div>
                        <div class="pop-cat">{{ $article->category->name }}</div>
                    </div>
                </a>
                @endforeach
            </div>

            <div class="sidebar-block">
                <div class="sidebar-label">Tags</div>
                <div class="tag-cloud">
                    @foreach ($categories as $category)
                    <a href="#" class="tag">{{ $category->name }}</a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
@endsection
