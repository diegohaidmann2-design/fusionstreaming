<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->unique();
            $table->string('city')->nullable();
            $table->string('name')->nullable();
            $table->string('whatsapp')->nullable();
            $table->boolean('had_sky')->nullable();
            $table->string('contact_reason')->nullable();
            $table->boolean('completed')->default(false);
            $table->json('conversation_log')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('chat_sessions');
    }
};