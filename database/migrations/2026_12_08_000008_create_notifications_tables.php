<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('type')->default('info');
            $t->string('title');
            $t->text('message');
            $t->string('url')->nullable();
            $t->boolean('is_read')->default(false);
            $t->timestamps();
            $t->index(['user_id','is_read']);
        });
    }
    public function down(): void { Schema::dropIfExists('notifications'); }
};
