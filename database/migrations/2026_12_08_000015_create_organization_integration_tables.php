<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // کاربران عضو سازمان‌ها (pivot)
        Schema::create('organization_user', function (Blueprint $t) {
            $t->id();
            $t->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('role_in_org')->default('member'); // officer, member, manager, auditor
            $t->timestamp('joined_at')->nullable();
            $t->timestamps();
            $t->unique(['organization_id', 'user_id']);
        });

        // دسترسی بخش‌ای سازمان‌ها (section-based access)
        Schema::create('organization_section_access', function (Blueprint $t) {
            $t->id();
            $t->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $t->string('section'); // lost-stolen, origin-certificates, production, repairs, marketplace, audit-logs, ...
            $t->boolean('can_view')->default(false);
            $t->boolean('can_edit')->default(false);
            $t->boolean('can_export')->default(false);
            $t->string('status')->default('active'); // active, suspended
            $t->timestamps();
            $t->unique(['organization_id', 'section']);
            $t->index(['organization_id', 'section']);
        });

        # لاگ صداهای Mock Adapter (شبیه‌سازی ارتباط با API‌های خارجی)
        Schema::create('mock_adapter_logs', function (Blueprint $t) {
            $t->id();
            $t->string('adapter_name'); // police, central-bank, gold-union, ...
            $t->string('endpoint');
            $t->string('method');
            $t->text('request_payload')->nullable();
            $t->text('response_payload')->nullable();
            $t->string('status')->default('success'); // success, error
            $t->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
            $t->index(['adapter_name', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mock_adapter_logs');
        Schema::dropIfExists('organization_section_access');
        Schema::dropIfExists('organization_user');
    }
};
