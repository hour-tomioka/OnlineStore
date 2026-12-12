{{-- Site footer for the shop and account pages (admin pages have their own small footer) --}}
<footer class="site-footer mt-auto">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-12 col-md-5">
                <a href="{{ route('home') }}" class="footer-brand">
                    <i class="bi bi-bag-heart-fill"></i> {{ config('app.name') }}
                </a>
                <p class="mt-3 mb-0 footer-text">
                    Phone cases, chargers, cables, audio and power banks: everyday tech accessories,
                    delivered with free shipping.
                </p>
            </div>

            <div class="col-6 col-md-3 offset-md-1">
                <h2 class="footer-heading">Shop</h2>
                <ul class="list-unstyled footer-links">
                    <li><a href="{{ route('home') }}">All products</a></li>
                    <li><a href="{{ route('home', ['sort' => 'price_asc']) }}">Lowest prices</a></li>
                    <li><a href="{{ route('cart.index') }}">Your cart</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-3">
                <h2 class="footer-heading">Account</h2>
                <ul class="list-unstyled footer-links">
                    @auth
                        <li><a href="{{ route('dashboard') }}">My account</a></li>
                        <li><a href="{{ route('profile.edit') }}">Profile</a></li>
                        @if (auth()->user()->isAdmin())
                            <li><a href="{{ route('admin.dashboard') }}">Admin area</a></li>
                        @endif
                    @else
                        <li><a href="{{ route('login') }}">Sign in</a></li>
                        <li><a href="{{ route('register') }}">Create an account</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container d-flex flex-column flex-sm-row justify-content-between gap-2 py-3">
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
            <span><i class="bi bi-truck"></i> Free shipping on every order</span>
        </div>
    </div>
</footer>
