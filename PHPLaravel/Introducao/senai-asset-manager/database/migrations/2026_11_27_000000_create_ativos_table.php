<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Cria a tabela básica de ativos industriais. */
    public function up(): void
    {
        Schema::create('ativos', function (Blueprint $table): void {
            $table->id();
            $table->string('codigo_patrimonio')->unique();
            $table->string('nome');
            $table->string('setor');
            $table->string('status')->default('OPERACIONAL');
            $table->string('tensao_operacao')->nullable();
            $table->unsignedInteger('horas_trabalhadas')->default(0);
            $table->timestamps();
        });
    }

    /** Remove a tabela de ativos. */
    public function down(): void
    {
        Schema::dropIfExists('ativos');
    }
};
