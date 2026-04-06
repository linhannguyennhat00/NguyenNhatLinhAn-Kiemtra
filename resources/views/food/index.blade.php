@extends('layouts.food')

@section('title', 'Trang chủ - AT10 FOOD')

@section('hero')
    <div id="main-slider" class="hero-slider">
        <div class="main-slide hero-slide active"
            style="background-image: url('https://at10.mediawz.com/wp-content/uploads/2019/06/ms_banner_img1.jpg');">
            <div class="hero-content">
                <h2 class="hero-title">Thực phẩm hữu cơ 1</h2>
                <p class="hero-subtitle">Tốt cho sức khỏe, tốt cho cuộc sống 1</p>
                <a href="#" class="btn-shopNow">Mua ngay</a>
            </div>
        </div>
        <div class="main-slide hero-slide"
            style="background-image: url('https://at10.mediawz.com/wp-content/uploads/2019/06/ms_banner_img2.jpg');">
            <div class="hero-content">
                <h2 class="hero-title">Thực phẩm hữu cơ 2</h2>
                <p class="hero-subtitle">Tốt cho sức khỏe, tốt cho cuộc sống 2</p>
                <a href="#" class="btn-shopNow">Mua ngay</a>
            </div>
        </div>
        <div class="main-slide hero-slide"
            style="background-image: url('https://at10.mediawz.com/wp-content/uploads/2019/06/ms_banner_img3.jpg');">
            <div class="hero-content">
                <h2 class="hero-title">Thực phẩm hữu cơ 3</h2>
                <p class="hero-subtitle">Tốt cho sức khỏe, tốt cho cuộc sống 3</p>
                <a href="#" class="btn-shopNow">Mua ngay</a>
            </div>
        </div>
        <div class="slider-dots">
            <span class="dot active"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>
    </div>
@endsection

