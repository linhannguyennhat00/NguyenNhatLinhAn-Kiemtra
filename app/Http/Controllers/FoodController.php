<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;
use App\Http\Requests\StoreFoodRequest;

class FoodController extends Controller
{
    // Bước 6: Hiển thị trang chủ
    public function index()
    {
        // Lấy tất cả và nhóm theo category
        $foodsByCategory = Food::all()->groupBy('category');
        return view('food.index', compact('foodsByCategory'));
    }

    // Bước 7: Trang chi tiết
    public function show($id)
    {
        $food = Food::findOrFail($id);
        $related_products = Food::where('id', '!=', $id)->inRandomOrder()->take(4)->get();
        return view('food.show', compact('food', 'related_products'));
    }

    // Bước 5: Hiển thị Form thêm
    public function create()
    {
        return view('food.create');
    }

    // Bước 4 & 5: Validate và Lưu
    public function store(StoreFoodRequest $request)
    {
        Food::create($request->validated());
        return redirect()->route('food.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    public function about()
    {
        return view('food.about');
    }

    public function products()
    {
        $products = Food::all();
        return view('food.products', compact('products'));
    }

    public function preview($id)
    {
        $food = Food::findOrFail($id);
        return view('food.preview', compact('food'));
    }

    public function contact()
    {
        $categories = Food::distinct()->pluck('category');
        $latest_products = Food::latest()->take(5)->get();
        return view('food.contact', compact('categories', 'latest_products'));
    }

    public function buyingGuide()
    {
        $categories = Food::distinct()->pluck('category');
        $latest_products = Food::latest()->take(5)->get();
        return view('food.buying-guide', compact('categories', 'latest_products'));
    }
}