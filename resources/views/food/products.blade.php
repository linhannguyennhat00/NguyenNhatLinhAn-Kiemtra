@extends('layouts.food')

@section('title', 'Sản phẩm - AT10 FOOD')

@section('content')
<!-- Breadcrumb Header -->
<section id="breadcrumb-wrapper" class="breadcrumb-w-img" style="background-image: url('https://at10.mediawz.com/wp-content/uploads/2021/06/slider_1.jpg'); background-size: cover; background-position: center; position: relative; padding: 70px 0;">
    <div class="breadcrumb-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.4);"></div>
    <div class="breadcrumb-content container" style="position: relative; z-index: 2;">
        <div class="inner text-center">
            <h1 style="color:#fff; font-size:38px; text-transform:uppercase; margin-bottom:10px; font-weight: 700;">Tất cả sản phẩm</h1>
            <div class="breadcrumb-small" style="color: #fff; font-size: 14px;">
                <a href="{{ route('food.index') }}" style="color:var(--primary-color); text-decoration: none;">Trang chủ</a> » <span style="color: #fff;">Sản phẩm</span>
            </div>
        </div>
    </div>
</section>

<div class="archive-wrapper" style="max-width: 1400px; margin: 0 auto; padding: 60px 20px;">
    <!-- Grid using global CSS grid (repeat 4, 1fr) -->
    <div class="product-grid">
        @foreach($products as $product)
            <div class="clean-archive-card" style="background: #fff; border: 1px solid #f2f2f2; padding: 25px; transition: var(--transition); text-align: center; display: flex; flex-direction: column; justify-content: space-between;" onmouseover="this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)'; this.style.borderColor='var(--primary-color)'" onmouseout="this.style.boxShadow='none'; this.style.borderColor='#f2f2f2'">
                <a href="{{ route('food.preview', $product->id) }}" style="text-decoration: none; color: inherit;">
                    <div class="archive-img-slot" style="margin-bottom: 25px; height: 180px; display: flex; align-items: center; justify-content: center;">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" style="max-width: 100%; max-height: 100%; transition: transform 0.5s ease;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                    </div>
                    
                    <div class="archive-text-slot">
                        <h3 style="font-size: 17px; font-weight: 700; color: #333; margin-bottom: 12px; text-transform: uppercase;">{{ $product->name }}</h3>
                        <div class="archive-prices" style="display: flex; gap: 10px; justify-content: center; align-items: baseline;">
                            <span style="font-size: 17px; font-weight: 700; color: var(--primary-color);">{{ number_format($product->price, 0, ',', '.') }}đ</span>
                            @if($product->old_price)
                                <span style="font-size: 13px; color: #999; text-decoration: line-through;">{{ number_format($product->old_price, 0, ',', '.') }}đ</span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>

<style>
/* Ensure the grid respects the 4 column rule even if parent is flex-based elsewhere */
.archive-wrapper .product-grid {
    display: grid !important;
    grid-template-columns: repeat(4, 1fr) !important;
    gap: 30px !important;
}
@media (max-width: 1199px) {
    .archive-wrapper .product-grid { grid-template-columns: repeat(3, 1fr) !important; }
}
@media (max-width: 850px) {
    .archive-wrapper .product-grid { grid-template-columns: repeat(2, 1fr) !important; }
}
@media (max-width: 500px) {
    .archive-wrapper .product-grid { grid-template-columns: repeat(1, 1fr) !important; }
}
</style>

<style>
/* Responsive tweaks for the 4-column archive grid */
@media (max-width: 991px) {
    .archive-product-card {
        flex: 0 0 calc(50% - 30px) !important;
    }
}
@media (max-width: 575px) {
    .archive-product-card {
        flex: 0 0 calc(100% - 30px) !important;
    }
}
</style>
@endsection
