<footer class="site-footer">
    <div class="site-footer__inner">
        <section class="site-footer__about" aria-labelledby="footer-brand">
            <a class="site-footer__brand" href="{{ route('home') }}" id="footer-brand">
                <img src="{{ asset('images/Logo MIU.webp') }}" alt="" width="40" height="40" loading="lazy">
                <span>Mitra Inovasi Unggul</span>
            </a>
            <p>
                MIU dari PT. Mitra Inovasi Unggul adalah Software House yang didirikan untuk
                menyediakan semua jenis Aplikasi Pembantu Perusahaan untuk mendapatkan Keunggulan Bisnis.
            </p>
        </section>

        <nav class="site-footer__information" aria-label="Informasi">
            <h2>Informasi</h2>
            <a href="{{ route('about') }}">About Us</a>
            <a href="{{ route('home') }}#faq-title">FAQs</a>
            <a href="{{ route('contact') }}">Contact Us</a>
            <a href="{{ route('blog.index') }}">Blog</a>
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                @endif
                <span class="site-footer__account">Masuk sebagai {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="site-footer__login" type="submit">Logout</button>
                </form>
            @else
                <button class="site-footer__login" type="button" aria-haspopup="dialog" aria-controls="footer-login-dialog" data-login-open>Login</button>
            @endauth
        </nav>

        <nav class="site-footer__products" aria-label="Product">
            <h2>Product</h2>
            <a href="{{ route('products.show', 'inventory') }}">IT Inventory (ERP)</a>
            <a href="{{ route('products.show', 'cn-app') }}">CN App</a>
            <a href="{{ route('products.show', 'internal-app') }}">Basic Internal App</a>
        </nav>

        <section class="site-footer__contact" aria-labelledby="footer-contact-title">
            <h2 id="footer-contact-title">Contact MIU</h2>
            <address>
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 22s8-7.1 8-14A8 8 0 1 0 4 8c0 6.9 8 14 8 14Z"/>
                    <circle cx="12" cy="8" r="2.5"/>
                </svg>
                <span>Jl. Tanah Abang II No.68A, RT.1/RW.5, Petojo Selatan, Kecamatan Gambir, Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10160</span>
            </address>
            <a href="tel:+6285814409262">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m7.2 3.5 3 4.2-2 2a14.4 14.4 0 0 0 6.1 6.1l2-2 4.2 3-.9 3.2c-.2.7-.9 1.1-1.6 1C9.1 19.7 4.3 14.9 3 8c-.1-.7.3-1.4 1-1.6l3.2-.9Z"/>
                </svg>
                <span>+62 858 1440 9262</span>
            </a>
            <a href="mailto:ptmitrainovasinggul@yahoo.com">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 5h18v14H3V5Zm1.5 1.5 7.5 6 7.5-6"/>
                </svg>
                <span>ptmitrainovasinggul@yahoo.com</span>
            </a>
        </section>

        <p class="site-footer__copyright">Copyright &copy; {{ now()->year }} PT. Mitra Inovasi Unggul</p>
    </div>

    <dialog class="footer-login-dialog" id="footer-login-dialog" aria-labelledby="footer-login-title" data-login-dialog @if (session('open_login_dialog')) data-login-autopen @endif>
        <div class="footer-login-dialog__card">
            <button class="footer-login-dialog__close" type="button" aria-label="Tutup form login" data-login-close>
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
            </button>
            <p class="footer-login-dialog__eyebrow">Login Form</p>
            <h2 id="footer-login-title">Silahkan Masuk</h2>
            <form class="footer-login-dialog__form" action="{{ route('login.submit') }}" method="POST">
                @csrf
                <label for="footer-login-email">Email</label>
                <input id="footer-login-email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@perusahaan.com" autocomplete="username" required>
                @error('email')
                    <p class="footer-login-dialog__status" role="alert">{{ $message }}</p>
                @enderror

                <label for="footer-login-password">Password</label>
                <input id="footer-login-password" name="password" type="password" autocomplete="current-password" required>
                @error('password')
                    <p class="footer-login-dialog__status" role="alert">{{ $message }}</p>
                @enderror
                @if (session('login_error'))
                    <p class="footer-login-dialog__status" role="alert">{{ session('login_error') }}</p>
                @endif

                <button class="footer-login-dialog__submit" type="submit">Masuk</button>
                <p class="footer-login-dialog__status">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>.</p>
            </form>
        </div>
    </dialog>
</footer>
