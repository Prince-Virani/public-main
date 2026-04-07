@extends("themes." . $Websitedetails->website_theme . ".layouts.app")

@section('title', $page->page_name)

@section('content')
<div class="container mt-5">
    
 {!! $page->content !!}
       
</div>
@endsection
