@extends("themes." . $Websitedetails->website_theme . ".layouts.app")
@section('title', 'Home')
@section('content')
<div class="container mt-4">
    <div class="search-form">
        <form action="{{ route('home') }}" method="GET">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control" placeholder="Search posts..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn">Search</button>
                </div>
            </div>
        </form>
    </div>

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
        <div class="col-lg-8">
            <div class="row">
                @foreach($posts as $post)
                <div class="col-md-6">
                    <div class="card">
                        <img src="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $post->image }}" class="card-img-top" alt="{{ $post->name }}" loading="lazy">
                        <div class="card-body">
                            @foreach(explode(',', $post->categories) as $category)
                            <span class="badge">{{ trim($category) }}</span>
                            @endforeach
                            <h5 class="card-title">
                                <a href="{{ route('page.show', $post->paramlink) }}">{{ Str::limit($post->name, 60) }}</a>
                            </h5>
                            <p class="text-muted">
                                <strong>{{ $Websitedetails->website_name }} Team</strong> • {{ \Carbon\Carbon::parse($post->created_at)->format('M j, Y') }}
                            </p>
                        </div>
                    </div>
                </div>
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

            @if($posts->total() > $posts->perPage())
            <div class="pagination-wrapper">
                <nav>
                    <ul class="pagination">
                        @if($posts->currentPage() > 1)
                        <li class="page-item"><a class="page-link" href="{{ $posts->previousPageUrl() }}">‹</a></li>
                        @endif
                        @for($i = 1; $i <= min($posts->lastPage(), 5); $i++)
                        <li class="page-item {{ $i == $posts->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $posts->url($i) }}">{{ $i }}</a>
                        </li>
                        @endfor
                        @if($posts->lastPage() > 5)
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                        @endif
                        @if($posts->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $posts->nextPageUrl() }}">›</a></li>
                        @endif
                    </ul>
                </nav>
                <div class="pagination-info">
                    <span class="d-none d-sm-inline">Showing {{ $posts->firstItem() ?? 0 }} to {{ $posts->lastItem() ?? 0 }} of {{ $posts->total() }} results</span>
                    <span class="d-sm-none">{{ $posts->firstItem() ?? 0 }}-{{ $posts->lastItem() ?? 0 }} of {{ $posts->total() }}</span>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="sidebar-card">
                <div class="card-header">Latest Posts</div>
                <div class="card-body">
                    @foreach($latestPosts as $latest)
                    <div class="latest-post">
                        <img src="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $latest->image }}" alt="{{ $latest->name }}" class="latest-post-img" loading="lazy">
                        <div class="latest-post-text">
                            <a href="{{ route('page.show', $latest->paramlink) }}">{{ Str::limit($latest->name, 70) }}</a>
                            <small class="d-block">{{ \Carbon\Carbon::parse($latest->created_at)->format('M d, Y') }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            @if(isset($categoryCounts) && count($categoryCounts) > 0)
            <div class="sidebar-card">
                <div class="card-header">Categories</div>
                <div class="card-body">
                    @foreach(array_slice($categoryCounts, 0, 8, true) as $category => $count)
                    <div class="d-flex justify-content-between mb-2">
                        <a href="{{ url('/category/' . str_replace(' ', '-', $category)) }}">{{ $category }}</a>
                        <span class="badge">{{ $count }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="sidebar-card">
                <div class="card-header">Newsletter</div>
                <div class="card-body">
                    <p>Get latest updates</p>
                    <form action="{{ route('subscribe') }}" method="POST" class="subscribe-form">
                        @csrf
                        <input type="email" name="email" class="form-control" placeholder="Your email" required>
                        <button type="submit" class="btn">Subscribe</button>
                    </form>
                    @if(session('success'))
                    <div style="color:green;font-size:12px;margin-top:5px;text-align:center">{{ session('success') }}</div>
                    @endif
                    @error('email')
                    <div style="color:red;font-size:12px;margin-top:5px;text-align:center">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</div>
@endsection