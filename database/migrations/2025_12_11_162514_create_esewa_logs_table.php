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
        Schema::create('esewa_logs', function (Blueprint $table) {
            $table->id();
            $table->string('product_code');
            $table->string('transaction_uuid')->unique();
            $table->string('total_amount');
            $table->string('status');
            $table->string('ref_id')->nullable();
            $table->longText('response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('esewa_logs');
    }
};
