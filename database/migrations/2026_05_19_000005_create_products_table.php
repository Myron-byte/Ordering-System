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
            $table->string('productCode', 15)->primary();
            $table->string('productName', 70);
            $table->string('productLine', 50);
            $table->string('productScale', 10)->nullable(); // Original field: scale like 1:10
            $table->string('productVendor', 50)->nullable(); // Original field: manufacturer
            $table->text('productDescription');
            $table->smallInteger('quantityInStock');
            $table->decimal('buyPrice', 10, 2);
            $table->decimal('MSRP', 10, 2);
            
            // Optional new vehicle specification fields
            $table->integer('modelYear')->nullable();
            $table->string('make', 50)->nullable();
            $table->string('model', 50)->nullable();
            $table->string('trim', 50)->nullable();
            $table->string('bodyType', 30)->nullable();
            $table->string('color', 30)->nullable();
            $table->string('engineType', 30)->nullable();
            $table->decimal('engineDisplacement', 5, 2)->nullable();
            $table->string('transmission', 30)->nullable();
            $table->string('fuelType', 20)->nullable();
            $table->integer('horsepower')->nullable();
            $table->text('features')->nullable();
            
            $table->timestamps();

            $table->foreign('productLine')->references('productLine')->on('productlines');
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
