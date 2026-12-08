<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // نشان‌گذاری مقاله‌های تولیدشده توسط AI
        Schema::table('articles', function (Blueprint $t) {
            $t->boolean('is_ai_generated')->default(false)->after('status');
            $t->string('ai_provider')->nullable()->after('is_ai_generated');
            $t->text('ai_disclaimer')->nullable()->after('ai_provider');
            $t->index('is_ai_generated');
        });

        # لاگ تولید محتوای AI (برای تعقیب و نظارت)
        Schema::create('ai_content_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('article_id')->nullable()->constrained('articles')->nullOnDelete();
            $t->string('provider'); // mock-openai, mock-anthropic, mock-gemini
            $t->string('prompt_type'); // article, product_description, seo, ...
            $t->text('prompt');
            $t->text('response');
            $t->boolean('is_ai_generated')->default(true);
            $t->string('status')->default('completed'); // completed, error
            $t->text('error_message')->nullable();
            $t->timestamps();
            $t->index(['user_id', 'created_at']);
            $t->index(['provider', 'prompt_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_content_logs');
        Schema::table('articles', function (Blueprint $t) {
            $t->dropIndex(['is_ai_generated']);
            $t->dropColumn(['is_ai_generated', 'ai_provider', 'ai_disclaimer']);
        });
    }
};
