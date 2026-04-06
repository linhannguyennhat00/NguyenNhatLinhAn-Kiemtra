@extends('layouts.food')

@section('title', $food->name . ' - AT10 FOOD')

@section('content')
<section id="breadcrumb-wrapper" class="breadcrumb-w-img">
    <div class="breadcrumb-overlay"></div>
    <div class="breadcrumb-content container">
        <div class="inner text-center">
            <div class="breadcrumb-big"><h2 style="color:#fff; font-size:40px; text-transform:uppercase; margin-bottom:10px;">{{ strtoupper($food->name) }}</h2></div>
            <div class="breadcrumb-small">
                <p id="breadcrumbs" style="color:#fff;">
                    <span>
                        <a href="{{ route('food.index') }}" style="color:var(--primary-color);">Trang chủ</a> » 
                        <a href="{{ route('food.index') }}" style="color:var(--primary-color);">Sản phẩm</a> » 
                        <a href="{{ route('food.index') }}" style="color:var(--primary-color);">{{ $food->category }}</a> » 
                        <span class="breadcrumb_last" aria-current="page">{{ strtoupper($food->name) }}</span>
                    </span>
                </p>
            </div>
        </div>
    </div>
</section>

<div id="PageContainer" class="container page-content" style="padding: 60px 15px;">
    <div id="product-{{ $food->id }}" class="single-product">
        <div class="product-grid" style="display: flex; flex-wrap: wrap; gap: 40px; margin-bottom: 50px;">
            <!-- Left: Gallery -->
            <div class="grid__item" style="flex: 1 1 40%;">
                <div class="single-product-main-image" style="border: 1px solid #eee; margin-bottom: 15px;">
                    <img src="{{ $food->image }}" alt="{{ $food->name }}" style="width:100%; display:block;" id="main-product-img">
                </div>
                
                <!-- Simulated Thumbnail Gallery Base on user preference -->
                <div class="product-thumbnails" style="display: flex; gap: 10px;">
                    <div style="flex:1; border: 1px solid var(--primary-color); cursor:pointer;">
                        <img src="{{ $food->image }}" alt="" style="width:100%; display:block; opacity:0.8; transition:0.3s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.8">
                    </div>
                    <div style="flex:1; border: 1px solid #eee; cursor:pointer;" onclick="document.getElementById('main-product-img').src=this.querySelector('img').src">
                        <img src="{{ $food->image }}" alt="" style="width:100%; display:block; opacity:0.6; transition:0.3s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.6">
                    </div>
                    <div style="flex:1; border: 1px solid #eee; cursor:pointer;" onclick="document.getElementById('main-product-img').src=this.querySelector('img').src">
                        <img src="{{ $food->image }}" alt="" style="width:100%; display:block; opacity:0.6; transition:0.3s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.6">
                    </div>
                    <div style="flex:1; border: 1px solid #eee; cursor:pointer;" onclick="document.getElementById('main-product-img').src=this.querySelector('img').src">
                        <img src="{{ $food->image }}" alt="" style="width:100%; display:block; opacity:0.6; transition:0.3s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.6">
                    </div>
                </div>
            </div>

            <!-- Right: Info -->
            <div class="grid__item" style="flex: 1 1 55%;">
                <div class="product-content">
                    <h1 class="product_title" style="font-size: 28px; font-weight: 700; margin-bottom: 10px; color: #333;">{{ strtoupper($food->name) }}</h1>
                    
                    <div class="pro-price" style="margin-bottom: 20px; font-size: 24px; font-weight: 700;">
                        <span class="current-price" style="color: var(--primary-color);">{{ number_format($food->price, 0, ',', '.') }}₫</span>
                        <span class="original-price" style="color: #999; font-size: 16px; margin-left: 10px; font-weight: 400;"><del>{{ number_format($food->price * 1.25, 0, ',', '.') }}₫</del></span>
                    </div>
                    
                    <div class="short-description" style="color: #555; line-height: 1.6; margin-bottom: 25px;">
                        <p>{{ Str::limit($food->description, 250) }}</p>
                    </div>

                    <div class="product-size-hotline" style="margin-bottom:25px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                        <div class="product-hotline" style="font-weight: 600; color: #333;">
                            <i class="fas fa-phone" style="color: var(--primary-color); margin-right: 5px;"></i> Hotline hỗ trợ 24/7: <a href="tel:0123.456.789" style="color: var(--primary-color);">0123.456.789</a>
                        </div>
                    </div>

                    <div class="product_meta" style="color: #666;">
                        <span class="sku_wrapper" style="display: block; margin-bottom: 5px;"><strong>Mã:</strong> <span class="sku">SP-{{ str_pad($food->id, 4, '0', STR_PAD_LEFT) }}</span></span>
                        <span class="posted_in" style="display: block;"><strong>Danh mục:</strong> <a href="#" style="color: var(--primary-color);">{{ $food->category }}</a>, <a href="#" style="color: var(--primary-color);">Hữu cơ</a></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Tabs -->
        <div class="product-description-wrapper" style="margin-bottom: 60px;">
            <div class="woocommerce-tabs" style="border: 1px solid #eee;">
                <div class="tab clearfix" style="border-bottom: 1px solid #eee; background-color: #fcfcfc;">
                    <button class="pro-tablinks active" onclick="openProTabs(event, 'protab-description')" id="defaultOpenProTabs" style="background: none; border: none; padding: 15px 30px; font-size: 16px; font-weight: 600; text-transform: uppercase; cursor: pointer; border-bottom: 3px solid transparent; color: #555; position: relative; top: 1px; float: left;">Mô tả</button>
                    <button class="pro-tablinks" onclick="openProTabs(event, 'protab-xuat_xu_tab')" style="background: none; border: none; padding: 15px 30px; font-size: 16px; font-weight: 600; text-transform: uppercase; cursor: pointer; border-bottom: 3px solid transparent; color: #555; position: relative; top: 1px; float: left;">Xuất xứ</button>
                    <button class="pro-tablinks" onclick="openProTabs(event, 'protab-tieu_chuan_tab')" style="background: none; border: none; padding: 15px 30px; font-size: 16px; font-weight: 600; text-transform: uppercase; cursor: pointer; border-bottom: 3px solid transparent; color: #555; position: relative; top: 1px; float: left;">Tiêu chuẩn</button>
                    <button class="pro-tablinks" onclick="openProTabs(event, 'protab-reviews')" style="background: none; border: none; padding: 15px 30px; font-size: 16px; font-weight: 600; text-transform: uppercase; cursor: pointer; border-bottom: 3px solid transparent; color: #555; position: relative; top: 1px; float: left;">Đánh giá (0)</button>
                    <div style="clear: both;"></div>
                </div>
                
                <div class="tabs-content" style="padding: 30px;">
                    <div id="protab-description" class="pro-tabcontent">
                        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 15px;">Mô tả</h2>
                        <div style="line-height: 1.8; color: #555;">
                            {{ $food->description }}
                            <br><br>
                            <p><strong>NHỮNG CÔNG DỤNG CỰC KỲ QUÝ CỦA SẢN PHẨM</strong></p>
                            <p>Sản phẩm không những là một loại thực phẩm bổ dưỡng mà còn là món quà quý được sử dụng nhiều trong cuộc sống hàng ngày. Chúng tôi tuyển chọn kỹ lưỡng những sản phẩm chất lượng nhất để gửi tới khách hàng.</p>
                        </div>
                    </div>
                    
                    <div id="protab-xuat_xu_tab" class="pro-tabcontent" style="display: none;">
                        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 15px;">Xuất xứ</h2>
                        <div style="line-height: 1.8; color: #555;">
                            <p>Sản phẩm được nuôi trồng và thu hoạch trực tiếp tại các nông trại đạt chuẩn VietGAP tại khu vực Đà Lạt (Lâm Đồng), đảm bảo chất lượng, không dùng phân bón hóa học và thuốc trừ sâu độc hại.</p>
                        </div>
                    </div>
                    
                    <div id="protab-tieu_chuan_tab" class="pro-tabcontent" style="display: none;">
                        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 15px;">Tiêu chuẩn</h2>
                        <div style="line-height: 1.8; color: #555;">
                            <p>Đạt Tiêu chuẩn ISO 22000 về vệ sinh an toàn thực phẩm. Sản phẩm được đóng gói khép kín với quy trình chuẩn xuất khẩu Châu Âu.</p>
                        </div>
                    </div>
                    
                    <div id="protab-reviews" class="pro-tabcontent" style="display: none;">
                        <h2 style="font-size: 20px; font-weight: 600; margin-bottom: 15px;">Đánh giá</h2>
                        <p style="color: #999;">Chưa có đánh giá nào.</p>
                        <p>Hãy là người đầu tiên nhận xét sản phẩm này!</p>
                        <!-- Giả lập form đánh giá ngắn -->
                        <div style="margin-top: 20px;">
                            <textarea style="width: 100%; border: 1px solid #ddd; padding: 10px; margin-bottom: 10px; border-radius: 4px;" rows="4" placeholder="Nhận xét của bạn..."></textarea>
                            <button style="background: var(--primary-color); color: #fff; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; text-transform: uppercase; font-weight: 600;">Gửi đi</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function openProTabs(evt, tabName) {
                var i, tabcontent, tablinks;
                tabcontent = document.getElementsByClassName("pro-tabcontent");
                for (i = 0; i < tabcontent.length; i++) {
                    tabcontent[i].style.display = "none";
                }
                tablinks = document.getElementsByClassName("pro-tablinks");
                for (i = 0; i < tablinks.length; i++) {
                    tablinks[i].className = tablinks[i].className.replace(" active", "");
                    tablinks[i].style.borderBottomColor = "transparent";
                    tablinks[i].style.color = "#555";
                }
                document.getElementById(tabName).style.display = "block";
                evt.currentTarget.className += " active";
                evt.currentTarget.style.borderBottomColor = "var(--primary-color)";
                evt.currentTarget.style.color = "var(--primary-color)";
            }
            // Khởi tạo tab mặc định
            document.addEventListener('DOMContentLoaded', function() {
                var btn = document.getElementById("defaultOpenProTabs");
                btn.style.borderBottomColor = "var(--primary-color)";
                btn.style.color = "var(--primary-color)";
            });
        </script>

        <!-- Related Products -->
        <section id="related-products" class="related products" style="margin-top: 40px;">
            <div class="home-section-head" style="margin-bottom: 30px; border-bottom: 2px solid var(--primary-color); display: inline-block;">
                <h2 style="font-size: 24px; text-transform: uppercase;">Sản phẩm tương tự</h2>
            </div>
            
            <div class="home-section-body">
                <div class="product-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px; margin-top: 20px;">
                    @foreach($related_products as $rp)
                    <div class="product-item" style="display: flex; margin-bottom: 30px;">
                        <div style="flex: 1; border: 1px solid #eaeaea; padding: 15px; transition: box-shadow 0.3s; position: relative; display: flex; flex-direction: column; background: #fff;" onmouseover="this.style.boxShadow='0 5px 15px rgba(0,0,0,0.1)'" onmouseout="this.style.boxShadow='none'">
                            <a href="{{ route('food.show', $rp->id) }}" style="display: flex; align-items: center; justify-content: center; height: 180px; overflow: hidden; position: relative; margin-bottom: 15px;">
                                <img src="{{ $rp->image }}" alt="{{ $rp->name }}" style="max-width: 100%; max-height: 100%; object-fit: contain; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                
                                <div class="action-overlay" style="position: absolute; bottom: 0; left: 0; right: 0; text-align: center; background: rgba(255,255,255,0.9); padding: 10px; transform: translateY(100%); transition: transform 0.3s; opacity: 0;">
                                    <button class="btn btn-cart" style="background: var(--primary-color); color: #fff; border: none; padding: 8px 15px; cursor: pointer; text-transform: uppercase; font-size: 11px; font-weight: 700; border-radius: 20px;">CHI TIẾT</button>
                                </div>
                            </a>
                            <div class="pro-info" style="text-align: center; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between;">
                                <h3 style="font-size: 15px; margin-bottom: 10px; font-weight: 700; text-transform: uppercase; min-height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <a href="{{ route('food.show', $rp->id) }}" style="color: #333; text-decoration: none; transition: 0.3s;" onmouseover="this.style.color='var(--primary-color)'" onmouseout="this.style.color='#333'">{{ $rp->name }}</a>
                                </h3>
                                <div class="pro-price">
                                    <span style="font-weight: 800; color: var(--primary-color); font-size: 17px;">{{ number_format($rp->price, 0, ',', '.') }}₫</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <style>
                .product-item > div:hover .action-overlay {
                    transform: translateY(0) !important;
                    opacity: 1 !important;
                }
            </style>
        </section>
    </div>
</div>
@endsection
