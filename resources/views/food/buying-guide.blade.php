@extends('layouts.food')

@section('title', 'Hướng dẫn mua hàng - AT10 FOOD')

@section('content')
<!-- Breadcrumb Header -->
<section id="breadcrumb-wrapper" class="breadcrumb-w-img" style="background-image: url('https://at10.mediawz.com/wp-content/uploads/2021/06/slider_1.jpg'); background-size: cover; background-position: center; position: relative; padding: 70px 0;">
    <div class="breadcrumb-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.4);"></div>
    <div class="breadcrumb-content container" style="position: relative; z-index: 2;">
        <div class="inner text-center">
            <h1 style="color:#fff; font-size:38px; text-transform:uppercase; margin-bottom:10px; font-weight: 700;">Hướng dẫn mua hàng</h1>
            <div class="breadcrumb-small" style="color: #fff; font-size: 14px;">
                <a href="{{ route('food.index') }}" style="color:var(--primary-color); text-decoration: none;">Trang chủ</a> » <span style="color: #fff;">Hướng dẫn mua hàng</span>
            </div>
        </div>
    </div>
</section>

<div class="buying-guide-wrapper" style="background: #fff; padding: 60px 0;">
    <div class="container">
        <div class="contact-layout" style="display: flex; gap: 40px; flex-wrap: wrap;">
            
            <!-- Left: Main Content (70%) -->
            <div class="guide-main" style="flex: 2; min-width: 300px;">
                <h2 style="font-size: 28px; font-weight: 700; color: #333; margin-bottom: 30px; position: relative; padding-bottom: 15px;">
                    Hướng dẫn mua hàng tại AT10 FOOD
                    <span style="position: absolute; bottom: 0; left: 0; width: 60px; height: 3px; background: var(--primary-color);"></span>
                </h2>

                <div class="guide-steps" style="line-height: 1.8; color: #555; font-size: 16px;">
                    <p style="margin-bottom: 25px;">Chào mừng bạn đến với hệ thống cửa hàng thực phẩm sạch <strong>AT10 FOOD</strong>. Để giúp bạn trải nghiệm mua sắm dễ dàng và nhanh chóng nhất, chúng tôi xin gửi đến bạn hướng dẫn chi tiết các bước đặt hàng như sau:</p>

                    <div class="step-item" style="margin-bottom: 35px;">
                        <h3 style="color: var(--primary-color); font-size: 20px; font-weight: 700; margin-bottom: 15px;">Bước 1: Tìm kiếm sản phẩm</h3>
                        <p>Quý khách truy cập vào website của chúng tôi và tìm kiếm sản phẩm cần mua thông qua danh mục sản phẩm hoặc sử dụng thanh tìm kiếm. Tại đây, bạn có thể xem đầy đủ thông tin về giá, nguồn gốc và giá trị dinh dưỡng của từng loại thực phẩm.</p>
                        <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=800&q=80" style="width: 100%; border-radius: 10px; margin-top: 15px; border: 1px solid #eee;">
                    </div>

                    <div class="step-item" style="margin-bottom: 35px;">
                        <h3 style="color: var(--primary-color); font-size: 20px; font-weight: 700; margin-bottom: 15px;">Bước 2: Thêm vào giỏ hàng</h3>
                        <p>Khi đã chọn được sản phẩm ưng ý, quý khách vui lòng chọn số lượng và nhấn nút <strong>"Thêm vào giỏ hàng"</strong>. Bạn có thể tiếp tục chọn thêm các sản phẩm khác hoặc tiến hành thanh toán ngay.</p>
                    </div>

                    <div class="step-item" style="margin-bottom: 35px;">
                        <h3 style="color: var(--primary-color); font-size: 20px; font-weight: 700; margin-bottom: 15px;">Bước 3: Kiểm tra giỏ hàng và nhập thông tin</h3>
                        <p>Tại trang giỏ hàng, quý khách kiểm tra lại danh sách các món đồ đã chọn. Sau đó, điền đầy đủ các thông tin giao hàng bao gồm: Họ tên, Số điện thoại, và Địa chỉ nhận hàng chính xác để chúng tôi gửi hàng nhanh nhất.</p>
                        <img src="https://images.unsplash.com/photo-1516594798947-e65505dbb29d?auto=format&fit=crop&w=800&q=80" style="width: 100%; border-radius: 10px; margin-top: 15px; border: 1px solid #eee;">
                    </div>

                    <div class="step-item" style="margin-bottom: 35px;">
                        <h3 style="color: var(--primary-color); font-size: 20px; font-weight: 700; margin-bottom: 15px;">Bước 4: Thanh toán và Xác nhận</h3>
                        <p>Chọn phương thức thanh toán phù hợp (Chuyển khoản hoặc Thanh toán khi nhận hàng - COD). Nhấn nút <strong>"Đặt hàng"</strong> để hoàn tất quy trình. Hệ thống sẽ gửi email/tin nhắn xác nhận đơn hàng ngay lập tức.</p>
                    </div>

                    <div class="guide-note" style="background: #f9fff4; border-left: 4px solid var(--primary-color); padding: 20px; border-radius: 5px; margin-top: 40px;">
                        <p style="margin: 0; color: #2c5218; font-style: italic;"><strong>Lưu ý:</strong> Đơn hàng sẽ được xử lý trong vòng 30 phút kể từ khi xác nhận. Mọi thắc mắc quý khách có thể liên hệ Hotline: <strong>0123.456.789</strong> để được hỗ trợ nhanh nhất.</p>
                    </div>
                </div>
            </div>

            <!-- Right: Sidebar (30%) - Same as Contact Page -->
            <div class="contact-sidebar" style="flex: 1; min-width: 280px; background: #fafafa; padding: 40px 25px; border-radius: 10px; border: 1px solid #eee;">
                
                <div class="sidebar-widget" style="margin-bottom: 40px;">
                    <h3 style="font-size: 20px; font-weight: 700; color: #333; margin-bottom: 25px; font-family: 'Dancing Script', cursive; font-style: italic; color: #888;">Danh mục sản phẩm</h3>
                    <ul style="list-style: none; padding: 0;">
                        @foreach($categories as $category)
                        <li style="border-bottom: 1px dashed #ddd; padding: 12px 0;">
                            <a href="#" style="text-decoration: none; color: #666; font-size: 15px; transition: color 0.3s;" onmouseover="this.style.color='var(--primary-color)'" onmouseout="this.style.color='#666'">
                                <span style="margin-right: 8px; color: var(--primary-color);">•</span> {{$category}}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="sidebar-widget" style="margin-bottom: 40px;">
                    <h3 style="font-size: 20px; font-weight: 700; color: #333; margin-bottom: 25px; font-family: 'Dancing Script', cursive; font-style: italic; color: #888;">Sản phẩm</h3>
                    <div class="latest-list">
                        @foreach($latest_products as $lp)
                        <a href="{{ route('food.preview', $lp->id) }}" style="display: flex; gap: 15px; text-decoration: none; margin-bottom: 20px;">
                            <img src="{{ $lp->image }}" alt="{{ $lp->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                            <div>
                                <h4 style="font-size: 14px; color: #333; margin: 0; font-weight: 600; text-transform: uppercase;">{{$lp->name}}</h4>
                                <span style="color: var(--primary-color); font-weight: 700; font-size: 14px;">{{ number_format($lp->price, 0, ',', '.') }}đ</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

                <div class="sidebar-widget">
                    <h3 style="font-size: 20px; font-weight: 700; color: #333; margin-bottom: 25px; font-family: 'Dancing Script', cursive; font-style: italic; color: #888;">Thư viện ảnh</h3>
                    <div class="gallery-mini" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                        <img src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=300&h=300&fit=crop" style="width: 100%; border-radius: 5px;">
                        <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=300&h=300&fit=crop" style="width: 100%; border-radius: 5px;">
                        <img src="https://images.unsplash.com/photo-1610348725531-843dff563e2c?w=300&h=300&fit=crop" style="width: 100%; border-radius: 5px;">
                        <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=300&h=300&fit=crop" style="width: 100%; border-radius: 5px;">
                        <img src="https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=300&h=300&fit=crop" style="width: 100%; border-radius: 5px;">
                        <img src="https://images.unsplash.com/photo-1595981234058-a9302fb97229?w=300&h=300&fit=crop" style="width: 100%; border-radius: 5px;">
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
