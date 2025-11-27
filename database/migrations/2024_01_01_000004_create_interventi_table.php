<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('interventi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('famiglia_id')->constrained('famiglie')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users'); // Operatore
            $table->string('tipo_intervento'); // Sussidio, Visita, Colloquio
            $table->text('note')->nullable();
            $table->date('data_intervento');
            $table->decimal('costo', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interventi');
    }
};
