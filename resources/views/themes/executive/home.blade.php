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
        text-align: left;
    }
}
</style>
@section('content')
<div class="container mt-5">
    <!-- Search Form -->
    <div class="row mb-3">
        <div class="col-md-5">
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

    <div class="row">
        <!-- Post Listing -->
        <div class="col-md-8">
            <div class="row">
                @foreach($posts as $post)
                <div class="col-md-4 mb-4">
                    <a href="{{ route('page.show', $post->paramlink) }}" class="text-decoration-none">
                        <div class="card">

                            <img src="https://admin.everglowinfotech.com/storage/websites/{{ $Websitedetails->id }}/{{ $post->image }}"
                                class="card-img-top lazyload" loading="lazy" alt="{{ $post->name }}">
                            <div class="card-body">
                                @foreach(explode(',', $post->categories) as $category)
                                <span class="badge bg-primary">{{ trim($category) }}</span>
                                @endforeach
                                <h5 class="card-title">
                                    <p class="text-dark ">
                                        {{ Str::limit($post->name, 20) }}
                                    </p>
                                </h5>
                                <p class="text-muted small">
                                    <strong>{{ $Websitedetails->website_name }} Team</strong> •
                                    {{ \Carbon\Carbon::parse($post->created_at)->format('F j, Y') }}
                                </p>
                                <!-- <p class="card-text">
                                    {{ Str::words(strip_tags($post->content), 20, '...') }}
                                    <a href="{{ route('page.show', $post->paramlink) }}" class="text-primary">Read More</a>
                                </p> -->
                            </div>
                        </div>
                    </a>
                </div>
                {{-- after every 2 posts, insert a full-width ad --}}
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
        </div>

        <!-- Sidebar (Latest Posts) -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex align-items-center border-bottom">

                    <h5 class="bi bi-list fs-4 me-2 mb-0 fw-bold">Latest Post</h5>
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