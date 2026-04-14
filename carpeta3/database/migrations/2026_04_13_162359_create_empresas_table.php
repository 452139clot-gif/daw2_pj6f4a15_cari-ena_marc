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
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('nom_empresa');
            $table->string('nif_cif')->unique();
            $table->string('adreca');
            $table->string('ciutat');
            $table->integer('codi_postal');
            $table->string('provincia');
            $table->integer('nombre_cotxes');
            $table->string('telefon');
            $table->string('correu_electronic');
            $table->date('data_creacio');
            $table->string('persona_contacte');
            $table->float('valoracio');
            $table->boolean('activa');
            $table->enum('tipus_empresa', ['local','regional','nacional','continental','internacional']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};
