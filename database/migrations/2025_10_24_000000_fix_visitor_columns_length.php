<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Corrige colunas que estouravam o limite (user-agents de bots longos)
     * e permite valores nulos quando o user-agent/referrer nao e enviado.
     */
    public function up(): void
    {
        Schema::table('visitors', function (Blueprint $table) {
            $table->text('user_agent')->nullable()->change();
            $table->text('referrer')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('visitors', function (Blueprint $table) {
            $table->string('user_agent')->change();
            $table->string('referrer')->nullable()->change();
        });
    }
};
