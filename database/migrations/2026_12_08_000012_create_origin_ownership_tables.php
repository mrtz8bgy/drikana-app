<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('origin_certificates', function (Blueprint $t) {
            $t->id();
            $t->string('origin_id')->unique()->index(); // DRK-THR-025-018-000154
            $t->string('serial')->unique()->index();    // atomic serial
            $t->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $t->foreignId('variant_id')->nullable()->constrained('product_variants')->nullOnDelete();
            $t->string('karat')->nullable();
            $t->decimal('weight',10,3)->default(0);
            $t->string('status')->default('active'); // active, transferred, retired, lost
            $t->text('notes')->nullable();
            $t->timestamps();
        });
        Schema::create('ownerships', function (Blueprint $t) {
            $t->id();
            $t->foreignId('origin_certificate_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('vendor_store_id')->nullable()->constrained('vendor_stores')->nullOnDelete();
            $t->string('owned_by_type'); // user | vendor_store
            $t->string('owned_by_name')->nullable(); // snapshot at acquisition time
            $t->date('acquired_at')->nullable();
            $t->string('acquisition_method')->nullable(); // purchase, transfer, gift, manufacture
            $t->string('invoice_ref')->nullable();
            $t->timestamps();
            $t->index(['origin_certificate_id','owned_by_type']);
        });
        Schema::create('ownership_transfers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('origin_certificate_id')->constrained()->cascadeOnDelete();
            $t->foreignId('from_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('from_store_id')->nullable()->constrained('vendor_stores')->nullOnDelete();
            $t->foreignId('to_store_id')->nullable()->constrained('vendor_stores')->nullOnDelete();
            $t->string('transfer_type'); // sale, gift, inheritance, repair_return
            $t->decimal('price',15,2)->nullable();
            $t->string('document_ref')->nullable();
            $t->text('notes')->nullable();
            $t->timestamp('transferred_at')->useCurrent();
            $t->timestamps();
            $t->index(['origin_certificate_id','transferred_at']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('ownership_transfers');
        Schema::dropIfExists('ownerships');
        Schema::dropIfExists('origin_certificates');
    }
};
