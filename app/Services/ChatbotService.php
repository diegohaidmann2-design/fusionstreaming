<?php

namespace App\Services;

use App\Models\ChatbotKnowledgeBase;
use App\Models\ChatSession;

class ChatbotService
{
    /**
     * Obter pergunta para um step específico da base de conhecimento
     */
    public function getQuestionForStep($step)
    {
        $knowledge = ChatbotKnowledgeBase::where('is_active', true)
            ->where('step_identifier', $step)
            ->orderBy('display_order')
            ->orderBy('created_at')
            ->first();
            
        if (!$knowledge) {
            return $this->getFallbackQuestion($step);
        }
        
        return [
            'message' => $knowledge->answer_text,
            'options' => $knowledge->options ?? [],
            'type' => $knowledge->getInputType(),
            'next_step' => $knowledge->getNextStep(),
            'validation' => $knowledge->getValidationRules()
        ];
    }
    
    /**
     * Processar resposta do usuário e retornar próxima pergunta
     */
    public function processAnswer($step, $answer, $sessionId, $question = null)
    {
        // Salvar no histórico (IMUTÁVEL)
        $this->saveToHistory($sessionId, $step, $question, $answer);
        
        // Determinar próximo passo
        $nextStep = $this->determineNextStep($step, $answer);
        
        if ($nextStep === 'completed') {
            return $this->getCompletionResponse($sessionId);
        }
        
        // Retornar próxima pergunta
        $nextQuestion = $this->getQuestionForStep($nextStep);
        
        return [
            'message' => $nextQuestion['message'],
            'options' => $nextQuestion['options'],
            'step' => $nextStep,
            'type' => $nextQuestion['type'] ?? 'multiple_choice',
            'ended' => false
        ];
    }
    
    /**
     * Salvar resposta no histórico imutável
     */
    private function saveToHistory($sessionId, $step, $question, $answer)
    {
        $chatSession = ChatSession::where('session_id', $sessionId)->first();
        
        if ($chatSession) {
            $chatSession->addToConversationLog($step, $question, $answer);
            
            // Salvar dados específicos nos campos da tabela
            $this->updateSessionFields($chatSession, $step, $answer);
        }
    }
    
    /**
     * Atualizar campos específicos da sessão baseado no step
     */
    private function updateSessionFields($chatSession, $step, $answer)
    {
        $updateData = [];
        
        switch ($step) {
            // Campos para clientes
            case 'city':
                $updateData['city'] = $answer;
                break;
            case 'client_name':
            case 'name':
                $updateData['name'] = $answer;
                break;
            case 'client_whatsapp':
            case 'whatsapp':
                $updateData['whatsapp'] = preg_replace('/\D/', '', $answer);
                break;
            case 'client_experience':
            case 'iptv_experience':
                $updateData['had_sky'] = in_array($answer, ['Sim, já utilizei e gostei', 'Sim, mas não fiquei satisfeito', 'Utilizo TV a cabo/streaming tradicionais']);
                break;
            case 'client_interest':
            case 'contact_reason':
                $updateData['contact_reason'] = 'CLIENTE: ' . $answer;
                // Não marcar como completed aqui - será feito no getCompletionResponse
                break;
                
            // Campos para revendedores
            case 'reseller_name':
                $updateData['name'] = $answer;
                break;
            case 'reseller_whatsapp':
                $updateData['whatsapp'] = preg_replace('/\D/', '', $answer);
                break;
            case 'reseller_pricing':
                // Salvar escolha de crédito no contact_reason ou em um campo separado
                // Por enquanto vamos adicionar ao histórico apenas, pode ser usado depois
                break;
            case 'reseller_experience':
                $updateData['had_sky'] = true; // Considera como experiência prévia
                break;
            case 'reseller_interest':
                $updateData['contact_reason'] = 'REVENDEDOR: ' . $answer;
                // Não marcar como completed aqui - será feito no getCompletionResponse
                break;
        }
        
        if (!empty($updateData)) {
            $chatSession->update($updateData);
        }
    }
    
