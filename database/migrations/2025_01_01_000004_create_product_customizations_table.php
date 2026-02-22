<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::create('product_customizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('customization_option_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['product_id', 'customization_option_id'], 'prod_cust_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_customizations');
    }
};
