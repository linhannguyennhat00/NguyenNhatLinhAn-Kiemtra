@extends('layouts.food')

@section('title', 'Liên hệ - AT10 FOOD')

@section('content')
    <!-- Breadcrumb Header -->
    <section id="breadcrumb-wrapper" class="breadcrumb-w-img"
        style="background-image: url('https://at10.mediawz.com/wp-content/uploads/2021/06/slider_1.jpg'); background-size: cover; background-position: center; position: relative; padding: 70px 0;">
        <div class="breadcrumb-overlay"
            style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.4);"></div>
        <div class="breadcrumb-content container" style="position: relative; z-index: 2;">
            <div class="inner text-center">
                <h1 style="color:#fff; font-size:38px; text-transform:uppercase; margin-bottom:10px; font-weight: 700;">Liên
                    hệ</h1>
                <div class="breadcrumb-small" style="color: #fff; font-size: 14px;">
                    <a href="{{ route('food.index') }}" style="color:var(--primary-color); text-decoration: none;">Trang
                        chủ</a> » <span style="color: #fff;">Liên hệ</span>
                </div>
            </div>
        </div>
    </section>

    <div class="contact-page-wrapper" style="background: #fff; padding: 60px 0;">
        <div class="container">
            <div class="contact-layout" style="display: flex; gap: 40px; flex-wrap: wrap;">

                <!-- Left: Main Content (70%) -->
                <div class="contact-main" style="flex: 2; min-width: 300px;">
                    <h2
                        style="font-size: 28px; font-weight: 700; color: #333; margin-bottom: 30px; position: relative; padding-bottom: 10px;">
                        Liên hệ
                        <span
                            style="position: absolute; bottom: 0; left: 0; width: 50px; height: 2px; background: var(--primary-color);"></span>
                    </h2>

                    <div class="contact-list" style="margin-bottom: 40px;">
                        <div class="contact-item"
                            style="display: flex; gap: 20px; align-items: flex-start; margin-bottom: 25px;">
                            <div class="contact-icon"
                                style="color: var(--primary-color); font-size: 20px; margin-top: 5px;">
                                <i class="fas fa-home"></i>
                            </div>
                            <div class="contact-text">
                                <p style="font-size: 16px; color: #666; margin: 0;">Số 123 Đường Phan Chu Trinh, Quận 10,
                                    TP.HCM</p>
                            </div>
                        </div>
                        <div class="contact-item"
                            style="display: flex; gap: 20px; align-items: flex-start; margin-bottom: 25px;">
                            <div class="contact-icon"
                                style="color: var(--primary-color); font-size: 20px; margin-top: 5px;">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="contact-text">
                                <p style="font-size: 16px; color: #666; margin: 0;">0123.456.789</p>
                            </div>
                        </div>
                        <div class="contact-item"
                            style="display: flex; gap: 20px; align-items: flex-start; margin-bottom: 25px;">
                            <div class="contact-icon"
                                style="color: var(--primary-color); font-size: 20px; margin-top: 5px;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <p style="font-size: 16px; color: #666; margin: 0;">contact@demo.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-form-section"
                        style="margin-top: 40px; margin-bottom: 40px; background: #fff; padding: 20px 0;">
                        <form action="#" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <input type="text" placeholder="Họ tên"
                                style="grid-column: 1 / 2; padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px; outline: none; font-size: 14px;">
                            <input type="email" placeholder="Email"
                                style="grid-column: 2 / 3; padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px; outline: none; font-size: 14px;">
                            <input type="text" placeholder="Tiêu đề"
                                style="grid-column: 1 / 3; padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px; outline: none; font-size: 14px;">
                            <textarea placeholder="Tin nhắn" rows="6"
                                style="grid-column: 1 / 3; padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px; outline: none; font-size: 14px; resize: vertical;"></textarea>
                            <button type="button"
                                style="grid-column: 1 / 2; padding: 12px 30px; background: var(--primary-color); color: #fff; border: none; border-radius: 30px; cursor: pointer; font-weight: 700; text-transform: uppercase; font-size: 14px; transition: all 0.3s; width: fit-content;"
                                onmouseover="this.style.background='#5a9b35'"
                                onmouseout="this.style.background='var(--primary-color)'">Gửi tin nhắn</button>
                        </form>
                    </div>

                    <!-- Google Map Embed Placeholder (matches AT10 location stylistically) -->
                    <div class="map-container"
                        style="border: 2px solid #f2f2f2; border-radius: 10px; overflow: hidden; height: 350px; margin-top: 20px;">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.4602288335024!2d106.6651817!3d10.7760194!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752edce5757753%3A0xc3cf33383a0029b3!2zMTIzIFBoYW4gQ2h1IFRyaW5oLCBQaMaw4budbmcgMTIsIFF14bqtbiAxMCwgSOG7kyBDaMO Minh, Việt Nam!5e0!3m2!1svi!2s!4v1712395000000!5m2!1svi!2s"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>

                <!-- Right: Sidebar (30%) -->
                <div class="contact-sidebar"
                    style="flex: 1; min-width: 280px; background: #fafafa; padding: 40px 25px; border-radius: 10px; border: 1px solid #eee;">

                    <div class="sidebar-widget" style="margin-bottom: 40px;">
                        <h3
                            style="font-size: 20px; font-weight: 700; color: #333; margin-bottom: 25px; font-family: 'Dancing Script', cursive; font-style: italic; color: #888;">
                            Danh mục sản phẩm</h3>
                        <ul style="list-style: none; padding: 0;">
                            @foreach($categories as $category)
                                <li style="border-bottom: 1px dashed #ddd; padding: 12px 0;">
                                    <a href="#"
                                        style="text-decoration: none; color: #666; font-size: 15px; transition: color 0.3s;"
                                        onmouseover="this.style.color='var(--primary-color)'"
                                        onmouseout="this.style.color='#666'">
                                        <span style="margin-right: 8px; color: var(--primary-color);">•</span> {{$category}}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="sidebar-widget" style="margin-bottom: 40px;">
                        <h3
                            style="font-size: 20px; font-weight: 700; color: #333; margin-bottom: 25px; font-family: 'Dancing Script', cursive; font-style: italic; color: #888;">
                            Sản phẩm</h3>
                        <div class="latest-list">
                            @foreach($latest_products as $lp)
                                <a href="{{ route('food.preview', $lp->id) }}"
                                    style="display: flex; gap: 15px; text-decoration: none; margin-bottom: 20px;">
                                    <img src="{{ $lp->image }}" alt="{{ $lp->name }}"
                                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                    <div>
                                        <h4
                                            style="font-size: 14px; color: #333; margin: 0; font-weight: 600; text-transform: uppercase;">
                                            {{$lp->name}}
                                        </h4>
                                        <span
                                            style="color: var(--primary-color); font-weight: 700; font-size: 14px;">{{ number_format($lp->price, 0, ',', '.') }}đ</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="sidebar-widget">
                        <h3
                            style="font-size: 20px; font-weight: 700; color: #333; margin-bottom: 25px; font-family: 'Dancing Script', cursive; font-style: italic; color: #888;">
                            Thư viện ảnh</h3>
                        <div class="gallery-mini" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                            <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=300&h=300&fit=crop"
                                style="width: 100%; border-radius: 5px;">
                            <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=300&h=300&fit=crop"
                                style="width: 100%; border-radius: 5px;">
                            <img src="https://images.unsplash.com/photo-1610348725531-843dff563e2c?w=300&h=300&fit=crop"
                                style="width: 100%; border-radius: 5px;">
                            <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=300&h=300&fit=crop"
                                style="width: 100%; border-radius: 5px;">
                            <img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=300&h=300&fit=crop"
                                style="width: 100%; border-radius: 5px;">
                            <img src="https://images.unsplash.com/photo-1595981234058-a9302fb97229?w=300&h=300&fit=crop"
                                style="width: 100%; border-radius: 5px;">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection