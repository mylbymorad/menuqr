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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('restaurant_id');

            $table->foreignId('restaurant_table_id');

            $table->string('customer_name',100)->nullable();

            $table->string('customer_phone',20)->nullable();

            $table->unsignedInteger('total_price');

            $table->enum('status',[
                'pending',
                'preparing',
                'ready',
                'served',
                'cancelled'
            ])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
