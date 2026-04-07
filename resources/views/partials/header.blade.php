<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title',$Websitedetails->website_name)</title>
    <link rel="icon" type="image/webp" href="https://admin.everglowinfotech.com/storage/website-logo/{{ $Websitedetails?->id }}/{{ $Websitedetails?->favicon_path ?? 'favicon.webp' }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link rel="stylesheet" href="{{ asset('themes/' . $Websitedetails->website_theme . '/css/style.css') }}">
     @if(isset($TagManagers) && $TagManagers->isNotEmpty())
     @foreach($TagManagers as $tag)
        {!! $tag->content !!}
     @endforeach
     @endif
   
</head>

    
     <!-- Top Bar for Ads -->
@if(isset($ads['header']) && $ads['header']->isNotEmpty())
    <div class="top-bar top-bar-align-right">
        <div class="inside-top-bar grid-container">
            <aside id="block-21" class="widget inner-padding widget_block">
             {!! $ads['header']->first()->ad_code !!} 
            </aside>
        </div>
    </div>
@endif

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm ">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="https://admin.everglowinfotech.com/storage/website-logo/{{ $Websitedetails?->id }}/{{ $Websitedetails?->logo_path ?? 'logo.webp' }}" alt="Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                     <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact Us</a></li>
                     @foreach($commonpages as $commonpage)
        <li class="nav-item">
            <a class="nav-link" href="{{ route('commonpage.show', $commonpage->slug) }}">{{ $commonpage->page_name }}</a>
        </li>
    @endforeach
                </ul>
            </div>
        </div>
    </nav>