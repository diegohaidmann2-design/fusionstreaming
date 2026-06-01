<?php

namespace App\Http\Controllers;

use App\Models\ChatSession;
use App\Models\Lead;
use App\Models\EmailSetting;
use App\Services\ChatbotService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

class ChatController extends Controller
{
    protected $chatbotService;
    
    public function __construct(ChatbotService $chatbotService)
    {
        $this->chatbotService = $chatbotService;
    }

    public function index()
    {
        return Inertia::render('Chat/Index');
    }

    public function startSession(Request $request)
    {
        $sessionId = Str::uuid();
        
        $chatSession = ChatSession::create([
            'session_id' => $sessionId,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'conversation_log' => [],
            'completed' => false
        ]);

        // Usar novo serviço para obter primeira pergunta
        $firstQuestion = $this->chatbotService->getQuestionForStep('user_type');
        
        return response()->json([
            'session_id' => $sessionId,
            'message' => $firstQuestion['message'],
            'step' => 'user_type',
            'options' => $firstQuestion['options'],
            'type' => $firstQuestion['type'] ?? 'multiple_choice'
        ]);
    }

    public function submitAnswer(Request $request)
    {
        try {
            $request->validate([
                'session_id' => 'required|string',
                'step' => 'required|string', 
                'answer' => 'required',
                'question' => 'nullable|string',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['error' => 'Dados inválidos', 'details' => $e->errors()], 422);
        }

        $chatSession = ChatSession::where('session_id', $request->session_id)->first();
        
        if (!$chatSession) {
            return response()->json(['error' => 'Sessão não encontrada'], 404);
        }

        // Validar resposta usando o novo serviço
        $validation = $this->chatbotService->validateAnswer($request->step, $request->answer);
        if (!$validation['valid']) {
            return response()->json([
                'error' => 'Validação falhou',
                'message' => $validation['message']
            ], 422);
        }

        // Processar resposta usando o novo serviço
        $response = $this->chatbotService->processAnswer(
            $request->step,
            $request->answer, 
            $request->session_id,
            $request->question
        );
        
        // Se o chat terminou, enviar e-mail e configurar WhatsApp
        if ($response['ended'] ?? false) {
            $chatSession = ChatSession::where('session_id', $request->session_id)->first();
            
            if ($chatSession && $chatSession->completed) {
                // Enviar e-mail de notificação sobre o novo lead (admin)
                $this->sendNotificationEmail($chatSession);
                
                // Enviar e-mail de confirmação para o usuário
                $this->sendUserConfirmationEmail($chatSession);
                
                // Configurar URL do WhatsApp
                $whatsappNumber = config('whatsapp.number');
                $message = urlencode("Olá! Vim através do site da Fusion Streaming. Meu nome é {$chatSession->name} e gostaria de mais informações sobre: {$chatSession->contact_reason}");
                $response['whatsapp_url'] = "https://wa.me/{$whatsappNumber}?text={$message}";
            }
        }
        
        return response()->json($response);
    }

    public function getSession(Request $request, $sessionId)
    {
        $chatSession = ChatSession::where('session_id', $sessionId)->first();
        
        if (!$chatSession) {
            return response()->json(['error' => 'Sessão não encontrada'], 404);
        }

        return response()->json($chatSession);
    }

    // MÉTODO REMOVIDO - AGORA USANDO ChatbotService
    // A lógica de próximo passo foi movida para o serviço e 
    // é controlada pela base de conhecimento configurável

    /**
     * Enviar e-mail de notificação sobre novo lead usando PHPMailer
     */
    private function sendNotificationEmail($chatSession)
    {
        try {
            $emailSetting = EmailSetting::getActiveConfig();
            
            if (!$emailSetting) {
                return false;
            }

            // Criar instância PHPMailer
            $mail = new PHPMailer(true);

            // Preparar dados do lead
            $leadData = [
                'nome' => $chatSession->name ?? 'Não informado',
                'telefone' => $chatSession->whatsapp ?? 'Não informado',
                'cidade' => $chatSession->city ?? 'Não informado',
                'interesse' => 'Serviços Fusion Streaming',
                'historico_sky' => $chatSession->had_sky ? 'Sim' : 'Não',
                'mensagem' => $chatSession->contact_reason ?? 'Não informado',
                'device' => $this->getDeviceType($chatSession->user_agent ?? ''),
            ];

            // Configurar PHPMailer
            $mail->isSMTP();
            $mail->Host = $emailSetting->smtp_host;
            $mail->SMTPAuth = true;
            $mail->Username = $emailSetting->smtp_username;
            $mail->Password = $emailSetting->smtp_password;
            $mail->Port = $emailSetting->smtp_port;
            
            // Configurar codificação UTF-8
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';
            
            if ($emailSetting->smtp_encryption === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($emailSetting->smtp_encryption === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            }

            // Configurar destinatário e remetente
            $adminEmail = $emailSetting->admin_email ?? env('ADMIN_EMAIL', 'admin@fusionstreaming.com');
            $mail->setFrom($emailSetting->from_email, $emailSetting->from_name);
            $mail->addAddress($adminEmail);

            // Configurar assunto e conteúdo
            $priority = $this->determinePriority($chatSession->contact_reason ?? '');
            $priorityText = $priority === 'high' ? '[ALTA PRIORIDADE]' : ($priority === 'medium' ? '[MÉDIA PRIORIDADE]' : '[BAIXA PRIORIDADE]');
            
            $mail->Subject = "🚨 {$priorityText} Novo Lead - Chat Quiz Fusion Streaming";
            $mail->isHTML(true);
            
            $mail->Body = $this->getAdminNotificationChatTemplate($leadData, $priority);

            // Enviar e-mail
            $mail->send();
            return true;

        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Determinar prioridade do lead baseado no motivo do contato
     */
    private function determinePriority($contactReason)
    {
        $highPriority = ['Plano completo', 'Informações sobre preços'];
        $mediumPriority = ['Filmes e Séries', 'Esportes ao vivo', 'Canais Premium (PPV)'];
        
        if (in_array($contactReason, $highPriority)) {
            return 'high';
        } elseif (in_array($contactReason, $mediumPriority)) {
            return 'medium';
        }
        
        return 'low';
    }

    /**
     * Detectar tipo de dispositivo baseado no User Agent
     */
    private function getDeviceType($userAgent)
    {
        if (preg_match('/mobile|android|iphone/i', $userAgent)) {
            return 'mobile';
        } elseif (preg_match('/tablet|ipad/i', $userAgent)) {
            return 'tablet';
        }
        
        return 'desktop';
    }

    /**
     * Template de notificação admin para chat
     */
    private function getAdminNotificationChatTemplate($leadData, $priority)
    {
        $priorityColor = $priority === 'high' ? '#dc2626' : ($priority === 'medium' ? '#d97706' : '#059669');
        $priorityText = $priority === 'high' ? 'ALTA PRIORIDADE' : ($priority === 'medium' ? 'MÉDIA PRIORIDADE' : 'BAIXA PRIORIDADE');
        
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .header { background: linear-gradient(135deg, #dc2626, #b91c1c); color: white; padding: 20px; text-align: center; }
                .priority { background: {$priorityColor}; color: white; padding: 8px 16px; border-radius: 4px; display: inline-block; margin: 10px 0; }
                .content { padding: 20px; }
                .data-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                .data-table th, .data-table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                .data-table th { background-color: #f8f9fa; font-weight: bold; }
                .footer { background: #f8f9fa; padding: 15px; text-align: center; color: #666; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>🚨 Novo Lead - Chat Quiz</h1>
                <div class='priority'>{$priorityText}</div>
            </div>
            
            <div class='content'>
                <p><strong>Um novo lead foi capturado através do chat quiz do site!</strong></p>
                
                <table class='data-table'>
                    <tr><th>👤 Nome</th><td>{$leadData['nome']}</td></tr>
                    <tr><th>📱 WhatsApp</th><td>{$leadData['telefone']}</td></tr>
                    <tr><th>🏙️ Cidade</th><td>{$leadData['cidade']}</td></tr>
                    <tr><th>🎯 Interesse</th><td>{$leadData['mensagem']}</td></tr>
                    <tr><th>📺 Histórico Sky</th><td>{$leadData['historico_sky']}</td></tr>
                    <tr><th>📱 Dispositivo</th><td>" . ucfirst($leadData['device']) . "</td></tr>
                    <tr><th>⏰ Data/Hora</th><td>" . date('d/m/Y H:i:s') . "</td></tr>
                </table>
                
                <p><strong>⚡ Ação Recomendada:</strong></p>
                <ul>
                    <li>Entre em contato via WhatsApp: <strong>{$leadData['telefone']}</strong></li>
                    <li>Responda dentro de 24 horas para maximizar conversão</li>
                    <li>Personalize a abordagem baseada no interesse demonstrado</li>
                </ul>
            </div>
            
            <div class='footer'>
                <p>Sistema de Notificações Automáticas - Fusion Streaming<br>
                <small>Este e-mail foi gerado automaticamente pelo chat quiz do site</small></p>
            </div>
        </body>
        </html>";
    }

    /**
     * Enviar e-mail de confirmação para o usuário após completar o chat
     */
    private function sendUserConfirmationEmail($chatSession)
    {
        try {
            $emailSetting = EmailSetting::getActiveConfig();
            
            if (!$emailSetting || !$chatSession->email) {
                return false;
            }

            // Criar instância PHPMailer
            $mail = new PHPMailer(true);

            // Configurar PHPMailer
            $mail->isSMTP();
            $mail->Host = $emailSetting->smtp_host;
            $mail->SMTPAuth = true;
            $mail->Username = $emailSetting->smtp_username;
            $mail->Password = $emailSetting->smtp_password;
            $mail->Port = $emailSetting->smtp_port;
            
            // Configurar codificação UTF-8
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';
            
            if ($emailSetting->smtp_encryption === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($emailSetting->smtp_encryption === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            }

            // Configurar destinatário e remetente
            $mail->setFrom($emailSetting->from_email, $emailSetting->from_name);
            $mail->addAddress($chatSession->email, $chatSession->name);

            // Configurar assunto e conteúdo
            $mail->Subject = "Obrigado pelo Interesse - Fusion Streaming";
            $mail->isHTML(true);
            
            $mail->Body = $this->getUserConfirmationChatTemplate($chatSession);

            // Enviar e-mail
            $mail->send();
            return true;

        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Template de confirmação para usuário do chat
     */
    private function getUserConfirmationChatTemplate($chatSession)
    {
        $template = file_get_contents(resource_path('views/emails/fusion/user_confirmation_chat.html'));
        
        $replacements = [
            '{{name}}' => htmlspecialchars($chatSession->name ?? 'Cliente'),
            '{{interest}}' => htmlspecialchars($chatSession->contact_reason ?? 'Serviços Fusion Streaming'),
            '{{city}}' => htmlspecialchars($chatSession->city ?? 'Não informado'),
            '{{phone}}' => htmlspecialchars($chatSession->whatsapp ?? 'Não informado'),
            '{{system_phone_display}}' => config('whatsapp.display_number'),
            '{{system_whatsapp_link}}' => 'https://wa.me/' . config('whatsapp.number') . '?text=' . urlencode("Olá! Acabei de completar o quiz no site da Fusion Streaming. Meu nome é " . ($chatSession->name ?? 'Cliente') . " e gostaria de mais informações sobre: " . ($chatSession->contact_reason ?? 'Serviços Fusion Streaming'))
        ];
        
        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }
}