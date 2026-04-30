<?php

namespace App\View\Composers;

use App\Models\Category;
use App\Models\Setting;
use Illuminate\View\View;

class MenuComposer
{
    public function compose(View $view)
    {
        $featuredCategories = Category::where('is_featured', true)
            ->where('is_active', true)
            ->get();
        
        $settings = Setting::pluck('value', 'key')->toArray();
        
        $view->with('featuredCategories', $featuredCategories)
             ->with('settings', $settings);
    }
}