@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section>
        <h2>Latest Blogs</h2>
        @if($pages->count() > 0)
            @foreach($pages as $page)
                <div class="blog-item">
                    <h3><a href="{{ url('/page/' . $page->id) }}">{{ $page->title }}</a></h3>
                    
                    {{-- Display the image correctly --}}
                    <img src="{{ asset('storage/images/' . $page->image) }}" alt="{{ $page->title }}">
                    
                    {{-- Render the content as HTML instead of plain text --}}
                    <div>{!! Str::limit($page->content, 100) !!}</div>
                    
                    <a href="{{ url('/page/' . $page->id) }}">Read More</a>
                </div>
            @endforeach
        @else
            <p>No pages available.</p>
        @endif
    </section>
@endsection
