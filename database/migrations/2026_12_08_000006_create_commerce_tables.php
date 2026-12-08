<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('carts', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('session_id')->nullable(); $t->timestamps();
        });
        Schema::create('cart_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('cart_id')->constrained()->cascadeOnDelete();
            $t->foreignId('variant_id')->constrained()->cascadeOnDelete();
            $t->integer('quantity')->default(1); $t->timestamps();
            $t->unique(['cart_id','variant_id']);
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('status')->default('pending'); $t->string('payment_status')->default('unpaid');
            $t->decimal('subtotal',15,2)->default(0); $t->decimal('labor_fee',15,2)->default(0);
            $t->decimal('profit',15,2)->default(0); $t->decimal('tax',15,2)->default(0);
            $t->decimal('shipping_cost',15,2)->default(0); $t->decimal('total',15,2)->default(0);
            $t->json('price_snapshot')->nullable(); $t->string('address')->nullable();
            $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('variant_id')->constrained(); $t->integer('quantity')->default(1);
            $t->decimal('unit_price',15,2)->default(0); $t->timestamps();
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id(); $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->string('gateway')->default('mock'); $t->decimal('amount',15,2)->default(0);
            $t->string('status')->default('pending'); $t->string('transaction_id')->nullable();
            $t->string('idempotency_key')->unique(); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('payments'); Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders'); Schema::dropIfExists('cart_items'); Schema::dropIfExists('carts');
    }
};
