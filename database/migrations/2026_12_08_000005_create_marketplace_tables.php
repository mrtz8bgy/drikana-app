<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('vendors', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name'); $t->string('national_id')->nullable();
            $t->string('status')->default('pending'); $t->decimal('commission_percent',5,2)->default(5);
            $t->timestamps();
        });
        Schema::create('vendor_stores', function (Blueprint $t) {
            $t->id(); $t->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $t->string('name'); $t->string('slug')->unique(); $t->string('description')->nullable();
            $t->string('status')->default('active'); $t->timestamps();
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $t->string('name'); $t->string('slug')->unique(); $t->integer('sort_order')->default(0);
            $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id(); $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('vendor_store_id')->nullable()->constrained('vendor_stores')->nullOnDelete();
            $t->string('title'); $t->string('slug')->unique(); $t->string('sku')->nullable()->unique();
            $t->text('description')->nullable();
            $t->decimal('karat',4,2)->default(18); $t->decimal('weight',10,3)->default(0);
            $t->decimal('labor_fee_percent',5,2)->default(7); $t->decimal('profit_percent',5,2)->default(7);
            $t->string('status')->default('draft'); $t->boolean('is_special')->default(false);
            $t->unsignedInteger('views')->default(0); $t->timestamps();
        });
        Schema::create('product_variants', function (Blueprint $t) {
            $t->id(); $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('size')->nullable(); $t->decimal('weight',10,3)->default(0);
            $t->string('sku')->unique(); $t->decimal('price_override',15,2)->nullable();
            $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('inventories', function (Blueprint $t) {
            $t->id(); $t->foreignId('variant_id')->constrained('product_variants')->cascadeOnDelete();
            $t->integer('quantity')->default(0); $t->integer('reserved')->default(0); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('inventories'); Schema::dropIfExists('product_variants');
        Schema::dropIfExists('products'); Schema::dropIfExists('categories');
        Schema::dropIfExists('vendor_stores'); Schema::dropIfExists('vendors');
    }
};