    /**
     * Determinar próximo passo baseado na base de conhecimento
     */
    private function determineNextStep($currentStep, $answer)
    {
        // Tratamento especial para a pergunta inicial user_type
        if ($currentStep === 'user_type') {
            if (strpos($answer, 'cliente') !== false) {
                return 'client_name'; // Fluxo para clientes (sem região)
            } elseif (strpos($answer, 'revendedor') !== false) {
                return 'reseller_name'; // Fluxo para revendedores (sem região)
            }
        }
        
        // Primeiro tentar buscar na base de conhecimento
        $knowledge = ChatbotKnowledgeBase::where('is_active', true)
            ->where('step_identifier', $currentStep)
            ->first();
            
        if ($knowledge && $knowledge->getNextStep()) {
            return $knowledge->getNextStep();
        }
        
        // Fallback para sequência padrão
        return $this->getDefaultNextStep($currentStep);
    }
    
    /**
     * Sequência padrão de passos (fallback)
     */
    private function getDefaultNextStep($currentStep)
    {
        $sequence = [
            'city' => 'name',
            'name' => 'whatsapp', 
            'whatsapp' => 'iptv_experience',
            'iptv_experience' => 'contact_reason',
            'contact_reason' => 'completed'
        ];
        
        return $sequence[$currentStep] ?? 'completed';
    }
    
    /**
     * Pergunta de fallback quando não encontra na base de conhecimento
     */
    private function getFallbackQuestion($step)
    {
        $fallbacks = [
            'city' => [
                'message' => '🗺️ <strong>Em qual região do Brasil você está?</strong>',
                'options' => ['Região Norte', 'Região Nordeste', 'Região Centro-Oeste', 'Região Sudeste', 'Região Sul'],
                'type' => 'multiple_choice'
            ],
            'name' => [
                'message' => '✨ Excelente! Agora me diga seu nome para personalizar seu atendimento:',
                'options' => [],
                'type' => 'text'
            ],
            'whatsapp' => [
                'message' => '📱 Prazer em conhecê-lo! Preciso do seu WhatsApp para enviar informações:',
                'options' => [],
                'type' => 'text'
            ],
            'iptv_experience' => [
                'message' => '📺 Perfeito! Você já utilizou serviços de streaming/IPTV antes?',
                'options' => ['Sim, já utilizei', 'Não, seria minha primeira vez', 'Utilizo atualmente outro serviço'],
                'type' => 'multiple_choice'
            ],
            'contact_reason' => [
                'message' => '🎯 Qual é o seu principal interesse na Fusion Streaming?',
                'options' => ['Filmes e Séries', 'Esportes ao vivo', 'Canais Premium (PPV)', 'Plano completo', 'Informações sobre preços'],
                'type' => 'multiple_choice'
            ]
        ];
        
        return $fallbacks[$step] ?? [
            'message' => 'Desculpe, ocorreu um erro. Tente novamente.',
            'options' => [],
            'type' => 'text'
        ];
    }
    
    /**
     * Resposta de finalização do chat
     */
    private function getCompletionResponse($sessionId)
    {
        $chatSession = ChatSession::where('session_id', $sessionId)->first();
        
        if ($chatSession && !$chatSession->completed) {
            // Marcar como completado
            $chatSession->update(['completed' => true]);
            
            // Criar lead a partir da sessão
            $chatSession->createLead();
        }
        
        // Verificar se é um revendedor baseado no contact_reason
        $isReseller = $chatSession && $chatSession->contact_reason && 
                     str_contains($chatSession->contact_reason, 'REVENDEDOR:');
        
        if ($isReseller) {
            // Mensagem específica para revendedores com links dos servidores
            $message = '🎉 <strong>Obrigado pelo seu interesse em ser revendedor!</strong><br><br>' .
                      'Em breve entraremos em contato pelo WhatsApp informado para ' .
                      'explicar todos os detalhes da parceria.<br><br>' .
                      '🚀 <strong>Quer adiantar o processo?</strong><br>' .
                      'Já se cadastre no servidor da sua preferência e comece hoje mesmo!<br><br>' .
                      
                      '🔥 <strong>Servidor Fusion</strong> - Premium Experience<br>' .
                      '+1700 canais em FullHD<br>' .
                      '<a href="https://sistema.ftspanel.vip/#/rs/OALyyQGL4w/x2YD03kLQP" target="_blank" style="color: #dc2626; font-weight: bold;">👉 Cadastrar no Fusion</a><br><br>' .
                      
                      '💰 <strong>Servidor SlimTV</strong> - Melhor Custo<br>' .
                      'Melhor preço no crédito - Margem maximizada<br>' .
                      '<a href="https://q.slimtv.in/#/rs/V4D34k9Waq/OALyeJlL4w" target="_blank" style="color: #2563eb; font-weight: bold;">👉 Cadastrar no SlimTV</a><br><br>' .
                      
                      '⚡ Nossa equipe oferecerá suporte completo e treinamento personalizado!';
        } else {
            // Mensagem padrão para clientes
            $message = '🎉 <strong>Obrigado pelo seu interesse!</strong><br><br>' .
                      'Em breve entraremos em contato pelo WhatsApp informado para ' .
                      'apresentar nossas opções personalizadas.<br><br>' .
                      '⚡ Nossa equipe está pronta para oferecer o melhor plano para você!';
        }
        
        return [
            'message' => $message,
            'options' => [],
            'step' => 'completed',
            'ended' => true,
            'redirect_to_home' => false
        ];
    }
    
