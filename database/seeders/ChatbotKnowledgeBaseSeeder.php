<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChatbotKnowledgeBaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questions = [
            // 1. PERGUNTA INICIAL - Definir tipo de usuário
            [
                'question_pattern' => 'user_type',
                'answer_text' => '👋 <strong>Bem-vindo à Fusion Streaming!</strong><br><br>Para oferecer o melhor atendimento, preciso saber qual é o seu objetivo:',
                'category' => 'initial',
                'step_identifier' => 'user_type',
                'options' => [
                    'Quero ser cliente (assinar serviços)',
                    'Quero ser revendedor (trabalhar conosco)'
                ],
                'is_active' => true,
                'display_order' => 1,
                'metadata' => [
                    'input_type' => 'multiple_choice',
                    'next_step' => 'conditional', // será determinado pela resposta
                    'validation' => [
                        'required' => true
                    ]
                ]
            ],

            // === FLUXO PARA CLIENTES ===
            
            // 2A. Nome (Clientes)
            [
                'question_pattern' => 'client_name',
                'answer_text' => '✨ <strong>Ótimo!</strong> Agora me diga seu nome para personalizar seu atendimento:',
                'category' => 'client',
                'step_identifier' => 'client_name',
                'options' => [],
                'is_active' => true,
                'display_order' => 2,
                'metadata' => [
                    'input_type' => 'text',
                    'next_step' => 'client_whatsapp',
                    'validation' => [
                        'required' => true,
                        'min_length' => 2
                    ]
                ]
            ],

            // 3A. WhatsApp (Clientes)
            [
                'question_pattern' => 'client_whatsapp',
                'answer_text' => '📱 <strong>Prazer em conhecê-lo!</strong><br><br>Preciso do seu WhatsApp para enviar informações detalhadas dos nossos planos:',
                'category' => 'client',
                'step_identifier' => 'client_whatsapp',
                'options' => [],
                'is_active' => true,
                'display_order' => 3,
                'metadata' => [
                    'input_type' => 'text',
                    'next_step' => 'client_experience',
                    'validation' => [
                        'required' => true,
                        'pattern' => '/^\d{10,11}$/',
                        'message' => 'Por favor, informe um WhatsApp válido com DDD (ex: 11987654321)'
                    ]
                ]
            ],

            // 4A. Experiência com IPTV (Clientes)
            [
                'question_pattern' => 'client_experience',
                'answer_text' => '📺 <strong>Entendi!</strong> Você já utilizou serviços de streaming/IPTV antes?',
                'category' => 'client',
                'step_identifier' => 'client_experience',
                'options' => [
                    'Sim, já utilizei e gostei',
                    'Sim, mas não fiquei satisfeito',
                    'Não, seria minha primeira vez',
                    'Utilizo TV a cabo/streaming tradicionais'
                ],
                'is_active' => true,
                'display_order' => 4,
                'metadata' => [
                    'input_type' => 'multiple_choice',
                    'next_step' => 'client_interest',
                    'validation' => [
                        'required' => true
                    ]
                ]
            ],

            // 5A. Interesse Principal (Clientes)
            [
                'question_pattern' => 'client_interest',
                'answer_text' => '🎯 <strong>Perfeito!</strong> Qual é o seu principal interesse na Fusion Streaming?',
                'category' => 'client',
                'step_identifier' => 'client_interest',
                'options' => [
                    'Filmes e Séries em HD/4K',
                    'Esportes ao vivo (Futebol, UFC, etc)',
                    'Canais Premium e PPV',
                    'Pacote completo (tudo incluído)',
                    'Quero conhecer os preços primeiro'
                ],
                'is_active' => true,
                'display_order' => 5,
                'metadata' => [
                    'input_type' => 'multiple_choice',
                    'next_step' => 'completed',
                    'validation' => [
                        'required' => true
                    ]
                ]
            ],

            // === FLUXO PARA REVENDEDORES ===

            // 2B. Nome (Revendedores)
            [
                'question_pattern' => 'reseller_name',
                'answer_text' => '🤝 <strong>Excelente!</strong> Agora me diga seu nome para iniciarmos nossa parceria:',
                'category' => 'reseller',
                'step_identifier' => 'reseller_name',
                'options' => [],
                'is_active' => true,
                'display_order' => 6,
                'metadata' => [
                    'input_type' => 'text',
                    'next_step' => 'reseller_whatsapp',
                    'validation' => [
                        'required' => true,
                        'min_length' => 2
                    ]
                ]
            ],

            // 3B. WhatsApp (Revendedores)
            [
                'question_pattern' => 'reseller_whatsapp',
                'answer_text' => '📱 <strong>Prazer, futuro parceiro!</strong><br><br>Preciso do seu WhatsApp para enviar informações sobre comissões e material de vendas:',
                'category' => 'reseller',
                'step_identifier' => 'reseller_whatsapp',
                'options' => [],
                'is_active' => true,
                'display_order' => 7,
                'metadata' => [
                    'input_type' => 'text',
                    'next_step' => 'reseller_pricing',
                    'validation' => [
                        'required' => true,
                        'pattern' => '/^\d{10,11}$/',
                        'message' => 'Por favor, informe um WhatsApp válido com DDD (ex: 11987654321)'
                    ]
                ]
            ],

            // 4B. Valores de Crédito (Revendedores)
            [
                'question_pattern' => 'reseller_pricing',
                'answer_text' => '💰 <strong>Conheça nossos valores de crédito para revenda:</strong><br><br>' .
                                 '📦 <strong>10 créditos</strong> - R$ 12,00/cada = <strong>Total: R$ 120,00</strong><br>' .
                                 '📦 <strong>20 créditos</strong> - R$ 10,00/cada = <strong>Total: R$ 200,00</strong><br>' .
                                 '📦 <strong>50 créditos</strong> - R$ 9,00/cada = <strong>Total: R$ 450,00</strong><br><br>' .
                                 'Com qual quantidade você gostaria de começar?',
                'category' => 'reseller',
                'step_identifier' => 'reseller_pricing',
                'options' => [
                    'Quero começar com 10 créditos (R$ 120,00)',
                    'Quero começar com 20 créditos (R$ 200,00)',
                    'Quero começar com 50 créditos (R$ 450,00)',
                    'Ainda estou decidindo'
                ],
                'is_active' => true,
                'display_order' => 8,
                'metadata' => [
                    'input_type' => 'multiple_choice',
                    'next_step' => 'reseller_experience',
                    'validation' => [
                        'required' => true
                    ]
                ]
            ],

            // 5B. Experiência com Vendas (Revendedores)
            [
                'question_pattern' => 'reseller_experience',
                'answer_text' => '💪 <strong>Ótimo!</strong> Você já tem experiência com vendas ou revenda de produtos/serviços?',
                'category' => 'reseller',
                'step_identifier' => 'reseller_experience',
                'options' => [
                    'Sim, sou vendedor experiente',
                    'Sim, já revendi outros produtos',
                    'Pouca experiência, mas tenho interesse',
                    'Não tenho experiência, quero aprender',
                    'Tenho rede de contatos para indicar'
                ],
                'is_active' => true,
                'display_order' => 9,
                'metadata' => [
                    'input_type' => 'multiple_choice',
                    'next_step' => 'reseller_interest',
                    'validation' => [
                        'required' => true
                    ]
                ]
            ],

            // 6B. Interesse/Expectativa (Revendedores)
            [
                'question_pattern' => 'reseller_interest',
                'answer_text' => '🎯 <strong>Perfeito!</strong> Qual é sua principal expectativa como revendedor Fusion?',
                'category' => 'reseller',
                'step_identifier' => 'reseller_interest',
                'options' => [
                    'Renda extra vendendo para amigos/família',
                    'Negócio principal com alta lucratividade',
                    'Expandir meu portfólio de produtos',
                    'Trabalhar com produto de qualidade',
                    'Quero conhecer as comissões primeiro'
                ],
                'is_active' => true,
                'display_order' => 10,
                'metadata' => [
                    'input_type' => 'multiple_choice',
                    'next_step' => 'completed',
                    'validation' => [
                        'required' => true
                    ]
                ]
            ]
        ];

        // Inserir todas as perguntas
        foreach ($questions as $question) {
            // Adicionar timestamps
            $question['created_at'] = now();
            $question['updated_at'] = now();
            
            // Converter arrays para JSON
            $question['options'] = json_encode($question['options']);
            $question['metadata'] = json_encode($question['metadata']);
            
            DB::table('chatbot_knowledge_base')->insert($question);
        }
    }
}
