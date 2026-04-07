 <!-- Footer -->
<footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
        <div class="row align-items-center text-center text-md-start">
            
            <!-- Left: Logo & Address -->
            <div class="col-md-4 mb-3 mb-md-0">
                <a  href="{{ url('/') }}">
                <img src="https://admin.everglowinfotech.com/storage/website-logo/{{ $Websitedetails?->id }}/{{ $Websitedetails?->logo_path ?? 'logo.webp' }}" alt="Logo" class="mb-2" style="max-height: 50px;"></a>
               <p class="mb-1">{{ $Websitedetails->website_name }}</p>
                <p class="mb-0">{{ $Websitedetails->company_address }}</p>
                <p>Email: {{ $Websitedetails->email }}</p>
            </div>

            <!-- Middle: Popular Categories -->
            <div class="col-md-4 mb-3 mb-md-0">
                <h5 class="fw-bold text-white">POPULAR CATEGORY</h5>
                <ul class="list-unstyled">
                    @if(isset($categoryCounts) && count($categoryCounts) > 0)
                        @foreach($categoryCounts as $category => $count)
                            <li class="category-item">
                                <a href="{{ url('/category/' . str_replace(' ', '-', $category)) }}" class="category-link">
                                    {{ $category }}
                                </a>
                                <span class="category-count">{{ $count }}</span>
                            </li>
                        @endforeach
                    @else
                        <li class="text-white">No categories available</li>
                    @endif
                </ul>
            </div>

            <!-- Right: Subscribe & Social Media -->
            <div class="col-md-4 text-center text-md-end">
                @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
                @endif
                <h5>📩 Subscribe for Updates</h5>
                <form action="{{ route('subscribe') }}" method="POST" class="d-flex flex-column flex-sm-row justify-content-center">
                @csrf 
                    <input type="email" name="email" class="form-control me-sm-2 mb-2 mb-sm-0" placeholder="Enter your email" required>
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
                @if ($errors->any())
                    <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    </div>
                @endif

                <h5 class="mt-3">Follow Us</h5>
                <div class="d-flex justify-content-center justify-content-md-end mt-3">
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-linkedin-in fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-youtube fa-lg"></i></a>
                </div>
            </div>
        </div>

        <!-- Bottom Section: Copyright Left & Quick Links Right -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-5">
            <!-- Left: Copyright -->
            <p class="mb-0 order-2 order-md-1 pt-3 pt-md-0">&copy; {{ date('Y') }} · All rights reserved. <a href="{{ url('/') }}" class="text-white text-decoration-none">{{ $Websitedetails->website_name }}</a></p>

            <!-- Right: Quick Links -->
            <ul class="list-unstyled quick-links d-flex mb-0 order-1 order-md-2">
                 @foreach($commonpages as $commonpage)
        <li class="me-3">
            <a class="w-1/2 min-w-[140px]" href="{{ route('commonpage.show', $commonpage->slug) }}">{{ $commonpage->page_name }}</a>
        </li>
    @endforeach
                <li class="me-3 "><a href="{{ route('contact') }}" class="text-white text-decoration-none">Contact Us</a></li>
                
            </ul>
        </div>
    </div>
</footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Footer Ad Section -->
@if(isset($ads['footer']) && $ads['footer']->isNotEmpty())
    <div class="footer-ad">
        <div class="inside-footer-ad grid-container">
            <aside id="footer-block-21" class="widget inner-padding widget_block">
                <div class="ad-code">
                    {!! $ads['footer']->first()->ad_code !!} <!-- Render the first footer ad code -->
                </div>
            </aside>
        </div>
    </div>
@endif

