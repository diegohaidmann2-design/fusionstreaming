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
        Schema::create('blog_subscribers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_post_id')->constrained('blog_posts')->onDelete('cascade');
            $table->string('whatsapp', 20);
            $table->string('email');
            $table->string('post_title'); // Para facilitar consultas
            $table->timestamps();
            
            // Evitar duplicatas para o mesmo post
            $table->unique(['blog_post_id', 'whatsapp']);
            $table->unique(['blog_post_id', 'email']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_subscribers');
    }
};
