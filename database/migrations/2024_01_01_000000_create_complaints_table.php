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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('protocol')->unique(); // Protocolo único da reclamação
            $table->string('name'); // Nome do cidadão
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('cpf', 14)->nullable();
            $table->enum('type', ['reclamacao', 'sugestao', 'elogio', 'denuncia'])->default('reclamacao');
            $table->string('subject'); // Assunto
            $table->text('description'); // Descrição detalhada
            $table->enum('status', ['pendente', 'em_analise', 'respondida', 'arquivada'])->default('pendente');
            $table->text('response')->nullable(); // Resposta da ouvidoria
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            $table->index('protocol');
            $table->index('email');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
