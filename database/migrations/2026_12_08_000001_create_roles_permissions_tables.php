<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('roles', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique();
            $t->string('description')->nullable(); $t->boolean('is_system')->default(false);
            $t->timestamps();
        });
        Schema::create('permissions', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique();
            $t->string('module')->nullable(); $t->string('description')->nullable();
            $t->timestamps();
        });
        Schema::create('role_user', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('role_id')->constrained()->cascadeOnDelete();
            $t->unique(['user_id','role_id']); $t->timestamps();
        });
        Schema::create('permission_role', function (Blueprint $t) {
            $t->id(); $t->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $t->foreignId('role_id')->constrained()->cascadeOnDelete();
            $t->unique(['permission_id','role_id']); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('permission_role'); Schema::dropIfExists('role_user');
        Schema::dropIfExists('permissions'); Schema::dropIfExists('roles');
    }
};
