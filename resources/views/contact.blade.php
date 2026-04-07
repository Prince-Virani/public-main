@extends("themes." . $Websitedetails->website_theme . ".layouts.app")

@section('content')
<div class="container mt-4" style="max-width: 650px;">
    <h1 class="text-center mb-5">Contact Us</h1>
    <p class="text-center">If you have any questions, feel free to reach out to us!</p>
    <form action="{{ route('contact.submit') }}" method="POST" class="needs-validation bg-light p-4 rounded shadow-sm" novalidate>
        @csrf
        <div class="mb-4">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="mb-4">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-4">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" name="message" rows="2" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary w-80">Send Message</button>
    </form>
</div>

<style>
    
    .form-control {
        font-size: 18px;
        padding: 12px;
    }
    .btn {
        font-size: 20px;
        
    }
    @media (max-width: 576px) {
        
        .form-control {
            font-size: 16px;
            padding: 10px;
        }
        .btn {
            font-size: 18px;
            padding: 12px;
        }
    }
</style>
@endsection