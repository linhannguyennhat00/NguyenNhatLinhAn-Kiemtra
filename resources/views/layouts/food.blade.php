<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Thực Phẩm Hữu Cơ AT10')</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Libre+Franklin:300,300i,400,400i,600,600i,800,800i&subset=latin,latin-ext" rel="stylesheet">
    <script defer src="https://use.fontawesome.com/releases/v5.0.6/js/all.js"></script>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.6/css/all.css">
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header id="header">
    <div class="hd-desktop">
        <!-- Top Contact Info & Cart -->
        <div id="hd-top" class="hd-top">
            <div class="container">
                <div class="top-row">
                    <div class="top-left">
                        <div class="hdt-contact">
                            <a href="tel:0123.456.789"><i class="fas fa-phone"></i> 0123.456.789</a>
                            <a href="mailto:contact@demo.com"><i class="fas fa-envelope"></i> contact@demo.com</a>
                            <a href="javascript:void(0)"><i class="far fa-clock"></i> Mở cửa từ 8:00 - 22:00</a>
                        </div>
                    </div>
                    
                    <div class="top-right">
                        <div class="hdt-account">
                            <a href="#">Đăng nhập</a>
                            <a href="#">Đăng ký</a>
                        </div>
                        <div class="hdt-cart desktop-cart-wrapper">
                            <a href="javascript:void(0)" class="hd-cart-btn">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="hd-cart-count">0</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Logo & Navigation -->
        <div id="hd-center" class="hd-center">
            <div class="container">
                <div class="center-row">
                    <div class="hd-logo">
                        <a href="{{ route('food.index') }}">
                            <img src="https://at10.mediawz.com/wp-content/uploads/2021/06/AT10-1.png" alt="AT10 FOOD" style="max-height: 40px;">
                        </a>
                    </div>
                    
                    <div class="hd-menu">
                        <nav id="header-main-mn" class="main-nav">
                            <ul>
                                <li class="{{ Request::is('/') ? 'active' : '' }}"><a href="{{ route('food.index') }}">Trang chủ</a></li>
                                <li class="{{ Request::is('gioi-thieu') ? 'active' : '' }}"><a href="{{ route('food.about') }}">Giới thiệu</a></li>
                                <li class="{{ Request::is('san-pham') ? 'active' : '' }}"><a href="{{ route('food.products') }}">Sản phẩm</a></li>
                                <li class="{{ Request::is('lien-he') ? 'active' : '' }}"><a href="{{ route('food.contact') }}">Liên hệ</a></li>
                                <li class="{{ Request::is('huong-dan-mua-hang') ? 'active' : '' }}"><a href="{{ route('food.buying_guide') }}">Hướng dẫn mua hàng</a></li>
                            </ul>
                        </nav>
                        
                        <div class="hc-search-wrapper">
                            <a href="javascript:void(0)" class="search-toggle"><i class="fas fa-search"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Mobile Header -->
    <div class="mobile-header">
        <div class="container mobile-row">
            <div class="hd-logo">
                <a href="{{ route('food.index') }}">
                    <img src="https://at10.mediawz.com/wp-content/uploads/2021/06/AT10-1.png" alt="AT10 FOOD">
                </a>
            </div>
            <div class="hd-btnMenu">
                <button id="mobile-menu-btn" class="icon-fallback-text site-nav__link">
                    <span>Menu</span> <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile Drawer -->
    <nav id="mobile-nav" class="mobile-nav-drawer">
        <ul>
            <li class="{{ Request::is('/') ? 'active' : '' }}"><a href="{{ route('food.index') }}">Trang chủ</a></li>
            <li class="{{ Request::is('gioi-thieu') ? 'active' : '' }}"><a href="{{ route('food.about') }}">Giới thiệu</a></li>
            <li class="{{ Request::is('san-pham') ? 'active' : '' }}"><a href="{{ route('food.products') }}">Sản phẩm</a></li>
            <li class="{{ Request::is('lien-he') ? 'active' : '' }}"><a href="{{ route('food.contact') }}">Liên hệ</a></li>
            <li class="{{ Request::is('huong-dan-mua-hang') ? 'active' : '' }}"><a href="{{ route('food.buying_guide') }}">Hướng dẫn mua hàng</a></li>
        </ul>
    </nav>
</header>

    @yield('hero')

    <main class="main-content">
        @yield('content')
    </main>

    <!-- Main Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-logo">
                <img src="https://at10.mediawz.com/wp-content/uploads/2021/06/AT10-1.png" alt="AT10 FOOD" style="max-height: 40px; filter: brightness(0) invert(1);">
            </div>
            <div class="footer-socials">
                <a href="#"><svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg></a>
                <a href="#"><svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></a>
                <a href="#"><svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33 2.78 2.78 0 0 0 1.94 2c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.33 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg></a>
                <a href="#"><svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg></a>
            </div>

            <div class="footer-grid">
                <div class="footer-col">
                    <h4>LIÊN HỆ</h4>
                    <ul>
                        <li><span class="icon">📍</span> Số 123 Đường Phan Chu Trinh, Quận 10, TP.HCM</li>
                        <li><span class="icon">📞</span> 0123.456.789</li>
                        <li><span class="icon">✉</span> contact@demo.com</li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>HỖ TRỢ KHÁCH HÀNG</h4>
                    <ul>
                        <li><a href="#">Kinh nghiệm mua hàng</a></li>
                        <li><a href="#">Hướng dẫn mua hàng</a></li>
                        <li><a href="#">Chính sách đổi trả</a></li>
                        <li><a href="#">Hình thức thanh toán</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>LIÊN KẾT NHANH</h4>
                    <ul>
                        <li><a href="#">Trang chủ</a></li>
                        <li><a href="#">Hình thức thanh toán</a></li>
                        <li><a href="#">Chính sách đổi trả</a></li>
                        <li><a href="#">Kinh nghiệm mua hàng</a></li>
                        <li><a href="#">Hướng dẫn mua hàng</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>GALLERY</h4>
                    <div class="footer-gallery">
                        <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=300&h=300&fit=crop" alt="1">
                        <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=300&h=300&fit=crop" alt="2">
                        <img src="https://images.unsplash.com/photo-1610348725531-843dff563e2c?w=300&h=300&fit=crop" alt="3">
                        <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=300&h=300&fit=crop" alt="4">
                        <img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=300&h=300&fit=crop" alt="5">
                        <img src="https://images.unsplash.com/photo-1595981234058-a9302fb97229?w=300&h=300&fit=crop" alt="6">
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>Copyrights © 2026 AT10 FOOD.</p>
        </div>
    </footer>

    <a href="#" class="scroll-top-btn">
        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>
    </a>

    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('main-nav').classList.toggle('active-menu');
        });

        document.querySelector('.scroll-top-btn').addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>
    
    @yield('scripts')
</body>
</html>
