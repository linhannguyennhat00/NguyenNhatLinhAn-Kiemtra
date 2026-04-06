@extends('layouts.food')

@section('title', 'Giới thiệu - AT10 FOOD')

@section('content')
<section id="breadcrumb-wrapper" class="breadcrumb-w-img">
    <div class="breadcrumb-overlay"></div>
    <div class="breadcrumb-content container">
        <div class="inner text-center">
            <div class="breadcrumb-big"><h2 style="color:#fff; font-size:40px; text-transform:uppercase; margin-bottom:10px;">Giới thiệu</h2></div>
            <div class="breadcrumb-small">
                <p id="breadcrumbs" style="color:#fff;"><span><span><a href="{{ route('food.index') }}" style="color:var(--primary-color);">Trang chủ</a> » <span class="breadcrumb_last" aria-current="page">Giới thiệu</span></span></span></p>
            </div>
        </div>
    </div>
</section>

<div id="PageContainer" class="container page-content" style="padding: 60px 15px;">
    <div class="page-grid" style="display: flex; flex-wrap: wrap; gap: 30px;">
        <div class="grid__item main-article" style="flex: 1 1 65%;">
            <article class="post-126 page type-page status-publish hentry">
                <header class="entry-header" style="margin-bottom: 30px;">
                    <h1 class="entry-title" style="font-size: 32px; font-weight: 700; color: var(--primary-color);">Giới thiệu</h1>
                </header>
                <div class="entry-content">
                    <h2 style="font-size: 24px; margin-bottom: 20px;">Lorem Ipsum là gì?</h2>
                    <p style="margin-bottom: 20px; line-height: 1.8;"><strong>Lorem Ipsum</strong> chỉ đơn giản là một đoạn văn bản giả, được dùng vào việc trình bày và dàn trang phục vụ cho in ấn. Lorem Ipsum đã được sử dụng như một văn bản chuẩn cho ngành công nghiệp in ấn từ những năm 1500, khi một họa sĩ vô danh ghép nhiều đoạn văn bản với nhau để tạo thành một bản mẫu văn bản. Đoạn văn bản này không những đã tồn tại năm thế kỉ, mà khi được áp dụng vào tin học văn phòng, nội dung của nó vẫn không hề bị thay đổi. Nó đã được phổ biến trong những năm 1960 nhờ việc bán những bản giấy Letraset in những đoạn Lorem Ipsum, và gần đây hơn, được sử dụng trong các ứng dụng dàn trang, như Aldus PageMaker.</p>
                    
                    <figure style="margin-bottom: 30px;">
                        <img src="https://at10.mediawz.com/wp-content/uploads/2019/06/ms_banner_img2.jpg" alt="Tốt cho sức khỏe, tốt cho cuộc sống" style="width: 100%; border-radius: 8px; margin-bottom: 10px;" />
                        <figcaption style="text-align: center; color: #888; font-style: italic;">Tốt cho sức khỏe, tốt cho cuộc sống 2</figcaption>
                    </figure>
                    
                    <h2 style="font-size: 24px; margin-bottom: 20px;">Nó đến từ đâu?</h2>
                    <p style="line-height: 1.8;">Trái với quan điểm chung của số đông, Lorem Ipsum không phải chỉ là một đoạn văn bản ngẫu nhiên. Người ta tìm thấy nguồn gốc của nó từ những tác phẩm văn học la-tinh cổ điển xuất hiện từ năm 45 trước Công Nguyên, nghĩa là nó đã có khoảng hơn 2000 tuổi. Một giáo sư của trường Hampden-Sydney College (bang Virginia – Mỹ) quan tâm tới một trong những từ la-tinh khó hiểu nhất, “consectetur”, trích từ một đoạn của Lorem Ipsum, và đã nghiên cứu tất cả các ứng dụng của từ này trong văn học cổ điển, để từ đó tìm ra nguồn gốc không thể chối cãi của Lorem Ipsum. Thật ra, nó được tìm thấy trong các đoạn 1.10.32 và 1.10.33 của “De Finibus Bonorum et Malorum” (Đỉnh tối thượng của Cái Tốt và Cái Xấu) viết bởi Cicero vào năm 45 trước Công Nguyên. Cuốn sách này là một luận thuyết đạo lí rất phổ biến trong thời kì Phục Hưng. Dòng đầu tiên của Lorem Ipsum, “Lorem ipsum dolor sit amet…” được trích từ một câu trong đoạn thứ 1.10.32.</p>
                </div>
            </article>
        </div>
        
        <div class="grid__item blog-sidebar" style="flex: 1 1 30%;">
            <section class="widget widget_product_categories" style="margin-bottom: 40px;">
                <div class="blog-sb-title clearfix" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px; padding-bottom: 10px;">
                    <h3 class="widget-title" style="font-size: 18px; text-transform: uppercase;">Danh mục sản phẩm</h3>
                </div>
                <ul class="product-categories" style="list-style: none; padding: 0;">
                    <li style="padding: 10px 0; border-bottom: 1px dotted #eee;"><a href="#" style="color: #555; text-decoration: none;">Chưa phân loại</a></li>
                    <li style="padding: 10px 0; border-bottom: 1px dotted #eee;"><a href="#" style="color: #555; text-decoration: none;">Hoa quả</a></li>
                    <li style="padding: 10px 0; border-bottom: 1px dotted #eee;"><a href="#" style="color: #555; text-decoration: none;">Rau hữu cơ</a></li>
                    <li style="padding: 10px 0;"><a href="#" style="color: #555; text-decoration: none;">Thực phẩm khô</a></li>
                </ul>
            </section>
            
            <section class="widget widget_products" style="margin-bottom: 40px;">
                <div class="blog-sb-title clearfix" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px; padding-bottom: 10px;">
                    <h3 class="widget-title" style="font-size: 18px; text-transform: uppercase;">Sản phẩm</h3>
                </div>
                <ul class="product_list_widget" style="list-style: none; padding: 0;">
                    <li style="display: flex; align-items: center; margin-bottom: 15px; border-bottom: 1px dotted #eee; padding-bottom: 15px;">
                        <a href="#" style="margin-right: 15px;">
                            <img src="https://at10.mediawz.com/wp-content/uploads/2019/06/17_f6c9824688c548a0a2a1c953912bb97a_large-300x300.jpg" alt="" style="width: 70px; height: 70px; border: 1px solid #ddd; padding: 2px;">
                        </a>
                        <div>
                            <a href="#" style="font-weight: 600; color: #333; text-decoration: none; display: block; margin-bottom: 5px;">NHO XANH</a>
                            <del style="color: #aaa; font-size: 13px;">150,000₫</del> <ins style="color: var(--primary-color); font-weight: bold; text-decoration: none;">120,000₫</ins>
                        </div>
                    </li>
                    <li style="display: flex; align-items: center; margin-bottom: 15px; border-bottom: 1px dotted #eee; padding-bottom: 15px;">
                        <a href="#" style="margin-right: 15px;">
                            <img src="https://at10.mediawz.com/wp-content/uploads/2019/06/mungtoi_large-300x300.jpg" alt="" style="width: 70px; height: 70px; border: 1px solid #ddd; padding: 2px;">
                        </a>
                        <div>
                            <a href="#" style="font-weight: 600; color: #333; text-decoration: none; display: block; margin-bottom: 5px;">MÙNG TƠI</a>
                            <del style="color: #aaa; font-size: 13px;">15,000₫</del> <ins style="color: var(--primary-color); font-weight: bold; text-decoration: none;">12,000₫</ins>
                        </div>
                    </li>
                    <li style="display: flex; align-items: center; margin-bottom: 15px; border-bottom: 1px dotted #eee; padding-bottom: 15px;">
                        <a href="#" style="margin-right: 15px;">
                            <img src="https://at10.mediawz.com/wp-content/uploads/2019/06/pineapple-fruit-image_large-300x300.jpg" alt="" style="width: 70px; height: 70px; border: 1px solid #ddd; padding: 2px;">
                        </a>
                        <div>
                            <a href="#" style="font-weight: 600; color: #333; text-decoration: none; display: block; margin-bottom: 5px;">DỨA</a>
                            <del style="color: #aaa; font-size: 13px;">15,000₫</del> <ins style="color: var(--primary-color); font-weight: bold; text-decoration: none;">12,000₫</ins>
                        </div>
                    </li>
                    <li style="display: flex; align-items: center; margin-bottom: 15px; padding-bottom: 15px;">
                        <a href="#" style="margin-right: 15px;">
                            <img src="https://at10.mediawz.com/wp-content/uploads/2019/06/hat_giong_cu_den_large-300x300.jpg" alt="" style="width: 70px; height: 70px; border: 1px solid #ddd; padding: 2px;">
                        </a>
                        <div>
                            <a href="#" style="font-weight: 600; color: #333; text-decoration: none; display: block; margin-bottom: 5px;">CỦ DỀN</a>
                            <del style="color: #aaa; font-size: 13px;">15,000₫</del> <ins style="color: var(--primary-color); font-weight: bold; text-decoration: none;">12,000₫</ins>
                        </div>
                    </li>
                </ul>
            </section>
            
            <section class="widget" style="margin-bottom: 40px;">
                <div class="blog-sb-title clearfix" style="border-bottom: 2px solid var(--primary-color); margin-bottom: 20px; padding-bottom: 10px;">
                    <h3 class="widget-title" style="font-size: 18px; text-transform: uppercase;">Thư viện ảnh</h3>
                </div>
                <div class="gallery-wrapper" style="display: flex; flex-wrap: wrap; gap: 10px;">
                    <div style="flex: 0 0 calc(33.333% - 10px);">
                        <a href="#"><img src="https://at10.mediawz.com/wp-content/uploads/2019/06/ms_banner_img3.jpg" alt="Gallery" style="width: 100%; border: 1px solid #ddd; border-radius: 4px;"></a>
                    </div>
                    <div style="flex: 0 0 calc(33.333% - 10px);">
                        <a href="#"><img src="https://at10.mediawz.com/wp-content/uploads/2019/06/ms_banner_img2.jpg" alt="Gallery" style="width: 100%; border: 1px solid #ddd; border-radius: 4px;"></a>
                    </div>
                    <div style="flex: 0 0 calc(33.333% - 10px);">
                        <a href="#"><img src="https://at10.mediawz.com/wp-content/uploads/2019/06/ms_banner_img1.jpg" alt="Gallery" style="width: 100%; border: 1px solid #ddd; border-radius: 4px;"></a>
                    </div>
                    <div style="flex: 0 0 calc(33.333% - 10px);">
                        <a href="#"><img src="https://at10.mediawz.com/wp-content/uploads/2019/06/ms_banner_img3.jpg" alt="Gallery" style="width: 100%; border: 1px solid #ddd; border-radius: 4px;"></a>
                    </div>
                    <div style="flex: 0 0 calc(33.333% - 10px);">
                        <a href="#"><img src="https://at10.mediawz.com/wp-content/uploads/2019/06/ms_banner_img2.jpg" alt="Gallery" style="width: 100%; border: 1px solid #ddd; border-radius: 4px;"></a>
                    </div>
                    <div style="flex: 0 0 calc(33.333% - 10px);">
                        <a href="#"><img src="https://at10.mediawz.com/wp-content/uploads/2019/06/ms_banner_img1.jpg" alt="Gallery" style="width: 100%; border: 1px solid #ddd; border-radius: 4px;"></a>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
