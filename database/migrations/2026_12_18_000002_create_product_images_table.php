<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id('image_id');
            $table->foreignId('product_id')
                ->constrained('products', 'product_id')
                ->cascadeOnDelete();
            $table->string('image_path');
            $table->boolean('is_primary')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Backfill existing single product images into product_images without altering existing products
        $products = DB::table('products')
            ->whereNotNull('image')
            ->where('image', '!=', '')
            ->get(['product_id', 'image']);

        $now = now();
        foreach ($products as $product) {
            DB::table('product_images')->insert([
                'product_id' => $product->product_id,
                'image_path' => $product->image,
                'is_primary' => true,
                'sort_order' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
