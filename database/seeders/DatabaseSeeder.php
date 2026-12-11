<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
    public function run(): void { $this->call([RolePermissionSeeder::class, ArticleSeeder::class, MarketplaceSeeder::class, SliderSeeder::class, DemoContentSeeder::class, AdditionalCatalogCategoriesSeeder::class, CategoryContentSeeder::class]); }
}
