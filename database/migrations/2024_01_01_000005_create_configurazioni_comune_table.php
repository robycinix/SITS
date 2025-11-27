<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('configurazioni_comune', function (Blueprint $table) {
            $table->id();
            $table->string('comune_id')->index();
            $table->string('chiave');
            $table->text('valore'); // JSON o stringa
            $table->string('tipo')->default('string'); // string, int, boolean, json
            $table->timestamps();
            $table->unique(['comune_id', 'chiave']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configurazioni_comune');
    }
};
