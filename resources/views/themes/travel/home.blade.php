@extends("themes." . $Websitedetails->website_theme . ".layouts.app")
@section('title', 'Home')
<style>
@media (max-width: 768px) {


    .card {
        display: flex;
        flex-direction: column;
    }

    .card-img-top {
        width: 292px;
        height: 250px !important;
        object-fit: cover;
    }

    .card-body {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex-grow: 1;
    }

    .btn-container {
        margin-top: auto;
    }
}
</style>
@section('content')
<div class="container mt-4">
    <div class="row">
        <!-- Sidebar Section -->
        <div class="col-md-4 mb-4">
            <div class="sticky-top" style="top: 80px;">
                <div class="card mb-4 grid-item">
                    <div class="card-body">
                        <h5 class="title mb-3">Explore the World</h5>
                        <p class="text-muted">Find inspiration for your next getaway.</p>
                        <form action="{{ route('home') }}" method="GET">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Search by title or category..."
                                    value="{{ request('search') }}">
                                <button type="submit" class="btn btn-dark">Search</button>
                            </div>
                        </form>
                    </div>
                </div>
                @if(isset($ads['header']) && $ads['header']->isNotEmpty())
                <div class="mb-3">
                    @include('partials.gpt-ad', [
                    'ad' => $ads['header']->first(),
                    'overrideId' => $ads['header']->first()->adunit_id . '-header',
                    'lazy' => false
                    ])
                </div>
                @endif

                <div class="card mb-4 grid-item">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0 title">Latest Posts</h5>
                    </div>
                    <div class="card-body">
                        @foreach($latestPosts as $latest)
                        <div class="d-flex align-items-center latest-post mb-3">
                            <!-- Post Image -->

                            <img src="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $latest->image }}"
                                alt="{{ $latest->name }}" class="rounded latest-post-img lazyload" loading="lazy">

                            <!-- Post Text -->
                            <div class="ms-3 flex-grow-1 latest-post-text">
                                <a href="{{ route('page.show', $latest->paramlink) }}"
                                    class="text-dark fw-bold d-block text-decoration-none">
                                    {{ Str::limit($latest->name, 60) }}
                                </a>
                                <small class="text-muted d-block">
                                    {{ \Carbon\Carbon::parse($latest->created_at)->format('F d, Y') }}
                                </small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                @if(isset($ads['sidebar']) && $ads['sidebar']->isNotEmpty())
                <div class="mb-3">
                    @include('partials.gpt-ad', [
                    'ad' => $ads['sidebar']->first(),
                    'overrideId' => $ads['sidebar']->first()->adunit_id . '-sidebar1',
                    'lazy' => false
                    ])
                </div>
                @endif

                <div class="card grid-item">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0 title">Categories</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        @foreach($categoryCounts as $category => $count)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ url('/category/' . str_replace(' ', '-', $category)) }}" class="text-decoration-none">
                                {{ $category }}
                            </a>
                            <span class="badge bg-primary rounded-pill">{{ $category->posts_count ?? '' }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                @if(isset($ads['sidebar2']) && $ads['sidebar2']->isNotEmpty())
                <div class="mt-3">
                    @include('partials.gpt-ad', [
                    'ad' => $ads['sidebar2']->first(),
                    'overrideId' => $ads['sidebar2']->first()->adunit_id . '-sidebar2',
                    'lazy' => false
                    ])
                </div>
                @endif
            </div>
        </div>

        <div class="col-md-8">
            <!-- Featured Post -->
            @if(isset($featured_post))
            <div class="card mb-4 grid-item">
                <div class="image-container">
                    <img src="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $featured_post->image }}" class="card-img-top lazyload" loading="lazy" alt="{{ $featured_post->name }}">
                    <span class="category-badge">Featured</span>
                </div>
                <div class="card-body">
                    <h2 class="h4 title"><a class="text-decoration-none" href="{{ route('page.show', $featured_post->paramlink) }}">{{ $featured_post->name }}</a></h2>
                    <p class="text-muted small meta-info">
                        <strong>{{ $Websitedetails->website_name }} Team</strong> •
                        {{ \Carbon\Carbon::parse($featured_post->created_at)->format('F j, Y') }}
                    </p>
                    <p class="card-text">{{ Str::words(strip_tags($featured_post->content ?? ''), 28, '...') }}</p>
                    <a href="{{ route('page.show', $featured_post->paramlink) }}" class="btn btn-dark">Read More</a>
                </div>
            </div>
            @endif

           <div class="grid-container">
    @foreach($posts as $post)
    <div class="grid-item">
        <a href="{{ route('page.show', $post->paramlink) }}" class="text-decoration-none">
            <div class="card">
                <div class="image-container">
                    <img src="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $post->image }}"
                         class="card-img-top lazyload" loading="lazy" alt="{{ $post->name }}">
                </div>
                <div class="card-body">
                    @foreach(explode(',', $post->categories) as $category)
                    <span class="badge bg-primary">{{ trim($category) }}</span>
                    @endforeach
                    <h5 class="card-title title">{{ Str::limit($post->name, 20) }}</h5>
                    <p class="text-muted small meta-info">
                        <strong>{{ $Websitedetails->website_name }} Team</strong> •
                        {{ \Carbon\Carbon::parse($post->created_at)->format('F j, Y') }}
                    </p>
                </div>
                <div class="card-footer bg-white border-0">
                    <a href="{{ route('page.show', $post->paramlink) }}" class="btn btn-dark w-100">Read More</a>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>

        </div>
    </div>

    <div class="d-flex flex-column align-items-center mt-4">
        <!-- Pagination -->
        <div>
            {{ $posts->withQueryString()->links() }}
            <!-- {{ $posts->appends(['search' => request('search')])->links() }} -->
        </div>
        <div class="mt-2 text-muted">
            Showing {{ $posts->firstItem() }} to {{ $posts->lastItem() }} of {{ $posts->total() }} results
        </div>
    </div>
</div>
@endsection
