@extends("themes." . $Websitedetails->website_theme . ".layouts.app")
@section('title', 'Home')

@section('content')
<div class="news-home-page">
    <!-- Search Section -->
    <div class="search-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-3 mb-lg-0">
                    <form action="{{ route('home') }}" method="GET" class="search-form">
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0" 
                                   placeholder="Search by title or category..." 
                                   value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary px-4">SEARCH</button>
                        </div>
                    </form>
                </div>
                <div class="col-lg-4">
                    <div class="trending-topics text-center text-lg-start">
                        <small class="text-white fw-bold d-block mb-2">TRENDING TOPICS:</small>
                        <div class="trending-tags">
                            @if(count($categoryCounts) > 0)
                                @foreach(array_slice($categoryCounts, 0, 3, true) as $category => $count)
                                <a href="{{ url('/category/' . str_replace(' ', '-', $category)) }}" 
                                   class="badge bg-light text-dark text-decoration-none me-1 mb-1">
                                    {{ $category }}
                                </a>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Ad -->
    @if(isset($ads['header']) && $ads['header']->isNotEmpty())
    <div class="ad-container mb-4">
        <div class="ad-wrapper">
            @include('partials.gpt-ad', [
                'ad' => $ads['header']->first(),
                'overrideId' => $ads['header']->first()->adunit_id . '-header',
                'lazy' => false
            ])
        </div>
    </div>
    @endif

    <div class="row">
        <!-- Main Content Area -->
        <div class="col-lg-8">
            <!-- Featured Posts Grid -->
            <div class="featured-section mb-5">
                <div class="section-header mb-4">
                    <h2 class="section-title">
                        <i class="fas fa-star text-warning me-2"></i>
                        Latest News
                    </h2>
                    <div class="section-line"></div>
                </div>

                <div class="posts-grid">
                    @foreach($posts as $post)
                    <article class="news-card">
                        <a href="{{ route('page.show', $post->paramlink) }}" class="card-link">
                            <div class="card-image-container">
                                <img src="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $post->image }}"
                                     class="card-image lazyload" 
                                     loading="lazy" 
                                     alt="{{ $post->name }}">
                                
                                <!-- Category Badge -->
                                <div class="category-badges">
                                    @foreach(array_slice(explode(',', $post->categories), 0, 2) as $category)
                                    <span class="category-badge">{{ trim($category) }}</span>
                                    @endforeach
                                </div>

                                <!-- Reading Time -->
                                <div class="reading-time">
                                    <i class="fas fa-clock"></i>
                                    {{ rand(2, 8) }} min read
                                </div>
                            </div>

                            <div class="card-content">
                                <h3 class="card-title">{{ $post->name }}</h3>
                                
                                <div class="card-meta">
                                    <div class="author-info">
                                        <div class="author-avatar">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="author-details">
                                            <span class="author-name">{{ $Websitedetails->website_name }} Team</span>
                                            <span class="publish-date">{{ \Carbon\Carbon::parse($post->created_at)->format('M j, Y') }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="engagement-stats">
                                        <span class="views">
                                            <i class="fas fa-eye"></i>
                                            {{ rand(100, 999) }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Article Preview -->
                                <p class="card-excerpt">
                                    {{ Str::words(strip_tags($post->content), 20, '...') }}
                                </p>
                            </div>
                        </a>
                    </article>

                    {{-- Insert ads after every 2 posts --}}
                    @if($loop->iteration % 2 === 0)
                    @if(isset($ads['custom_home']) && $ads['custom_home']->isNotEmpty())
                    @php
                    $adCount = intdiv($loop->iteration, 2);
                    @endphp
                    <div class="ad-card">
                        <div class="ad-label">Advertisement</div>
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
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="sidebar">
                <!-- Latest Posts Widget -->
                <div class="widget latest-posts-widget">
                    <div class="widget-header">
                        <h4 class="widget-title">
                            <i class="fas fa-clock text-primary me-2"></i>
                            Latest Updates
                        </h4>
                    </div>
                    
                    <div class="widget-content">
                        @foreach($latestPosts as $latest)
                        <article class="latest-post-item">
                            <a href="{{ route('page.show', $latest->paramlink) }}" class="post-link">
                                <div class="post-thumbnail">
                                    <img src="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $latest->image }}"
                                         alt="{{ $latest->name }}" 
                                         class="thumbnail-image lazyload" 
                                         loading="lazy">
                                    <div class="post-overlay">
                                        <i class="fas fa-play"></i>
                                    </div>
                                </div>
                                
                                <div class="post-content">
                                    <h5 class="post-title">{{ Str::limit($latest->name, 60) }}</h5>
                                    <div class="post-meta">
                                        <span class="post-date">
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            {{ \Carbon\Carbon::parse($latest->created_at)->format('M d, Y') }}
                                        </span>
                                        <span class="reading-time ms-2">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ rand(2, 5) }}m
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </article>
                        @endforeach
                    </div>
                </div>

               
            </div>
        </div>
    </div>

    <!-- Pagination Section -->
    <div class="pagination-section">
        <div class="pagination-wrapper">
            <div class="pagination-info">
                <span class="results-info">
                    Showing {{ $posts->firstItem() }} to {{ $posts->lastItem() }} of {{ $posts->total() }} articles
                </span>
            </div>
            
            <div class="pagination-links">
                {{ $posts->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection