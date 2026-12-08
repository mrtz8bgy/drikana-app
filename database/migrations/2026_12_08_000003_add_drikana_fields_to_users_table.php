<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->string('mobile')->nullable()->unique()->after('email');
            $t->string('national_code')->nullable()->after('mobile');
            $t->string('user_type')->default('customer')->after('national_code');
            $t->string('status')->default('active')->after('user_type');
            $t->boolean('is_verified')->default(false)->after('status');
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['mobile','national_code','user_type','status','is_verified']);
        });
    }
};
