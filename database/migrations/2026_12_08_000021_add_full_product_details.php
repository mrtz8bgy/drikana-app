<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('base_price', 15, 2)->nullable()->after('weight');
            $table->string('short_description', 500)->nullable()->after('description');
            $table->string('featured_image')->nullable();
            $table->json('gallery')->nullable();
            $table->json('colors')->nullable();
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->string('material')->nullable();
            $table->string('gemstone')->nullable();
            $table->string('dimensions')->nullable();
            $table->text('care_info')->nullable();
            $table->boolean('is_featured')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'base_price',
                'short_description',
                'featured_image',
                'gallery',
                'colors',
                'stock_quantity',
                'material',
                'gemstone',
                'dimensions',
                'care_info',
                'is_featured',
            ]);
        });
    }
};
