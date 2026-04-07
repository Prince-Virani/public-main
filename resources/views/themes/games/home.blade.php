@extends("themes." . $Websitedetails->website_theme . ".layouts.app")
@section('title', 'Home - Gaming Hub')

@section('content')
<!-- Gaming Header -->
<div class="gaming-header">
    <div class="container">
        <h1>🎮 Game Zone</h1>
        <p>Discover the Latest Games, Reviews & Gaming News</p>
    </div>
</div>

<div class="container mt-4">
    <!-- Search Form -->
    <div class="search-form">
        <form action="{{ route('home') }}" method="GET">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" 
                           placeholder="🔍 Search games, reviews, news..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn">🎯 Search Games</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Header Ad -->
   @if(isset($ads['header']) && $ads['header']->isNotEmpty())
    <div class="mb-3">
        @include('partials.gpt-ad', [
        'ad' => $ads['header']->first(),
        'overrideId' => $ads['header']->first()->adunit_id . '-header',
        'lazy' => false
        ])
    </div>
    @endif

    <div class="row">
        <!-- Games Grid -->
        <div class="col-lg-8">
            <div class="row">
                @foreach($posts as $post)
                <div class="col-md-6">
                    <article class="game-card">
                        <img src="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $post->image }}"
                             class="game-card-img" 
                             alt="{{ $post->name }}"
                             loading="lazy">
                        
                        <div class="game-card-body">
                            <!-- Game Categories/Genres -->
                            @foreach(explode(',', $post->categories) as $index => $category)
                            <span class="game-badge {{ $index === 0 ? 'featured' : '' }}">
                                {{ trim($category) }}
                            </span>
                            @endforeach
                            
                            <!-- Game Title -->
                            <h5 class="game-card-title">
                                <a href="{{ route('page.show', $post->paramlink) }}">
                                    {{ Str::limit($post->name, 55) }}
                                </a>
                            </h5>
                            
                            <!-- Game Meta Info -->
                            <div class="game-meta">
                                <span class="rating">⭐ 4.5</span>
                                <span class="genre">🎮 {{ explode(',', $post->categories)[0] ?? 'Game' }}</span>
                                <span class="date">📅 {{ \Carbon\Carbon::parse($post->created_at)->format('M j') }}</span>
                            </div>
                        </div>
                    </article>
                </div>

                @if($loop->iteration % 2 === 0)
                @if(isset($ads['custom_home']) && $ads['custom_home']->isNotEmpty())
                @php
                // adCount = 1 for iteration=2, 2 for iteration=4, etc.
                $adCount = intdiv($loop->iteration, 2);
                @endphp
                <div class="col-12 mb-4">
                    @include('partials.gpt-ad', [
                    'ad' => $ads['custom_home']->first(),
                    'overrideId' => $ads['custom_home']->first()->adunit_id . "-custom-home-{$adCount}",
                    'lazy' => false
                    ])
                </div>
                @endif
                @endif
                @endforeach
            </div>

            <!-- Pagination -->
            @if($posts->total() > $posts->perPage())
            <div class="pagination-wrapper">
                <nav>
                    <ul class="pagination">
                        @if($posts->currentPage() > 1)
                        <li class="page-item">
                            <a class="page-link" href="{{ $posts->previousPageUrl() }}">‹ Prev</a>
                        </li>
                        @endif
                        
                        @for($i = 1; $i <= min($posts->lastPage(), 5); $i++)
                        <li class="page-item {{ $i == $posts->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $posts->url($i) }}">{{ $i }}</a>
                        </li>
                        @endfor
                        
                        @if($posts->lastPage() > 5)
                        <li class="page-item disabled">
                            <span class="page-link">…</span>
                        </li>
                        @endif
                        
                        @if($posts->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $posts->nextPageUrl() }}">Next ›</a>
                        </li>
                        @endif
                    </ul>
                </nav>
                
                <div class="pagination-info">
                    <span class="d-none d-sm-inline">Showing {{ $posts->firstItem() ?? 0 }} to {{ $posts->lastItem() ?? 0 }} of {{ $posts->total() }} games</span>
                    <span class="d-sm-none">{{ $posts->firstItem() ?? 0 }}-{{ $posts->lastItem() ?? 0 }} of {{ $posts->total() }}</span>
                </div>
            </div>
            @endif
        </div>

        <!-- Gaming Sidebar -->
        <div class="col-lg-4">
            <!-- Gaming Stats -->
            <div class="gaming-stats">
                <div class="stat-item">
                    <span class="stat-number">{{ $posts->total() }}</span>
                    <span class="stat-label">Games</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ count(array_unique(explode(',', $posts->pluck('categories')->implode(',')))) }}</span>
                    <span class="stat-label">Genres</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">4.8</span>
                    <span class="stat-label">Avg Rating</span>
                </div>
            </div>

            <!-- Latest Games -->
            <div class="gaming-sidebar">
                <div class="sidebar-header">
                    🔥 Hot Games
                </div>
                <div class="sidebar-body">
                    @foreach($latestPosts as $latest)
                    <div class="latest-game">
                        <img src="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $latest->image }}"
                             alt="{{ $latest->name }}" 
                             class="latest-game-img"
                             loading="lazy">
                        <div class="latest-game-text">
                            <a href="{{ route('page.show', $latest->paramlink) }}">
                                {{ Str::limit($latest->name, 60) }}
                            </a>
                            <small>
                                🎮 {{ explode(',', $latest->categories)[0] ?? 'Game' }} • 
                                📅 {{ \Carbon\Carbon::parse($latest->created_at)->format('M d') }}
                            </small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Gaming Categories -->
            @if(isset($categoryCounts) && count($categoryCounts) > 0)
            <div class="gaming-sidebar">
                <div class="sidebar-header">
                    🎯 Game Genres
                </div>
                <div class="sidebar-body">
                    @foreach(array_slice($categoryCounts, 0, 8, true) as $category => $count)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <a href="{{ url('/category/' . str_replace(' ', '-', $category)) }}" 
                           style="color: var(--text-primary); text-decoration: none; font-weight: 500;">
                            🎮 {{ $category }}
                        </a>
                        <span class="game-badge" style="margin: 0;">{{ $count }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Gaming Newsletter -->
            <div class="gaming-subscribe">
                <h6>🚀 Level Up Your Gaming!</h6>
                <p style="color: var(--text-secondary); font-size: 14px; margin-bottom: 15px;">
                    Get the latest game reviews, news, and exclusive content delivered to your inbox.
                </p>
                
                <form action="{{ route('subscribe') }}" method="POST">
                    @csrf
                    <input type="email" 
                           name="email" 
                           class="form-control" 
                           placeholder="Enter your gamer email" 
                           required>
                    <button type="submit" class="btn">🎯 Join Gaming Community</button>
                </form>
                
                @if(session('success'))
                <div style="color: var(--primary-color); font-size: 12px; margin-top: 10px; text-align: center;">
                    ✅ {{ session('success') }}
                </div>
                @endif
                
                @error('email')
                <div style="color: var(--secondary-color); font-size: 12px; margin-top: 10px; text-align: center;">
                    ❌ {{ $message }}
                </div>
                @enderror
            </div>

            <!-- Gaming Platforms -->
            <div class="gaming-sidebar">
                <div class="sidebar-header">
                    🎮 Gaming Platforms
                </div>
                <div class="sidebar-body">
                    <div class="gaming-social" style="flex-direction: column; gap: 10px;">
                        <a href="#" style="width: 100%; height: auto; padding: 12px; border-radius: 10px; justify-content: flex-start;">
                            <i class="fab fa-steam" style="margin-right: 10px;"></i> Steam Games
                        </a>
                        <a href="#" style="width: 100%; height: auto; padding: 12px; border-radius: 10px; justify-content: flex-start;">
                            <i class="fab fa-playstation" style="margin-right: 10px;"></i> PlayStation
                        </a>
                        <a href="#" style="width: 100%; height: auto; padding: 12px; border-radius: 10px; justify-content: flex-start;">
                            <i class="fab fa-xbox" style="margin-right: 10px;"></i> Xbox Games
                        </a>
                        <a href="#" style="width: 100%; height: auto; padding: 12px; border-radius: 10px; justify-content: flex-start;">
                            <i class="fab fa-android" style="margin-right: 10px;"></i> Mobile Games
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gaming Achievement Banner -->
<div style="background: var(--gradient-primary); padding: 40px 0; margin-top: 50px; text-align: center;">
    <div class="container">
        <h3 style="color: var(--bg-dark); font-weight: 700; margin-bottom: 15px;">
            🏆 Achievement Unlocked: Gaming Paradise Found!
        </h3>
        <p style="color: var(--bg-dark); font-size: 18px; margin-bottom: 0;">
            Join thousands of gamers exploring the ultimate gaming destination
        </p>
    </div>
</div>
@endsection