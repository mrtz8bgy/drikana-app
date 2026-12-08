<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cart_items')) {
            return;
        }

        if (Schema::hasTable('cart_items_old')) {
            Schema::disableForeignKeyConstraints();
            $items = DB::table('cart_items_old')->get([
                'id', 'cart_id', 'variant_id', 'quantity', 'created_at', 'updated_at',
            ]);
            foreach ($items as $item) {
                if (!DB::table('cart_items')->where('cart_id', $item->cart_id)->where('variant_id', $item->variant_id)->exists()) {
                    DB::table('cart_items')->insert((array) $item);
                }
            }
            Schema::drop('cart_items_old');
            Schema::enableForeignKeyConstraints();
            return;
        }

        Schema::disableForeignKeyConstraints();
        DB::statement('DROP INDEX IF EXISTS cart_items_cart_id_variant_id_unique');
        Schema::rename('cart_items', 'cart_items_old');

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('carts')->cascadeOnDelete();
            $table->foreignId('variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->integer('quantity')->default(1);
            $table->timestamps();
            $table->unique(['cart_id', 'variant_id']);
        });

        $items = DB::table('cart_items_old')->get([
            'id', 'cart_id', 'variant_id', 'quantity', 'created_at', 'updated_at',
        ]);

        foreach ($items as $item) {
            DB::table('cart_items')->insert((array) $item);
        }

        Schema::drop('cart_items_old');
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // The original cart_items foreign key is intentionally not restored.
    }
};