@section('content')

    <!-- Giới Thiệu Section -->
    <div class="intro-section">
        <h2 class="intro-title">Giới Thiệu</h2>
        <div class="container">
            <div class="intro-grid">
                <div class="intro-left">
                    <div class="about-item text-right">
                        <div class="about-content">
                            <h4>100% Tự Nhiên</h4>
                            <p>Chúng tôi quan tâm đến những gì bạn ăn. Chúng tôi muốn sản xuất thực phẩm vừa bổ dưỡng cho cơ
                                thể vừa có hương vị thơm ngon.</p>
                        </div>
                        <div class="about-icon">
                            <img src="https://at10.mediawz.com/wp-content/uploads/2019/06/hab_left_icon_1.png" alt="Icon">
                        </div>
                    </div>
                    <div class="about-item text-right">
                        <div class="about-content">
                            <h4>Luôn tươi mới</h4>
                            <p>Rau củ cần để khô ráo trong ngăn riêng, và tuyệt đối không xếp quá đầy tủ lạnh để đảm bảo khí
                                lạnh lưu thông.</p>
                        </div>
                        <div class="about-icon">
                            <img src="https://at10.mediawz.com/wp-content/uploads/2019/06/hab_left_icon_2.png" alt="Icon">
                        </div>
                    </div>
                </div>

                <div class="intro-center text-center">
                    <img src="https://at10.mediawz.com/wp-content/uploads/2019/06/hab_center_img.jpg" alt="Center Image"
                        class="round-center-img">
                </div>

                <div class="intro-right">
                    <div class="about-item text-left">
                        <div class="about-icon">
                            <img src="https://at10.mediawz.com/wp-content/uploads/2019/06/hab_right_icon_1.png" alt="Icon">
                        </div>
                        <div class="about-content">
                            <h4>Sản phẩm tự nhiên</h4>
                            <p>Chúng thân thiện với môi trường, an toàn cho sức khỏe, tiêu biểu như nông sản hữu cơ, mỹ
                                phẩm thiên nhiên, và các sản phẩm chăm sóc sức khỏe thảo dược.</p>
                        </div>
                    </div>
                    <div class="about-item text-left">
                        <div class="about-icon">
                            <img src="https://at10.mediawz.com/wp-content/uploads/2019/06/hab_right_icon_2.png" alt="Icon">
                        </div>
                        <div class="about-content">
                            <h4>Chất lượng tốt nhất</h4>
                            <p>Đây là sự kết hợp giữa tính năng ưu việt, sự tin cậy, và sự hài lòng hoàn toàn của người
                                dùng thông qua quá trình sản xuất cải tiến, không khiếm khuyết.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="parallax-banner">
        <div class="parallax-content">
            <h4 class="parallax-up">Thực phẩm tốt</h4>
            <h2 class="parallax-bold">Cảm xúc vui</h2>
            <p class="parallax-down">Thực phẩm của chúng tôi luôn tươi mới, không chất độc hại</p>
            <a href="#" class="btn-shopNow">Xem ngay</a>
        </div>
    </div>

    <div class="container section">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Category Tabs Navigation -->
        <div class="category-tabs">
            <ul id="category-filter">
                <li><a href="javascript:void(0)" class="category-tab active" data-filter="all">TẤT CẢ</a></li>
                @foreach($foodsByCategory as $category => $foods)
                    <li><a href="javascript:void(0)" class="category-tab"
                            data-filter="{{ Str::slug($category) }}">{{ strtoupper($category) }}</a></li>
                @endforeach
                <li><a href="{{ route('food.create') }}" class="add-btn">+ Thêm Mới</a></li>
            </ul>
        </div>

        <!-- Product Grid -->
        <div class="product-grid" id="product-grid">
            @foreach($foodsByCategory as $category => $foods)
                @foreach($foods as $food)
                    <div class="product-card" data-category="{{ Str::slug($category) }}" style="transition: all 0.3s ease;">
                        <a href="{{ route('food.preview', $food->id) }}" class="product-link">
                            <div class="product-image-wrapper">
                                <img src="{{ $food->image }}" alt="{{ $food->name }}" class="product-image">
                            </div>
                            <div class="product-info">
                                <h3 class="product-name">{{ $food->name }}</h3>
                                <div class="product-prices">
                                    <span class="price">{{ number_format($food->price, 0, ',', '.') }}đ</span>
                                    @if($food->old_price)
                                        <span class="old-price">{{ number_format($food->old_price, 0, ',', '.') }}đ</span>
                                    @endif
                                </div>
                                <span class="detail-btn">CHI TIẾT</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            @endforeach
        </div>
    </div>

    <!-- Sản Phẩm Nổi Bật Section -->
    <div class="featured-product-section section">
        <div class="container">
            <h2 class="intro-title text-center">Sản Phẩm Nổi Bật</h2>

            <div class="featured-showcase">
                <div class="featured-visual">
                    <img src="https://cdn.medigoapp.com/product/cay_mong_toi_c5d0882fe4.png" alt="MỒNG TƠI JS"
                        class="featured-main-img">
                    <div class="f-badge f-sodium"><span class="dot"></span> 10mg Sodium</div>
                    <div class="f-badge f-fiber"><span class="dot"></span> 2g Fiber</div>
                    <div class="f-badge f-vitaminc"><span class="dot"></span> 17mg Vitamin C</div>
                </div>

                <div class="featured-info">
                    <h3>MÙNG TƠI</h3>
                    <div class="featured-prices">
                        <span class="price large">12,000đ</span>
                        <span class="old-price">15,000đ</span>
                    </div>
                    <p class="featured-desc">Rau mồng tơi hữu cơ (Basella alba) là loại rau chù lực trong họ mồng tơi, có
                        xuất xứ từ vùng nhiệt đới châu Á. Nó là cây thân thảo, sống hàng năm, chứa nhiều vitamin A, C và
                        sắt, rất tốt cho tiêu hóa.</p>
                    <a href="{{ route('food.show', 2) }}" class="btn btn-primary btn-chip">CHI TIẾT</a>
                </div>
            </div>

            <div class="featured-gallery">
                <button class="gallery-nav prev"><svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor"
                        stroke-width="2" fill="none">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 8 8 12 12 16"></polyline>
                    </svg></button>
                <div class="gallery-viewport">
                    <div class="gallery-images">
                        <img src="https://suckhoedoisong.qltns.mediacdn.vn/324455921873985536/2022/2/19/cach-lam-nuoc-cam-ep-ngon-va-thom-ket-hop-voi-le-va-gung-5-1645248090817401855254.jpg"
                            alt="Juice 1" class="gallery-thumb">
                        <img src="https://media.baoquangninh.vn/upload/image/202302/medium/2058417_a7e405f893a52808c76d878dc8c19d30.jpg"
                            alt="Juice 2" class="gallery-thumb">
                        <img src="https://cdn.eva.vn/upload/1-2020/images/2020-01-24/uong-sinh-to-bo-chuoi-co-tac-dung-gi-voi-suc-khoe-va-lam-dep-b1-1579804702-107-width550height366.jpg"
                            alt="Juice 3" class="gallery-thumb">
                        <img src="https://static.tuoitre.vn/tto/i/s626/2017/04/08/hinh-2-1491643785.jpg" alt="Juice 4"
                            class="gallery-thumb">
                        <img src="https://media.vov.vn/sites/default/files/styles/large/public/2025-09/ca_chua.jpg"
                            alt="Juice 5" class="gallery-thumb">
                        <img src="https://file.hstatic.net/200000528965/article/h1-nho-xanh-khong-hat-la-gi_1452e38d9409484c8a037abf30509ab9.jpg"
                            alt="Juice 6" class="gallery-thumb">
                    </div>
                </div>
                <button class="gallery-nav next"><svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor"
                        stroke-width="2" fill="none">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 16 16 12 12 8"></polyline>
                    </svg></button>
            </div>
        </div>
    </div>

    <!-- Testimonial Section -->
    <div class="testimonial-section">
        <h2 class="intro-title text-center text-white">Nhận Xét Của Khách Hàng</h2>
        <div class="container relative">
            <div class="testimonial-grid">
                <div class="testimonial-item">
                    <div class="quote-icon">"</div>
                    <h4>NGUYỄN THANH</h4>
                    <p>Chúng tôi rất hài lòng về sản phẩm của công ty. Cảm ơn bạn đã mang đến sản phẩm tuyệt vời như vậy.
                        Chúng tôi sẽ tiếp tục</p>
                </div>
                <div class="testimonial-item">
                    <div class="quote-icon">"</div>
                    <h4>TRẦN TÂM</h4>
                    <p>Chúng tôi rất hài lòng về sản phẩm của công ty. Cảm ơn bạn đã mang đến sản phẩm tuyệt vời như vậy.
                        Chúng tôi sẽ tiếp tục</p>
                </div>
                <div class="testimonial-item">
                    <div class="quote-icon">"</div>
                    <h4>HUỲNH ĐÔNG</h4>
                    <p>Chúng tôi rất hài lòng về sản phẩm của công ty. Cảm ơn bạn đã mang đến sản phẩm tuyệt vời như vậy.
                        Chúng tôi sẽ tiếp tục</p>
                </div>
            </div>
            <button class="testi-nav prev"><svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor"
                    stroke-width="2" fill="none">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 8 8 12 12 16"></polyline>
                </svg></button>
            <button class="testi-nav next"><svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor"
                    stroke-width="2" fill="none">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 16 16 12 12 8"></polyline>
                </svg></button>
        </div>
    </div>

    <!-- News Section -->
    <div class="news-section section">
        <div class="container">
            <h2 class="intro-title text-center">Tin Tức</h2>

            <div class="news-layout">
                <div class="news-main">
                    <img src="https://images.unsplash.com/photo-1600271886742-f049cd451bba?auto=format&fit=crop&w=600&h=500&q=80"
                        alt="News Image">
                    <div class="news-content">
                        <h3>Làm thế nào để chọn thực phẩm sạch</h3>
                        <p>Người xưa có câu "nhất dáng nhì da" cho thấy làn da rất quan trọng trong việc thu hút người đối
                            diện. Đối với người có cơ địa dễ lên mụn thì cần phải có một chế độ sinh hoạt cũng như ăn uống
                            điều độ hợp lý. Ăn uống[...]</p>
                        <a href="#" class="read-more">Xem thêm →</a>
                        <span class="news-date">🗓 06/06/2019</span>
                    </div>
                </div>

                <div class="news-sidebar">
                    <div class="news-item">
                        <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=150&h=150&q=80"
                            alt="News 1">
                        <div class="news-item-content">
                            <h4>Lợi ích tuyệt vời của Thực phẩm hữu cơ</h4>
                            <p>Người xưa có câu "nhất dáng nhì da" cho thấy làn da rất quan trọng trong việc thu hút người
                                đối diện...</p>
                            <a href="#" class="read-more">Xem thêm →</a>
                        </div>
                    </div>
                    <div class="news-item">
                        <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?auto=format&fit=crop&w=150&h=150&q=80"
                            alt="News 2">
                        <div class="news-item-content">
                            <h4>Làm thế nào để chọn thực phẩm sạch</h4>
                            <p>Người xưa có câu "nhất dáng nhì da" cho thấy làn da rất quan trọng trong việc thu hút người
                                đối diện...</p>
                            <a href="#" class="read-more">Xem thêm →</a>
                        </div>
                    </div>
                    <div class="news-item">
                        <img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=150&h=150&q=80"
                            alt="News 3">
                        <div class="news-item-content">
                            <h4>Cách chế biến thực phẩm tốt nhất</h4>
                            <p>Người xưa có câu "nhất dáng nhì da" cho thấy làn da rất quan trọng trong việc thu hút người
                                đối diện...</p>
                            <a href="#" class="read-more">Xem thêm →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.slider-dots .dot');

        let currentSlide = 0;

        function showSlide(index) {
            slides.forEach(s => s.classList.remove('active'));
            dots.forEach(d => d.classList.remove('active'));

            currentSlide = index;
            if (currentSlide >= slides.length) currentSlide = 0;
            if (currentSlide < 0) currentSlide = slides.length - 1;

            if (slides[currentSlide]) slides[currentSlide].classList.add('active');
            if (dots[currentSlide]) dots[currentSlide].classList.add('active');
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showSlide(index);
            });
        });

        setInterval(() => {
            showSlide(currentSlide + 1);
        }, 6000); // 6s per slide

        // Category Filter Logic
        const filterTabs = document.querySelectorAll('.category-tab');
        const productCards = document.querySelectorAll('.product-card');

        filterTabs.forEach(tab => {
            tab.addEventListener('click', function () {
                // Toggle Active Class
                filterTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                const filterValue = this.getAttribute('data-filter');

                productCards.forEach(card => {
                    if (filterValue === 'all' || card.getAttribute('data-category') === filterValue) {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'scale(1)';
                        }, 10);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.8)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });

        // Juice Gallery Slider Logic
        const galleryPrev = document.querySelector('.gallery-nav.prev');
        const galleryNext = document.querySelector('.gallery-nav.next');
        const galleryTrack = document.querySelector('.gallery-images');
        const galleryItems = document.querySelectorAll('.gallery-images img');

        let galleryIndex = 0;
        const itemWidth = 300; // From CSS
        const gap = 40; // From CSS

        function updateGallery() {
            const moveX = galleryIndex * (itemWidth + gap);
            galleryTrack.style.transform = `translateX(-${moveX}px)`;

            // No longer disabling buttons for looping experience
            galleryPrev.style.opacity = '1';
            galleryPrev.style.pointerEvents = 'auto';
            galleryNext.style.opacity = '1';
            galleryNext.style.pointerEvents = 'auto';
        }

        galleryNext.addEventListener('click', () => {
            const visibleItems = Math.floor(document.querySelector('.gallery-viewport').offsetWidth / (itemWidth + gap));
            const maxIndex = Math.max(0, galleryItems.length - visibleItems);

            if (galleryIndex < maxIndex) {
                galleryIndex++;
            } else {
                galleryIndex = 0; // Loop back to start
            }
            updateGallery();
        });

        galleryPrev.addEventListener('click', () => {
            const visibleItems = Math.floor(document.querySelector('.gallery-viewport').offsetWidth / (itemWidth + gap));
            const maxIndex = Math.max(0, galleryItems.length - visibleItems);

            if (galleryIndex > 0) {
                galleryIndex--;
            } else {
                galleryIndex = maxIndex; // Loop to end
            }
            updateGallery();
        });

        window.addEventListener('resize', updateGallery);
        updateGallery();
    </script>
@endsection