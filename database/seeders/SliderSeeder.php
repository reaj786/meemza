<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slider;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $sliders = [
            [
                'title' => 'Meemza.com',
                'description' => 'Best Online Shopping',
                'image' => 'https://meemza.com/uploads/14780203-4790-434e-bc28-583e379ff7c1/6799355b602ca.jpg',
                'link' => '',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Meemza.com',
                'description' => 'Flash Sale',
                'image' => 'https://meemza.com/uploads/14780203-4790-434e-bc28-583e379ff7c1/6799dc712f803.jpg',
                'link' => '',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Meemza.com',
                'description' => 'New Products',
                'image' => 'https://meemza.com/uploads/14780203-4790-434e-bc28-583e379ff7c1/6997f9e61b34c.jpg',
                'link' => '',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($sliders as $slider) {
            Slider::create($slider);
        }
    }
}