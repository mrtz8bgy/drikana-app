<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('discounts', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('title');
            $t->enum('type',['percent','fixed'])->default('percent');
            $t->decimal('value',15,2)->default(0);
            $t->decimal('min_order',15,2)->default(0);
            $t->decimal('max_discount',15,2)->nullable();
            $t->date('starts_at')->nullable();
            $t->date('expires_at')->nullable();
            $t->integer('usage_limit')->nullable();
            $t->integer('used_count')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->index(['code','is_active']);
        });
        Schema::create('discount_usages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('discount_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $t->decimal('amount',15,2)->default(0);
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('discount_usages');
        Schema::dropIfExists('discounts');
    }
};
