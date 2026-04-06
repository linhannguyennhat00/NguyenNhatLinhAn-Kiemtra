@extends('layouts.food')

@section('title', 'Xem trước: ' . $food->name . ' - AT10 FOOD')

@section('content')
<div class="product-preview-page" style="padding: 100px 0; background: #fff;">
    <div class="container">
        <div class="preview-layout" style="display: flex; align-items: center; gap: 50px;">
            <!-- Left Side: Large Image with Nutrition Callouts (Fig 1) -->
            <div class="preview-visual" style="flex: 1.2; position: relative; text-align: center;">
                <div class="visual-container" style="position: relative; display: inline-block;">
                    <img src="{{ $food->image }}" alt="{{ $food->name }}" style="max-width: 100%; height: auto; border-radius: 10px;">
                    
                    <!-- Nutrition Callouts -->
                    @if($food->sodium)
                    <div class="nutrition-badge n-sodium" style="position: absolute; top: 10%; right: -20px; background: rgba(255,255,255,0.9); padding: 8px 15px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 8px; font-weight: 600; font-size: 14px;">
                        <span style="width: 10px; height: 10px; background: var(--primary-color); border-radius: 50%;"></span>
                        {{ $food->sodium }} Sodium
                    </div>
                    @endif

                    @if($food->fiber)
                    <div class="nutrition-badge n-fiber" style="position: absolute; top: 50%; right: -40px; background: rgba(255,255,255,0.9); padding: 8px 15px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 8px; font-weight: 600; font-size: 14px;">
                        <span style="width: 10px; height: 10px; background: var(--primary-color); border-radius: 50%;"></span>
                        {{ $food->fiber }} Fiber
                    </div>
                    @endif

                    @if($food->vitamin_c)
                    <div class="nutrition-badge n-vitamin" style="position: absolute; bottom: 10%; right: -20px; background: rgba(255,255,255,0.9); padding: 8px 15px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 8px; font-weight: 600; font-size: 14px;">
                        <span style="width: 10px; height: 10px; background: var(--primary-color); border-radius: 50%;"></span>
                        {{ $food->vitamin_c }} Vitamin C
                    </div>
                    @endif
                </div>
            </div>

            <!-- Right Side: Content (Fig 1) -->
            <div class="preview-info" style="flex: 1;">
                <h1 style="font-size: 48px; font-weight: 800; color: #333; margin-bottom: 20px; text-transform: uppercase;">{{ $food->name }}</h1>
                <div class="preview-prices" style="margin-bottom: 25px; display: flex; align-items: baseline; gap: 15px;">
                    <span style="font-size: 28px; font-weight: 800; color: var(--primary-color);">{{ number_format($food->price, 0, ',', '.') }}đ</span>
                    @if($food->old_price)
                        <span style="font-size: 18px; color: #999; text-decoration: line-through;">{{ number_format($food->old_price, 0, ',', '.') }}đ</span>
                    @endif
                </div>
                <p style="font-size: 16px; line-height: 1.8; color: #666; margin-bottom: 40px;">
                    {{ $food->description }}
                </p>
                
                <a href="{{ route('food.show', $food->id) }}" class="btn-detail-preview" style="display: inline-block; padding: 15px 45px; background: var(--primary-color); color: #fff; text-decoration: none; border-radius: 30px; font-weight: 700; font-size: 16px; text-transform: uppercase; transition: all 0.3s ease; box-shadow: 0 10px 20px rgba(109, 178, 66, 0.2);" onmouseover="this.style.background='#5a9b35'; this.style.transform='translateY(-3px)'" onmouseout="this.style.background='var(--primary-color)'; this.style.transform='translateY(0)'">Chi Tiết</a>
            </div>
        </div>
    </div>
</div>

<style>
@media (max-width: 991px) {
    .preview-layout { flex-direction: column; text-align: center; }
    .nutrition-badge { position: static !important; display: inline-flex !important; margin: 10px 5px; }
    .preview-prices { justify-content: center; }
    .preview-info h1 { font-size: 36px; }
}
</style>
@endsection
