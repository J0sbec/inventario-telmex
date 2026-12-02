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
        Schema::create('registros', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('articulo');
            $table->foreignId('id_marca')->nullable()->constrained('marcas')->onDelete('set null');
            $table->foreignId('id_modelo')->nullable()->constrained('modelos')->onDelete('set null');
            $table->string('num_serie')->nullable();
            $table->foreignId('id_estado')->nullable()->constrained('estados')->onDelete('restrict');
            $table->foreignId('id_location')->nullable()->constrained('locations')->onDelete('restrict');
            $table->integer('cantidad')->default(1);
            $table->string('observaciones');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registros');
    }
};
