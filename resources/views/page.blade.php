@extends("themes.{$Websitedetails->website_theme}.layouts.app")

@section('title', $page->name)

@section('content')
<style>
  @media (max-width: 768px) {
    .sticky-header {
      position: sticky;
      top: 15px;
      z-index: 1000;
      padding: 10px;
    }
  }

  .other-blog-btn {
    display: block;
    width: 100%;
    background: #eaf3ff;
    border: 3px solid #00f0ff;
    padding: 16px 20px;
    border-radius: 12px;
    margin-bottom: 15px;
    font-weight: 700;
    transition: transform 0.2s;
    text-decoration: none;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .other-blog-btn:hover {
    background: #d5ecff;
    transform: translateY(-2px);
  }

  .other-blog-btn.active {
    background: #00aaff;
    color: #fff;
  }

  .gpt-ad-block {
    position: relative;
    margin: 20px 0;
    text-align: center;
  }

  .ad-placeholder {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-style: italic;
    background: rgba(255, 255, 255, 0.85);
    z-index: 10;
  }

  .custom-img {
    width: 100%;
    max-height: 400px;
    object-fit: cover;
  }

  @media (max-width: 768px) {
    .custom-img {
      max-height: 200px;
    }
  }
</style>

<div class="container mt-1" data-show-loader="{{ ($showLoader ?? false) && $PageActiveCount > 0 ? '1' : '0' }}">
  <div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">

      <div class="sticky-header mb-3">
        <a href="{{ url()->previous() }}" class="btn btn-light border">← Back to Home</a>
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

      <h1 class="text-center fw-bold mb-4">{{ $page->name }}</h1>
        <!-- @if(isset($ads['custom_page']) && $ads['custom_page']->isNotEmpty())
      <div class="mb-3">
        @include('partials.gpt-ad', [
        'ad' => $ads['custom_page']->first(),
        'overrideId' => $ads['custom_page']->first()->adunit_id . '-custom-page',
        'lazy' => false
        ])
      </div>
      @endif -->

      <div class="mb-4">
        <img
          src="https://admin.videolite.in/storage/websites/{{ $Websitedetails->id }}/images/{{ basename($page->image) }}"
          class="img-fluid rounded shadow custom-img"
          alt="{{ $page->name }}"
          width="800" height="400">
      </div>

      @if(!empty($otherBlogs) && $otherBlogs->count())
      <div class="mb-4">
        <h5>Explore more…</h5>
        @foreach($otherBlogs as $i => $blog)
        <a
          href="{{ url($blog->paramlink) }}"
          class="other-blog-btn blog-redirect-btn {{ $i===0 ? 'active' : '' }}"
          title="{{ $blog->name }}">
          {{ Str::words($blog->name, 15, '...') }}
        </a>
        @endforeach
      </div>
      @endif

      <section class="content">
        {!! $page->rendered_content !!}
      </section>
    </div>
  </div>
</div>

<div id="page-root" data-targeting-value="{{ $page->targeting_key_value }}"></div>
<script src="{{ asset('js/page-scripts.js') }}" defer></script>

@endsection