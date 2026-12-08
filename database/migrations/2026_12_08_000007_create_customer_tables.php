<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('customer_addresses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('title')->default('منزل');
            $t->string('recipient_name');
            $t->string('phone');
            $t->string('postal_code');
            $t->text('address');
            $t->string('city')->default('تهران');
            $t->string('province')->default('تهران');
            $t->boolean('is_default')->default(false);
            $t->timestamps();
        });
        Schema::create('wishlists', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['user_id','product_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('customer_addresses');
    }
};
