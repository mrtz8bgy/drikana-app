<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('product_reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $t->tinyInteger('rating')->unsigned()->default(5);
            $t->text('comment')->nullable();
            $t->boolean('is_approved')->default(false);
            $t->timestamps();
            $t->unique(['user_id','product_id']);
            $t->index(['product_id','is_approved']);
        });
    }
    public function down(): void { Schema::dropIfExists('product_reviews'); }
};
