<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('reference')->unique();
            $table->text('description');
            $table->decimal('sell_price', 12, 2);
            $table->string('image');
            $table->string('image_path');
            $table->jsonB('characteristics')->nullable();
            $table->integer('reorder_point');
            $table->decimal('unit_cost',12,2)->default(0);
            $table->foreignId('product_category_id')->constrained()->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
