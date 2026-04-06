<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;

Route::get('/', function() { return redirect('/foods'); });
Route::get('/foods', [FoodController::class, 'index'])->name('food.index');
Route::get('/san-pham', [FoodController::class, 'products'])->name('food.products');
Route::get('/foods/create', [FoodController::class, 'create'])->name('food.create');
Route::post('/foods', [FoodController::class, 'store'])->name('food.store');
Route::get('/foods/{id}', [FoodController::class, 'show'])->name('food.show');
Route::get('/foods/{id}/preview', [FoodController::class, 'preview'])->name('food.preview');
Route::get('/gioi-thieu', [FoodController::class, 'about'])->name('food.about');
Route::get('/lien-he', [FoodController::class, 'contact'])->name('food.contact');
Route::get('/huong-dan-mua-hang', [FoodController::class, 'buyingGuide'])->name('food.buying_guide');

Route::get('/calculator', function () {
    return view('calculator');
});

Route::post('/calculator', function (Request $request) {
    $request->validate([
        'a' => 'required|numeric',
        'b' => 'required|numeric',
        'operation' => 'required'
    ], [
        'a.required' => 'Vui lòng nhập hệ số a.',
        'a.numeric'  => 'Hệ số a bắt buộc phải là số.',
        'b.required' => 'Vui lòng nhập hệ số b.',
        'b.numeric'  => 'Hệ số b bắt buộc phải là số.',
        'operation.required' => 'Vui lòng chọn chức năng.'
    ]);

    $a = $request->input('a');
    $b = $request->input('b');
    $operation = $request->input('operation');
    $result = '';

    $formatNumber = function($num) {
        return number_format($num, 2, ',', '.');
    };

    if ($operation == 'ptb1') {
        if ($a == 0) {
            $result = ($b == 0) ? "Phương trình vô số nghiệm" : "Phương trình vô nghiệm";
        } else {
            $result = "Nghiệm x = " . $formatNumber(-$b / $a);
        }
    } elseif ($operation == 'calc') {
        $add = $formatNumber($a + $b);
        $sub = $formatNumber($a - $b);
        $mul = $formatNumber($a * $b);
        $div = ($b == 0) ? "Lỗi: Không thể chia cho 0" : $formatNumber($a / $b);

        $result = [
            "Tổng (+) = $add",
            "Hiệu (-) = $sub",
            "Tích (*) = $mul",
            "Thương (/) = $div"
        ];
    }

    return view('calculator', compact('result', 'a', 'b', 'operation'));
});