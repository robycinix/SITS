<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('componenti_famiglia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('famiglia_id')->constrained('famiglie')->onDelete('cascade');
            $table->string('nome');
            $table->string('cognome');
            $table->string('codice_fiscale')->unique();
            $table->date('data_nascita');
            $table->string('relazione_parentela'); // Capofamiglia, Coniuge, Figlio
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('componenti_famiglia');
    }
};
