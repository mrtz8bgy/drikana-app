<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'title' => 'تخفیف ویژه عید',
                'subtitle' => ' até ۳۰٪ تخفیف بر تمام زیورآلات طلا و الماس',
                'image' => 'slider-gold-ring.jpg',
                'link' => '/shop',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'گوشوارههای فاخر',
                'subtitle' => ' 설계 و ساخت خاص با طلا ۱۸ عیار و سنگ‌های قیمتی',
                'image' => 'slider-necklace.jpg',
                'link' => '/shop',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => '투자로 طلا و سکه',
                'subtitle' => 'خرید و فروش طلا و سکه با قیمت لحظه‌ای و شناسنامه دیجیتال',
                'image' => 'slider-gold-bars.jpg',
                'link' => '/shop',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        foreach ($slides as $slide) {
            Slider::firstOrCreate(['title' => $slide['title']], $slide);
        }
    }
}
