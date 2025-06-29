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
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('load_country_id');
            $table->foreign('load_country_id')->references('id')->on('countries')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            $table->unsignedBigInteger(column: 'unload_country_id');
            $table->foreign('unload_country_id')->references('id')->on('countries')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            $table->string('shipping_area_name');
            $table->string('load_postal_code');
            $table->string('unload_postal_code');
            $table->decimal('max_weight_ton', 6, 2);
            $table->decimal('ldm', 5, 2);
            $table->decimal('price_eur', 8, 2);
            $table->string('estimated_time');
             $table->enum('status', ['active','inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
    }
};
