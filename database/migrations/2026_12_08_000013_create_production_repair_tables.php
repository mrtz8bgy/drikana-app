<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('workshops', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('code')->unique();
            $t->string('manager_name')->nullable();
            $t->string('phone')->nullable();
            $t->string('address')->nullable();
            $t->string('status')->default('active'); // active, inactive, maintenance
            $t->timestamps();
            $t->index('status');
        });
        Schema::create('production_orders', function (Blueprint $t) {
            $t->id();
            $t->string('order_number')->unique()->index(); // PRD-2026-000154
            $t->foreignId('workshop_id')->constrained()->cascadeOnDelete();
            $t->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $t->string('title');
            $t->text('description')->nullable();
            $t->decimal('karat',4,2)->default(18);
            $t->decimal('weight',10,3)->default(0);
            $t->integer('quantity')->default(1);
            $t->string('status')->default('pending'); // pending, in_production, qc, completed, cancelled, delivered
            $t->decimal('estimated_cost',15,2)->default(0);
            $t->decimal('final_cost',15,2)->nullable();
            $t->date('started_at')->nullable();
            $t->date('completed_at')->nullable();
            $t->date('due_date')->nullable();
            $t->timestamps();
            $t->index(['workshop_id','status']);
            $t->index('status');
        });
        Schema::create('repair_orders', function (Blueprint $t) {
            $t->id();
            $t->string('repair_number')->unique()->index(); // REP-2026-000154
            $t->foreignId('workshop_id')->constrained()->cascadeOnDelete();
            $t->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('origin_certificate_id')->nullable()->constrained('origin_certificates')->nullOnDelete();
            $t->string('title');
            $t->text('description')->nullable();
            $t->text('problem_description')->nullable();
            $t->string('status')->default('pending'); // pending, assessment, in_repair, qc, completed, cancelled, delivered
            $t->decimal('assessment_fee',15,2)->default(0);
            $t->decimal('repair_cost',15,2)->nullable();
            $t->date('received_at')->nullable();
            $t->date('completed_at')->nullable();
            $t->date('due_date')->nullable();
            $t->timestamps();
            $t->index(['workshop_id','status']);
            $t->index('status');
        });
        Schema::create('qc_inspections', function (Blueprint $t) {
            $t->id();
            $t->foreignId('production_order_id')->nullable()->constrained('production_orders')->nullOnDelete();
            $t->foreignId('repair_order_id')->nullable()->constrained('repair_orders')->nullOnDelete();
            $t->foreignId('inspector_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('inspection_type')->default('visual'); // visual, dimensional, weight, karat, full
            $t->string('result')->default('pending'); // pending, passed, failed, rework
            $t->text('notes')->nullable();
            $t->text('defects_found')->nullable();
            $t->boolean('certificate_issued')->default(false);
            $t->timestamps();
            $t->index(['production_order_id','repair_order_id','result']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('qc_inspections');
        Schema::dropIfExists('repair_orders');
        Schema::dropIfExists('production_orders');
        Schema::dropIfExists('workshops');
    }
};
