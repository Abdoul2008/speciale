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
        Schema::create('munitions', function (Blueprint $table) {
            $table->id();
            $table->string('cat_munition');
            $table->date('lot_fabrication');
            $table->integer('quant_munition');
            $table->date('date_peremption')->nullable();

            $table->foreignId('calibre_id')->nullable()->constrained('calibres')->onDelete('set null');
            $table->foreignId('marquearme_id')->nullable()->constrained('marquearmes')->onDelete('set null');
            $table->foreignId('service_id')->nullable()->constrained('services')->onDelete('set null');

            $table->text('observe_numition')->nullable();
            $table->string('autre')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('munitions');
    }
};
