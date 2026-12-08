<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class AdditionalCatalogCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'watches' => [
                'name' => 'ساعت',
                'sort_order' => 10,
                'children' => [
                    ['name' => 'ساعت مردانه', 'slug' => 'mens-watches'],
                    ['name' => 'ساعت زنانه', 'slug' => 'womens-watches'],
                    ['name' => 'ساعت هوشمند', 'slug' => 'smart-watches'],
                    ['name' => 'ساعت کودک', 'slug' => 'kids-watches'],
                    ['name' => 'بند و لوازم ساعت', 'slug' => 'watch-accessories'],
                ],
            ],
            'precious-stones' => [
                'name' => 'سنگ‌های قیمتی',
                'sort_order' => 20,
                'children' => [
                    ['name' => 'الماس', 'slug' => 'diamonds'],
                    ['name' => 'زمرد', 'slug' => 'emeralds'],
                    ['name' => 'یاقوت', 'slug' => 'rubies'],
                    ['name' => 'یاقوت کبود', 'slug' => 'sapphires'],
                    ['name' => 'فیروزه', 'slug' => 'turquoise'],
                    ['name' => 'عقیق و سنگ‌های نیمه‌قیمتی', 'slug' => 'semi-precious-stones'],
                ],
            ],
            'tools-hardware' => [
                'name' => 'ابزارفروشی',
                'sort_order' => 30,
                'children' => [
                    ['name' => 'ابزار دستی', 'slug' => 'hand-tools'],
                    ['name' => 'ابزار برقی', 'slug' => 'power-tools'],
                    ['name' => 'ابزار اندازه‌گیری', 'slug' => 'measuring-tools'],
                    ['name' => 'تجهیزات کارگاهی', 'slug' => 'workshop-equipment'],
                    ['name' => 'یراق‌آلات و ملزومات', 'slug' => 'hardware-supplies'],
                ],
            ],
            'cosmetics' => [
                'name' => 'لوازم آرایشی و بهداشتی',
                'sort_order' => 40,
                'children' => [
                    ['name' => 'مراقبت از پوست', 'slug' => 'skincare'],
                    ['name' => 'آرایش صورت', 'slug' => 'face-makeup'],
                    ['name' => 'آرایش چشم و لب', 'slug' => 'eye-lip-makeup'],
                    ['name' => 'مراقبت از مو', 'slug' => 'haircare'],
                    ['name' => 'عطر و ادکلن', 'slug' => 'fragrances'],
                    ['name' => 'بهداشت شخصی', 'slug' => 'personal-care'],
                ],
            ],
            'digital-goods' => [
                'name' => 'لوازم دیجیتال',
                'sort_order' => 50,
                'children' => [
                    ['name' => 'گوشی موبایل', 'slug' => 'mobile-phones'],
                    ['name' => 'لپ‌تاپ و کامپیوتر', 'slug' => 'computers-laptops'],
                    ['name' => 'تبلت و کتاب‌خوان', 'slug' => 'tablets-ereaders'],
                    ['name' => 'دوربین و تجهیزات عکاسی', 'slug' => 'cameras-photography'],
                    ['name' => 'صوتی و تصویری', 'slug' => 'audio-video'],
                    ['name' => 'کنسول و لوازم بازی', 'slug' => 'gaming'],
                ],
            ],
            'mobile-accessories' => [
                'name' => 'لوازم جانبی موبایل',
                'sort_order' => 60,
                'children' => [
                    ['name' => 'قاب و کاور', 'slug' => 'phone-cases'],
                    ['name' => 'محافظ صفحه‌نمایش', 'slug' => 'screen-protectors'],
                    ['name' => 'شارژر و کابل', 'slug' => 'chargers-cables'],
                    ['name' => 'پاوربانک', 'slug' => 'power-banks'],
                    ['name' => 'هدفون و هندزفری', 'slug' => 'mobile-headphones'],
                    ['name' => 'پایه و نگهدارنده موبایل', 'slug' => 'phone-mounts'],
                ],
            ],
        ];

        foreach ($catalog as $slug => $data) {
            $parent = Category::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $data['name'],
                    'sort_order' => $data['sort_order'],
                    'is_active' => true,
                ]
            );

            foreach ($data['children'] as $index => $child) {
                Category::firstOrCreate(
                    ['slug' => $child['slug']],
                    [
                        'name' => $child['name'],
                        'parent_id' => $parent->id,
                        'sort_order' => $index + 1,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
