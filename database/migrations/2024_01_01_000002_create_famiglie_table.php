<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('famiglie', function (Blueprint $table) {
            $table->id();
            $table->string('codice_famiglia')->unique();
            $table->string('cognome_riferimento');
            $table->foreignId('rione_id')->constrained('rioni')->onDelete('cascade');
            $table->string('indirizzo');
            $table->integer('isee_corrente')->nullable();
            $table->string('stato_sociale')->default('attivo'); // attivo, assistito, storico
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('famiglie');
    }
};
