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
        Schema::create('chatbot_knowledge_base', function (Blueprint $table) {
            $table->id();
            $table->string('question_pattern', 500)->index()->comment('Padrão da pergunta ou palavras-chave');
            $table->text('answer_text')->comment('Resposta oficial que o bot deve fornecer');
            $table->string('category', 100)->nullable()->index()->comment('Categoria para agrupar perguntas');
            $table->string('step_identifier', 50)->index()->comment('Identificador do passo (city, name, whatsapp, etc.)');
            $table->json('options')->nullable()->comment('Opções para perguntas de múltipla escolha');
            $table->boolean('is_active')->default(true)->index()->comment('Flag para ativar/desativar');
            $table->integer('display_order')->default(0)->comment('Ordem de exibição');
            $table->json('metadata')->nullable()->comment('Dados extras como validações, próximo passo, etc.');
            $table->timestamps();
            
            // Índices compostos para performance
            $table->index(['step_identifier', 'is_active']);
            $table->index(['category', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbot_knowledge_base');
    }
};
