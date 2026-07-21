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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();

            $table->string('name', 100)->unique();
            $table->text('description')->nullable();

            $table->unsignedInteger('price');
            $table->unsignedSmallInteger('duration_days');

            $table->unsignedInteger('max_products')->nullable();
            $table->unsignedInteger('max_categories')->nullable();

            $table->boolean('is_active')->default(true);

            $table->unsignedTinyInteger('display_order')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