    /**
     * Validar resposta do usuário
     */
    public function validateAnswer($step, $answer)
    {
        $knowledge = ChatbotKnowledgeBase::where('is_active', true)
            ->where('step_identifier', $step)
            ->first();
            
        if ($knowledge) {
            // Validar contra opções disponíveis para multiple choice
            if ($knowledge->getInputType() === 'multiple_choice' && !empty($knowledge->options)) {
                if (!in_array($answer, $knowledge->options)) {
                    return ['valid' => false, 'message' => 'Por favor, selecione uma das opções disponíveis.'];
                }
            }
            
            // Validações de metadata
            if ($knowledge->hasValidation()) {
                $rules = $knowledge->getValidationRules();
                
                if (isset($rules['required']) && $rules['required'] && empty(trim($answer))) {
                    return ['valid' => false, 'message' => 'Este campo é obrigatório.'];
                }
                
                if (isset($rules['min_length']) && strlen($answer) < $rules['min_length']) {
                    return ['valid' => false, 'message' => "Mínimo de {$rules['min_length']} caracteres."];
                }
                
                if (isset($rules['max_length']) && strlen($answer) > $rules['max_length']) {
                    return ['valid' => false, 'message' => "Máximo de {$rules['max_length']} caracteres."];
                }
                
                if (isset($rules['pattern']) && !preg_match($rules['pattern'], preg_replace('/\D/', '', $answer))) {
                    return ['valid' => false, 'message' => $rules['message'] ?? 'Formato inválido.'];
                }
            }
        }
        
        // Validações específicas por step (fallback)
        return $this->validateStepAnswer($step, $answer);
    }
    
    /**
     * Validações específicas por step (fallback)
     */
    private function validateStepAnswer($step, $answer)
    {
        switch ($step) {
            // WhatsApp steps
            case 'whatsapp':
            case 'client_whatsapp':
            case 'reseller_whatsapp':
                $cleanPhone = preg_replace('/\D/', '', $answer);
                if (!preg_match('/^\d{10,11}$/', $cleanPhone)) {
                    return ['valid' => false, 'message' => 'Por favor, informe um número de WhatsApp válido com DDD (ex: 11987654321).'];
                }
                break;
                
            // Name steps
            case 'name':
            case 'client_name':
            case 'reseller_name':
                if (strlen(trim($answer)) < 2) {
                    return ['valid' => false, 'message' => 'Por favor, informe um nome válido.'];
                }
                break;
                
            // City step (fallback apenas)
            case 'city':
                $validRegions = ['Região Norte', 'Região Nordeste', 'Região Centro-Oeste', 'Região Sudeste', 'Região Sul'];
                if (!in_array($answer, $validRegions)) {
                    return ['valid' => false, 'message' => 'Por favor, selecione uma das regiões listadas.'];
                }
                break;
        }
        
        return ['valid' => true, 'message' => ''];
    }
}