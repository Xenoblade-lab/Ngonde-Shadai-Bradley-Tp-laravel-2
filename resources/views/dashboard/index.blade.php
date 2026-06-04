@extends('dashboard')

@section('title', 'Dashboard — Le Blog')
@section('page_title', 'Dashboard')

@section('content')
<div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Articles publiés</div>
                    <div class="stat-value">{{ $postsCount }}</div>
                    <div class="stat-change up">↑ Total en base</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-label">Commentaires</div>
                    <div class="stat-value">{{ $commentsCount }}</div>
                    <div class="stat-change">Total en base</div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-label">Utilisateurs</div>
                    <div class="stat-value">{{ $usersCount }}</div>
                    <div class="stat-change up">↑ Total en base</div>
                </div>
                <div class="stat-card yellow">
                    <div class="stat-label">Catégories</div>
                    <div class="stat-value">{{ $categoriesCount }}</div>
                    <div class="stat-change">Total en base</div>
                </div>
            </div>

            <div class="dash-grid">
                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">Articles récents</div>
                        <a href="{{ route('dashboard.articles') }}" class="panel-action">Voir tout →</a>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Catégorie</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($articles as $article)
                            <tr>
                                <td class="truncate">{{ $article->title }}</td>
                                <td class="text-muted">{{ $article->category->name }}</td>
                                <td>
                                    @if($article->published_at)
                                    <span class="badge badge-published">Publié</span>
                                    @else
                                    <span class="badge badge-draft">Brouillon</span>
                                    @endif
                                </td>
                                <td class="text-muted">
                                    @if($article->published_at)
                                    {{ $article->published_at->translatedFormat('j M. Y') }}
                                    @else
                                    —
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="panel">
                    <div class="panel-header">
                        <div class="panel-title">Activité récente</div>
                    </div>
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-dot green"></div>
                            <div>
                                <div class="activity-text">Base de données initialisée avec <strong>{{ $postsCount }} articles</strong></div>
                                <div class="activity-time">Données dynamiques</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-dot"></div>
                            <div>
                                <div class="activity-text"><strong>{{ $commentsCount }}</strong> commentaires enregistrés</div>
                                <div class="activity-time">Données dynamiques</div>
                            </div>
                        </div>
                        <div class="activity-item">
                            <div class="activity-dot orange"></div>
                            <div>
                                <div class="activity-text"><strong>{{ $usersCount }}</strong> utilisateurs inscrits</div>
                                <div class="activity-time">Données dynamiques</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection
