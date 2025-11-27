<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rioni', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('codice_zona')->index();
            // $table->geometry('confini')->nullable(); // Richiede estensione spaziale MySQL, commentato per compatibilità base, scommentare se disponibile
            $table->string('comune_id')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rioni');
    }
};
