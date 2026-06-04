@extends('app')

@section('title', 'À propos — Le Blog')

@section('content')
<div class="about-hero">
        <div class="hero-left">
            <div class="page-tag">Notre histoire</div>
            <h1 class="page-title">Un blog fait avec <em>soin</em></h1>
            <p class="page-intro">Depuis notre création, nous publions des textes qui demandent du temps, de la
                curiosité et une attention profonde au monde qui nous entoure.</p>
            <div class="hero-stats">
                <div>
                    <div class="stat-num">{{ $postsCount }}</div>
                    <div class="stat-label">Articles</div>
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
        <div class="hero-right">
            <div class="manifesto-block">
                <div class="manifesto-text">Nous croyons que chaque idée mérite d'être explorée pleinement, sans
                    raccourcis, sans sensationnalisme.</div>
                <div class="manifesto-sub">— La rédaction du Blog</div>
            </div>
        </div>
    </div>

    <div class="mission-section">
        <div>
            <h2 class="section-heading">Notre mission</h2>
        </div>
        <div class="mission-content">
            <p>Le Blog est né d'une conviction simple : à l'heure où l'information se fragmente en fils courts et en
                notifications incessantes, il reste un espace pour la pensée longue, pour les textes qui prennent le
                temps d'explorer, de nuancer, de revenir en arrière.</p>
            <p>Nous couvrons {{ $categoriesCount }} grandes thématiques qui sont autant
                de manières d'appréhender notre époque. Pas de hiérarchie entre elles : chacune éclaire l'autre.</p>
            <div class="highlight">
                "La qualité d'un article se mesure moins à sa longueur qu'à sa capacité de transformer légèrement la
                façon dont on regarde les choses."
            </div>
            <p>Notre équipe est composée de {{ $usersCount }} auteurs aux profils variés — chercheurs, praticiens, passionnés — qui
                partagent une même exigence de clarté et une même curiosité pour ce qui résiste à la simplification.</p>
            <p>Chaque article est relu, discuté, souvent réécrit. Ce soin, nous le considérons comme un respect dû au
                lecteur.</p>
        </div>
    </div>

    <div class="values-section">
        <div class="values-header">
            <div class="values-tag">Ce qui nous guide</div>
            <h2 class="values-title">Nos valeurs éditoriales</h2>
        </div>
        <div class="values-grid">
            <div class="value-card">
                <div class="value-num">01</div>
                <div class="value-name">Rigueur</div>
                <div class="value-desc">Chaque affirmation est vérifiée, chaque source citée. Nous préférons la
                    complexité honnête à la simplification rassurante.</div>
            </div>
            <div class="value-card">
                <div class="value-num">02</div>
                <div class="value-name">Indépendance</div>
                <div class="value-desc">Aucun annonceur, aucun partenaire ne dicte nos choix éditoriaux. Notre seule
                    boussole est la pertinence du propos.</div>
            </div>
            <div class="value-card">
                <div class="value-num">03</div>
                <div class="value-name">Accessibilité</div>
                <div class="value-desc">La pensée rigoureuse n'est pas réservée aux initiés. Nous travaillons pour que
                    chaque texte soit lisible sans sacrifier la profondeur.</div>
            </div>
            <div class="value-card">
                <div class="value-num">04</div>
                <div class="value-name">Durabilité</div>
                <div class="value-desc">Nous écrivons pour durer. Nos articles restent pertinents mois et années après
                    leur publication, loin du flux de l'actualité immédiate.</div>
            </div>
            <div class="value-card">
                <div class="value-num">05</div>
                <div class="value-name">Dialogue</div>
                <div class="value-desc">Chaque article est une invitation. Les commentaires sont modérés mais valorisés
                    : les meilleures idées émergent des échanges.</div>
            </div>
            <div class="value-card">
                <div class="value-num">06</div>
                <div class="value-name">Diversité</div>
                <div class="value-desc">Nous veillons à la diversité des voix, des expériences et des points de vue
                    représentés dans nos colonnes.</div>
            </div>
        </div>
    </div>

    @if($users->isNotEmpty())
    <div class="team-section">
        <div class="team-header">
            <h2 class="team-title">L'équipe</h2>
            <span class="team-count">{{ $users->count() }} auteur{{ $users->count() > 1 ? 's' : '' }}</span>
        </div>
        <div class="team-grid">
            @foreach ($users as $user)
            @php
                $initials = collect(explode(' ', $user->name))->map(fn ($w) => Str::upper(Str::substr($w, 0, 1)))->take(2)->join('');
                $postCount = $user->posts_count;
            @endphp
            <div class="team-card">
                <div class="team-avatar" style="background:#{{ substr(md5($user->name), 0, 6) }}">{{ $initials }}</div>
                <div class="team-name">{{ $user->name }}</div>
                <div class="team-role">Auteur</div>
                <div class="team-articles">{{ $postCount }} {{ Str::plural('article publié', $postCount) }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="contact-section">
        <div>
            <h2 class="cta-title">Envie de <em>contribuer</em> ?</h2>
            <p class="cta-desc">Vous avez un sujet à explorer, une proposition d'article ou simplement une question ?
                Nous serions heureux de vous entendre.</p>
        </div>
        <div>
            <div class="cta-form">
                <input type="text" class="cta-input" placeholder="Votre nom">
                <input type="email" class="cta-input" placeholder="votre@email.com">
                <textarea class="cta-input" placeholder="Votre message..."></textarea>
                <button class="cta-btn">Envoyer le message</button>
            </div>
        </div>
    </div>
@endsection
