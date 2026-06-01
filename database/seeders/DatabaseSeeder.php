<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criar usuário admin (idempotente, sem depender do Faker em --no-dev)
        User::updateOrCreate(
            ['email' => 'admin@pontosky.com'],
            [
                'name' => 'Administrador',
                'password' => bcrypt('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // Executar seeder da base de conhecimento do chatbot
        $this->call(ChatbotKnowledgeBaseSeeder::class);

        // User::factory(10)->create();
    }
}
