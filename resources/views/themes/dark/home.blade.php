@extends("themes." . $Websitedetails->website_theme . ".layouts.app")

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
<div class="container py-2">
    <!-- Search Form -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form action="{{ route('home') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control form-control-lg"
                        placeholder="Search posts or categories..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">Go</button>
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
        <!-- Main Posts -->
        <div class="col-lg-8">
            <div class="row">
                @foreach($posts as $post)
                <div class="col-md-6 mb-4">
                    <a href="{{ route('page.show', $post->paramlink) }}" class="text-decoration-none text-dark">
                        <div class="card shadow-sm">
                            <img src="https://admin.videolite.in/storage/websites/{{ $Websitedetails->id }}/{{ $post->image }}"
                                alt="{{ $post->name }}" class="card-img-top" loading="lazy">
                            <div class="card-body">
                                <h5 class="fw-bold mb-2">{{ Str::limit($post->name, 30) }}</h5>
                                @foreach(explode(',', $post->categories) as $category)
                                <span class="badge bg-secondary me-1">{{ trim($category) }}</span>
                                @endforeach
                                <p class="text-muted small mt-2">
                                    <strong>By {{ $Websitedetails->website_name }}</strong> •
                                    {{ \Carbon\Carbon::parse($post->created_at)->format('M d, Y') }}
                                </p>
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


        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-dark text-white fw-bold">Latest Posts</div>
                <div class="card-body">
                    @foreach($latestPosts as $latest)
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://admin.videolite.in/storage/websites/{{ $Websitedetails->id }}/{{ $latest->image }}"
                            alt="{{ $latest->name }}" class="latest-post-img me-3" loading="lazy">
                        <div>
                            <a href="{{ route('page.show', $latest->paramlink) }}"
                                class="fw-semibold text-dark d-block text-decoration-none">
                                {{ Str::limit($latest->name, 50) }}
                            </a>
                            <small
                                class="text-muted">{{ \Carbon\Carbon::parse($latest->created_at)->format('M d, Y') }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4 text-center">
        {{ $posts->withQueryString()->links() }}
        <div class="text-muted mt-2">
            Showing {{ $posts->firstItem() }} to {{ $posts->lastItem() }} of {{ $posts->total() }} results
        </div>
    </div>
</div>
@endsection