<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;
use App\Models\Setting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $sliders = Slider::where('is_active', true)->orderBy('order')->get();
        $featuredCategories = Category::where('is_featured', true)->where('is_active', true)->get();
        $flashSaleProducts = Product::where('is_flash_sale', true)->where('is_active', true)->latest()->take(10)->get();
        $featuredProducts = Product::where('is_featured', true)->where('is_active', true)->latest()->take(20)->get();
        
        $settings = Setting::pluck('value', 'key')->toArray();
        
        return view('frontend.home', compact(
            'sliders',
            'featuredCategories',
            'flashSaleProducts',
            'featuredProducts',
            'settings'
        ));
    }
}