<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('reports', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('type')->default('sales'); // sales, products, customers, orders, inventory
            $t->date('period_from')->nullable();
            $t->date('period_to')->nullable();
            $t->json('data')->nullable();
            $t->decimal('total_amount',15,2)->default(0);
            $t->integer('record_count')->default(0);
            $t->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->index(['type','created_at']);
        });
        Schema::create('daily_stats', function (Blueprint $t) {
            $t->id();
            $t->date('date')->unique();
            $t->integer('orders_count')->default(0);
            $t->decimal('sales_amount',15,2)->default(0);
            $t->integer('new_customers')->default(0);
            $t->integer('page_views')->default(0);
            $t->timestamps();
            $t->index('date');
        });
    }
    public function down(): void {
        Schema::dropIfExists('daily_stats');
        Schema::dropIfExists('reports');
    }
};
