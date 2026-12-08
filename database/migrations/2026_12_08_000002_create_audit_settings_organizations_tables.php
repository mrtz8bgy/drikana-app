<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('audit_logs', function (Blueprint $t) {
            $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action'); $t->string('module')->nullable();
            $t->string('record_type')->nullable(); $t->unsignedBigInteger('record_id')->nullable();
            $t->text('old_values')->nullable(); $t->text('new_values')->nullable();
            $t->string('reason')->nullable(); $t->string('ip_address',45)->nullable();
            $t->string('user_agent')->nullable(); $t->timestamps();
            $t->index(['module','action']); $t->index('created_at');
        });
        Schema::create('settings', function (Blueprint $t) {
            $t->id(); $t->string('key')->unique(); $t->text('value')->nullable();
            $t->string('group')->default('general'); $t->timestamps();
        });
        Schema::create('organizations', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('type')->default('other');
            $t->string('national_id')->nullable(); $t->string('registration_no')->nullable();
            $t->string('address')->nullable(); $t->string('manager_name')->nullable();
            $t->string('status')->default('pending'); $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('organizations'); Schema::dropIfExists('settings'); Schema::dropIfExists('audit_logs');
    }
};
