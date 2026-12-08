<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('origin_certificates', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('variant_id')->constrained('categories')->nullOnDelete();
            $table->string('image_path')->nullable()->after('notes');
            $table->string('manufacturer_name')->nullable()->after('image_path');
            $table->string('hallmark')->nullable()->after('manufacturer_name');
            $table->string('certificate_number')->nullable()->after('hallmark');
            $table->date('manufacturing_date')->nullable()->after('certificate_number');
        });
    }

    public function down(): void
    {
        Schema::table('origin_certificates', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->dropColumn([
                'image_path',
                'manufacturer_name',
                'hallmark',
                'certificate_number',
                'manufacturing_date',
            ]);
        });
    }
};
