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
        Schema::create('approvision_accessoires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('accessoire_id')->constrained('accessoires')->onDelete('cascade');
            $table->date('date_approve');
            $table->integer('quant_approve');
            $table->text('obs_approve')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approvision_accessoires');
    }
};
