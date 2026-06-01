<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\EmailSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class ResellerController extends Controller
{
    /**
     * Processar formulário de candidato a revendedor
     */
    public function store(Request $request)
    {
        // Validação dos dados
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|min:10|max:20',
            'experience_level' => 'required|string|in:iniciante,basico,intermediario,avancado,expert',
            'robot_check' => 'required|accepted',
            'captcha_answer' => 'required|integer',
        ], [
            'name.required' => 'O nome é obrigatório.',
            'name.min' => 'O nome deve ter pelo menos 2 caracteres.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Por favor, informe um e-mail válido.',
            'phone.required' => 'O WhatsApp é obrigatório.',
            'phone.min' => 'Por favor, informe um número válido.',
            'experience_level.required' => 'Por favor, selecione seu nível de experiência.',
            'experience_level.in' => 'Nível de experiência inválido.',
            'robot_check.accepted' => 'Por favor, confirme que você não é um robô.',
            'captcha_answer.required' => 'Por favor, resolva a operação matemática.',
            'captcha_answer.integer' => 'A resposta deve ser um número.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Por favor, corrija os erros no formulário.');
        }

        // Verificar captcha
        $correct_answer = session('reseller_captcha_answer');
        if (!$correct_answer || $request->captcha_answer != $correct_answer) {
            return back()->withInput()->withErrors(['captcha_answer' => 'Resposta incorreta. Tente novamente.']);
        }

        // Limpar captcha da sessão após uso
        session()->forget('reseller_captcha_answer');

        try {
            // Limpar telefone (manter apenas números)
            $cleanPhone = preg_replace('/\D/', '', $request->phone);
            
            // Mapear nível de experiência para descrição legível
            $experienceLevels = [
                'iniciante' => 'Iniciante - Nunca trabalhei com IPTV',
                'basico' => 'Básico - Tenho conhecimento superficial',
                'intermediario' => 'Intermediário - Já vendi alguns produtos digitais',
                'avancado' => 'Avançado - Tenho experiência com IPTV',
                'expert' => 'Expert - Sou revendedor experiente'
            ];

            // Criar lead na tabela
            Lead::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $cleanPhone,
                'city' => 'Revendedor', // Identificar como revendedor
                'interest' => 'Quero ser revendedor',
                'message' => 'Candidato a revendedor - Experiência: ' . $experienceLevels[$request->experience_level],
                'experience_level' => $request->experience_level,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'device_type' => $this->detectDevice($request->userAgent()),
                'state' => 'novo'
            ]);

            // Buscar configurações de e-mail para notificações
            $emailSettings = EmailSetting::where('is_active', true)->first();
            
            if ($emailSettings) {
                try {
                    // Enviar e-mail de notificação para o administrador
                    $this->sendAdminNotification($emailSettings, $request, $experienceLevels[$request->experience_level]);
                    
                    // Enviar e-mail de confirmação para o usuário
                    $this->sendUserConfirmation($emailSettings, $request, $experienceLevels[$request->experience_level]);
                } catch (\Exception $e) {
                    Log::error('Erro ao enviar e-mails de revendedor: ' . $e->getMessage());
                }
            }

            return back()->with('success', 'Formulário enviado com sucesso! Nossa equipe entrará em contato em breve.');

        } catch (\Exception $e) {
            Log::error('Erro ao salvar lead de revendedor: ' . $e->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Erro interno. Tente novamente ou entre em contato conosco.');
        }
    }

    /**
     * Detectar tipo de dispositivo baseado no user agent
     */
    private function detectDevice($userAgent)
    {
        $userAgent = strtolower($userAgent);
        
        if (preg_match('/tablet|ipad|playbook|silk/i', $userAgent)) {
            return 'tablet';
        } elseif (preg_match('/mobile|iphone|ipod|android|blackberry|opera|mini|windows\sce|palm|smartphone|iemobile/i', $userAgent)) {
            return 'mobile';
        } else {
            return 'desktop';
        }
    }

    /**
     * Enviar email de notificação para admin sobre novo candidato a revendedor
     */
    private function sendAdminNotification($emailSettings, $request, $experienceDescription)
    {
        $mail = new PHPMailer(true);

        try {
            // Configurações do servidor
            $mail->isSMTP();
            $mail->Host = $emailSettings->smtp_host;
            $mail->SMTPAuth = true;
            $mail->Username = $emailSettings->smtp_username;
            $mail->Password = $emailSettings->smtp_password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $emailSettings->smtp_port;
            $mail->CharSet = 'UTF-8';

            // Remetente e destinatário
            $mail->setFrom($emailSettings->smtp_username, 'Sistema Fusion Streaming');
            $mail->addAddress($emailSettings->admin_email, 'Administrador Fusion Streaming');

            // Conteúdo do e-mail
            $mail->isHTML(true);
            $mail->Subject = 'Novo Candidato a Revendedor - Fusion Streaming';
            
            $htmlContent = $this->getAdminNotificationResellerTemplate($request, $experienceDescription);
            $mail->Body = $htmlContent;

            $mail->send();
            
        } catch (Exception $e) {
            throw new \Exception('Erro ao enviar notificação para admin: ' . $e->getMessage());
        }
    }

    /**
     * Enviar email de confirmação para usuário candidato a revendedor
     */
    private function sendUserConfirmation($emailSettings, $request, $experienceDescription)
    {
        $mail = new PHPMailer(true);

        try {
            // Configurações do servidor
            $mail->isSMTP();
            $mail->Host = $emailSettings->smtp_host;
            $mail->SMTPAuth = true;
            $mail->Username = $emailSettings->smtp_username;
            $mail->Password = $emailSettings->smtp_password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $emailSettings->smtp_port;
            $mail->CharSet = 'UTF-8';

            // Remetente e destinatário
            $mail->setFrom($emailSettings->smtp_username, 'Fusion Streaming - Parceiros');
            $mail->addAddress($request->email, $request->name);

            // Conteúdo do e-mail
            $mail->isHTML(true);
            $mail->Subject = 'Candidatura Recebida - Fusion Streaming';
            
            $htmlContent = $this->getUserConfirmationResellerTemplate($request, $experienceDescription);
            $mail->Body = $htmlContent;

            $mail->send();
            
        } catch (Exception $e) {
            throw new \Exception('Erro ao enviar confirmação para usuário: ' . $e->getMessage());
        }
    }

    /**
     * Template de notificação admin para candidato a revendedor
     */
    private function getAdminNotificationResellerTemplate($request, $experienceDescription)
    {
        $currentDate = date('d/m/Y H:i:s');
        $template = file_get_contents(resource_path('views/emails/fusion/admin_notification_reseller.html'));
        
        $cleanPhone = preg_replace('/\D/', '', $request->phone);
        $experienceClass = $this->getExperienceClass($request->experience_level);
        
        $replacements = [
            '{{name}}' => htmlspecialchars($request->name),
            '{{email}}' => htmlspecialchars($request->email),
            '{{phone}}' => htmlspecialchars($request->phone),
            '{{clean_phone}}' => $cleanPhone,
            '{{experience_level}}' => htmlspecialchars(ucfirst($request->experience_level)),
            '{{experience_description}}' => htmlspecialchars($experienceDescription),
            '{{experience_class}}' => $experienceClass,
            '{{current_date}}' => $currentDate
        ];
        
        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }

    /**
     * Template de confirmação para usuário candidato a revendedor
     */
    private function getUserConfirmationResellerTemplate($request, $experienceDescription)
    {
        $currentDate = date('d/m/Y H:i:s');
        $template = file_get_contents(resource_path('views/emails/fusion/user_confirmation_reseller.html'));
        
        $replacements = [
            '{{name}}' => htmlspecialchars($request->name),
            '{{email}}' => htmlspecialchars($request->email),
            '{{phone}}' => htmlspecialchars($request->phone),
            '{{experience_level}}' => htmlspecialchars($experienceDescription),
            '{{current_date}}' => $currentDate,
            '{{system_phone_display}}' => config('whatsapp.display_number'),
            '{{system_whatsapp_link}}' => 'https://wa.me/' . config('whatsapp.number') . '?text=' . urlencode("Olá! Acabei de enviar minha candidatura para ser revendedor da Fusion Streaming. Meu nome é " . $request->name . " e gostaria de conversar sobre a oportunidade.")
        ];
        
        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }

    /**
     * Determinar classe CSS baseada no nível de experiência
     */
    private function getExperienceClass($experienceLevel)
    {
        switch ($experienceLevel) {
            case 'expert':
            case 'avancado':
                return 'high';
            case 'intermediario':
                return 'medium';
            default:
                return 'low';
        }
    }
}