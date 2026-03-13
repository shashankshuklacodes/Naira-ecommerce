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
            $table->string('name');
            $table->string('sku')->unique();
            $table->text('description')->nullable();
            $table->longText('long_description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('material')->nullable();
            $table->text('features')->nullable(); // JSON
            $table->text('colors')->nullable();   // JSON
            $table->text('sizes')->nullable();    // JSON
            $table->string('thumbnail')->nullable();
            $table->text('images')->nullable();   // JSON

            // 3-LEVEL CATEGORY HIERARCHY (EK HI TABLE ME)
            $table->foreignId('category_id')
                  ->nullable()
                  ->constrained('categories')
                  ->onDelete('set null');

            $table->foreignId('subcategory_id')
                  ->nullable()
                  ->constrained('subcategories')
                  ->onDelete('set null');

            $table->foreignId('innercategory_id')
                  ->nullable()
                  ->constrained('innercategories')
                  ->onDelete('set null');

            $table->string('brand')->nullable();
            $table->integer('stock')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->decimal('discount', 5, 2)->nullable();
            $table->enum('gender', ['Men', 'Women', 'Unisex'])->nullable();
            $table->string('slug')->unique()->nullable();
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
