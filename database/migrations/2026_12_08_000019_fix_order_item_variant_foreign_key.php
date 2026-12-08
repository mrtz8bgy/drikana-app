<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('order_items')) {
            return;
        }

        if (Schema::hasTable('order_items_old')) {
            Schema::disableForeignKeyConstraints();
            $items = DB::table('order_items_old')->get();
            foreach ($items as $item) {
                DB::table('order_items')->insert((array) $item);
            }
            Schema::drop('order_items_old');
            Schema::enableForeignKeyConstraints();
            return;
        }

        Schema::disableForeignKeyConstraints();
        DB::statement('DROP INDEX IF EXISTS order_items_order_id_variant_id_unique');
        Schema::rename('order_items', 'order_items_old');

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('variant_id')->constrained('product_variants');
            $table->integer('quantity')->default(1);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->timestamps();
        });

        $items = DB::table('order_items_old')->get();
        foreach ($items as $item) {
            DB::table('order_items')->insert((array) $item);
        }

        Schema::drop('order_items_old');
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
    }
};
