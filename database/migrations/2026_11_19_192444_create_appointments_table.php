<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // Usuário responsável pelo agendamento
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Dados do cliente
            $table->string('client_name');
            $table->string('client_phone')->nullable();
            $table->string('client_photo')->nullable();

            // Dados do compromisso
            $table->string('service');
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->text('description')->nullable();

            // Status do agendamento
            $table->enum('status', [
                'pendente',
                'confirmado',
                'concluido',
                'cancelado'
            ])->default('pendente');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
