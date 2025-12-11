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
        Schema::create('khalti_logs', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_order_id');
            $table->string('transaction_id')->nullable();
            $table->string('total_amount');
            $table->string('status');
            $table->string('pidx')->nullable();
            $table->string('fee')->nullable();
            $table->boolean('refunded')->default(false);
            $table->string('response')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khalti_logs');
    }
};
