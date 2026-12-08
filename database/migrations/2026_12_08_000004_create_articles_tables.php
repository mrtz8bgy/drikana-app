<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('article_categories', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique();
            $t->string('description')->nullable(); $t->integer('sort_order')->default(0);
            $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('articles', function (Blueprint $t) {
            $t->id(); $t->foreignId('category_id')->nullable()->constrained('article_categories')->nullOnDelete();
            $t->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('title'); $t->string('slug')->unique();
            $t->string('excerpt')->nullable(); $t->longText('body');
            $t->string('cover')->nullable();
            $t->string('status')->default('draft'); // draft|published
            $t->timestamp('published_at')->nullable();
            $t->string('seo_title')->nullable(); $t->string('seo_description')->nullable();
            $t->unsignedInteger('views')->default(0); $t->boolean('is_featured')->default(false);
            $t->timestamps(); $t->index(['status','published_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('articles'); Schema::dropIfExists('article_categories'); }
};
