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
        Schema::create('shipping_results', function (Blueprint $table) {
            $table->id();
            $table->date('shipping_date');
            $table->string('unload_postal_code');
            $table->string('load_postal_code');
            $table->string('transport_type');
            $table->boolean('is_ard');
            $table->string('estimated_time');
            $table->decimal('total_price');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_results');
    }
};
