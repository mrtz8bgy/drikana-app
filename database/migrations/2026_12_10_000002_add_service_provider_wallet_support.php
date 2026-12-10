<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('provider_type')->default('seller')->after('name');
        });

        Schema::table('production_orders', function (Blueprint $table) {
            $table->string('payment_status')->default('unpaid')->after('status');
        });

        Schema::table('repair_orders', function (Blueprint $table) {
            $table->string('payment_status')->default('unpaid')->after('status');
        });

        Schema::table('marketplace_commissions', function (Blueprint $table) {
            $table->foreignId('production_order_id')->nullable()->after('order_id')
                ->constrained('production_orders')->restrictOnDelete();
            $table->foreignId('repair_order_id')->nullable()->after('production_order_id')
                ->constrained('repair_orders')->restrictOnDelete();
            $table->foreignId('order_id')->nullable()->change();
            $table->unique(['production_order_id', 'vendor_id']);
            $table->unique(['repair_order_id', 'vendor_id']);
        });

        Schema::table('vendor_wallet_transactions', function (Blueprint $table) {
            $table->foreignId('production_order_id')->nullable()->after('order_id')
                ->constrained('production_orders')->restrictOnDelete();
            $table->foreignId('repair_order_id')->nullable()->after('production_order_id')
                ->constrained('repair_orders')->restrictOnDelete();
            $table->unique(['vendor_id', 'production_order_id', 'type']);
            $table->unique(['vendor_id', 'repair_order_id', 'type']);
        });
    }

    public function down(): void
    {
        if (DB::table('marketplace_commissions')->whereNotNull('production_order_id')->orWhereNotNull('repair_order_id')->exists()
            || DB::table('vendor_wallet_transactions')->whereNotNull('production_order_id')->orWhereNotNull('repair_order_id')->exists()) {
            throw new RuntimeException('Service-provider wallet records exist; archive them before rolling back this migration.');
        }

        Schema::table('vendor_wallet_transactions', function (Blueprint $table) {
            $table->dropUnique(['vendor_id', 'production_order_id', 'type']);
            $table->dropUnique(['vendor_id', 'repair_order_id', 'type']);
            $table->dropConstrainedForeignId('production_order_id');
            $table->dropConstrainedForeignId('repair_order_id');
        });

        Schema::table('marketplace_commissions', function (Blueprint $table) {
            $table->dropUnique(['production_order_id', 'vendor_id']);
            $table->dropUnique(['repair_order_id', 'vendor_id']);
            $table->dropConstrainedForeignId('production_order_id');
            $table->dropConstrainedForeignId('repair_order_id');
            $table->foreignId('order_id')->nullable(false)->change();
        });

        Schema::table('repair_orders', function (Blueprint $table) {
            $table->dropColumn('payment_status');
        });

        Schema::table('production_orders', function (Blueprint $table) {
            $table->dropColumn('payment_status');
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn('provider_type');
        });
    }
};
