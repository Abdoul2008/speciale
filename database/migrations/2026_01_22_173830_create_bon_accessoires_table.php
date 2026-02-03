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
        Schema::create('bon_accessoires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bon_armema_id')->constrained('bon_armemas')->onDelete('cascade');
            $table->foreignId('accessoire_id')->constrained('accessoires')->onDelete('cascade');
            $table->integer('quant_bonaccessoire');
            $table->boolean('is_active')->default(true);
            $table->timestamp('date_bonaccessoire')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bon_accessoires');
    }
};
