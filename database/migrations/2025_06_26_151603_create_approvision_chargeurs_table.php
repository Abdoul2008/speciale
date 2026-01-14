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
        Schema::create('approvision_chargeurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chargeur_id')->constrained()->onDelete('cascade');
            $table->integer('quant_approv');
            $table->date('date_approv');
            $table->string('obs_approv')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approvision_chargeurs');
    }
};
