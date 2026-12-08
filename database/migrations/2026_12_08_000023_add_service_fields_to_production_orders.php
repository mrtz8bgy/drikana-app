<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('production_orders', function (Blueprint $table) {
            $table->foreignId('assigned_user_id')->nullable()->after('customer_id')->constrained('users')->nullOnDelete();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->text('customer_address')->nullable();
            $table->string('service_location')->default('workshop');
            $table->date('scheduled_start')->nullable();
            $table->date('scheduled_end')->nullable();
            $table->json('images')->nullable();
            $table->text('customer_notes')->nullable();
        });

        Schema::table('production_orders', function (Blueprint $table) {
            $table->foreignId('workshop_id')->nullable()->change();
        });

        Schema::table('repair_orders', function (Blueprint $table) {
            $table->foreignId('assigned_user_id')->nullable()->after('customer_id')->constrained('users')->nullOnDelete();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->text('customer_address')->nullable();
            $table->string('service_location')->default('workshop');
            $table->date('scheduled_start')->nullable();
            $table->date('scheduled_end')->nullable();
            $table->json('images')->nullable();
            $table->text('customer_notes')->nullable();
        });

        Schema::table('repair_orders', function (Blueprint $table) {
            $table->foreignId('workshop_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('production_orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assigned_user_id');
            $table->dropColumn([
                'customer_name','customer_phone','customer_address','service_location',
                'scheduled_start','scheduled_end','images','customer_notes',
            ]);
        });
        Schema::table('repair_orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assigned_user_id');
            $table->dropColumn([
                'customer_name','customer_phone','customer_address','service_location',
                'scheduled_start','scheduled_end','images','customer_notes',
            ]);
        });
    }
};
