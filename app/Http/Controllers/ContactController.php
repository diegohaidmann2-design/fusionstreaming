<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\EmailSetting;
use App\Models\Lead;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class ContactController extends Controller
{
    public function index()
    {
        // Gerar captcha matemático simples
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $captcha_answer = $num1 + $num2;
        
        // Armazenar resposta na sessão
        session(['captcha_answer' => $captcha_answer]);

        return Inertia::render('Contato', [
            'seo' => [
                'title' => 'Contato IPTV - Teste Grátis Imediato | WhatsApp e Suporte IPTV Brasil',
                'description' => 'Entre em contato para solicitar teste IPTV grátis 6 horas! Suporte IPTV via WhatsApp, tire dúvidas sobre IPTV teste xciptv, assinaturas e instalação. Atendimento rápido!',
                'keywords' => 'contato iptv, teste iptv gratis, iptv teste imediato, iptv teste via email, whatsapp iptv, suporte iptv, teste iptv 6 horas, solicitar teste iptv, iptv brasil contato',
                'canonical' => url('/contato')
            ],
            'captcha' => [
                'question' => "$num1 + $num2 = ?",
                'num1' => $num1,
                'num2' => $num2
            ]
        ]);
    }

    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|regex:/^(\(?\d{2}\)?[\s-]?)?[9]?\d{4}[\s-]?\d{4}$/',
            'message' => 'required|string|max:2000',
            'captcha_answer' => 'required|integer',
        ], [
            'name.required' => 'O nome é obrigatório.',
            'name.max' => 'O nome não pode ter mais de 255 caracteres.',
            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'O e-mail deve ter um formato válido.',
            'email.max' => 'O e-mail não pode ter mais de 255 caracteres.',
            'phone.required' => 'O número de WhatsApp é obrigatório.',
            'phone.regex' => 'Por favor, insira um número de celular válido. Exemplo: (11) 91234-5678',
            'message.required' => 'A mensagem é obrigatória.',
            'message.max' => 'A mensagem não pode ter mais de 2000 caracteres.',
            'captcha_answer.required' => 'Por favor, resolva a operação matemática.',
            'captcha_answer.integer' => 'A resposta deve ser um número.',
        ]);

        // Verificar captcha
        $correct_answer = session('captcha_answer');
        if (!$correct_answer || $request->captcha_answer != $correct_answer) {
            return back()->withInput()->withErrors(['captcha_answer' => 'Resposta incorreta. Tente novamente.']);
        }

        // Limpar captcha da sessão após uso
        session()->forget('captcha_answer');

        try {
            // Buscar configurações de e-mail
            $emailSettings = EmailSetting::where('is_active', true)->first();
            
            if (!$emailSettings) {
                return back()->with('error', 'Configurações de e-mail não encontradas. Entre em contato pelo WhatsApp.');
            }

            $name = $request->name;
            $email = $request->email;
            $phone = $request->phone;
            $message = $request->message;
            $adminEmail = $emailSettings->admin_email;

            // Salvar contato no banco de dados
            Lead::create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'city' => 'Não informado', // Valor padrão
                'interest' => 'Contato Geral', // Valor padrão
                'message' => "Contato via formulário do site:\n\n" . $message,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'device_type' => $this->detectDevice($request->userAgent()),
                'state' => 'ES'
            ]);

            // Enviar e-mail de confirmação para o usuário
            $this->sendUserConfirmation($emailSettings, $name, $email);

            // Enviar e-mail de notificação para o administrador
            $this->sendAdminNotification($emailSettings, $name, $email, $phone, 'Contato Geral', $message, $adminEmail);

            return back()->with('success', '🎉 Sua mensagem foi enviada com sucesso! Nossa equipe entrará em contato em breve. Verifique seu e-mail para confirmação.');

        } catch (\Exception $e) {
            \Log::error('Erro ao enviar e-mail de contato: ' . $e->getMessage());
            $displayNumber = config('whatsapp.display_number');
            return back()->with('error', "Erro ao enviar mensagem. Tente novamente pelo WhatsApp: {$displayNumber}");
        }
    }

    private function sendUserConfirmation($emailSettings, $name, $email)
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
            $mail->setFrom($emailSettings->smtp_username, 'Fusion Streaming - Streaming Premium');
            $mail->addAddress($email, $name);

            // Conteúdo do e-mail
            $mail->isHTML(true);
            $mail->Subject = 'Confirmação de Recebimento - Fusion Streaming';
            
            $htmlContent = $this->getUserConfirmationTemplate($name);
            $mail->Body = $htmlContent;

            $mail->send();
            
        } catch (Exception $e) {
            throw new \Exception('Erro ao enviar e-mail de confirmação: ' . $e->getMessage());
        }
    }

    private function sendAdminNotification($emailSettings, $name, $email, $city, $interest, $message, $adminEmail)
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
            $mail->addAddress($adminEmail, 'Administrador Fusion Streaming');

            // Conteúdo do e-mail
            $mail->isHTML(true);
            $mail->Subject = 'Nova Mensagem do Site - Fusion Streaming';
            
            $htmlContent = $this->getAdminNotificationTemplate($name, $email, $city, $interest, $message);
            $mail->Body = $htmlContent;

            $mail->send();
            
        } catch (Exception $e) {
            throw new \Exception('Erro ao enviar notificação para admin: ' . $e->getMessage());
        }
    }

    private function getUserConfirmationTemplate($name)
    {
        $template = file_get_contents(resource_path('views/emails/fusion/user_confirmation_contact.html'));
        
        $replacements = [
            '{{name}}' => htmlspecialchars($name),
            '{{system_phone_display}}' => config('whatsapp.display_number'),
            '{{system_whatsapp_link}}' => 'https://wa.me/' . config('whatsapp.number')
        ];
        
        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }

    private function getUserConfirmationTemplateOLD($name)
    {
        return '
        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Confirmação de Recebimento - Ponto Sky</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; margin: 0; padding: 0; background-color: #f4f4f4; }
                .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 0; }
                .header { background: linear-gradient(135deg, #dc2626, #b91c1c); color: white; padding: 30px 20px; text-align: center; }
                .header h1 { margin: 0; font-size: 24px; font-weight: bold; }
                .header p { margin: 10px 0 0 0; opacity: 0.9; }
                .content { padding: 30px 20px; }
                .message-box { background-color: #f8fafc; border-left: 4px solid #dc2626; padding: 20px; margin: 20px 0; border-radius: 0 8px 8px 0; }
                .footer { background-color: #1f2937; color: white; padding: 20px; text-align: center; font-size: 14px; }
                .contact-info { background-color: #ecfdf5; padding: 15px; border-radius: 8px; margin: 20px 0; }
                .contact-info h3 { color: #059669; margin-top: 0; }
                .btn { background-color: #dc2626; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; display: inline-block; font-weight: bold; margin: 10px 0; }
                .highlight { color: #dc2626; font-weight: bold; }
                @media (max-width: 600px) {
                    .container { width: 100% !important; }
                    .content { padding: 20px 15px; }
                    .header { padding: 20px 15px; }
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>🛰️ Ponto Sky</h1>
                    <p>Aluguel de Pontos Sky na Grande Vitória</p>
                </div>
                
                <div class="content">
                    <h2>Olá, <span class="highlight">' . htmlspecialchars($name) . '</span>!</h2>
                    
                    <div class="message-box">
                        <p><strong>✅ Sua mensagem foi recebida com sucesso!</strong></p>
                        <p>Agradecemos pelo seu interesse nos nossos serviços. Nossa equipe entrará em contato em breve para esclarecer suas dúvidas e apresentar as melhores opções para você.</p>
                    </div>
                    
                    <h3>O que acontece agora?</h3>
                    <ul>
                        <li>📞 <strong>Contato Rápido:</strong> Em até 24 horas, nossa equipe entrará em contato</li>
                        <li>💡 <strong>Consultoria Gratuita:</strong> Vamos apresentar o melhor plano para você</li>
                        <li>🚀 <strong>Instalação Grátis:</strong> Agendamos a instalação em sua residência</li>
                        <li>📺 <strong>Entretenimento Garantido:</strong> Acesso imediato aos melhores canais</li>
                    </ul>
                    
                    <div class="contact-info">
                        <h3>📱 Precisa de atendimento imediato?</h3>
                        <p><strong>WhatsApp:</strong> (27) 98829-2633</p>
                        <p><strong>Horário:</strong> Segunda a Domingo, das 8h às 22h</p>
                        <a href="https://wa.me/5527988292633" class="btn">Falar no WhatsApp</a>
                    </div>
                    
                    <h3>🌟 Por que escolher a Ponto Sky?</h3>
                    <ul>
                        <li>✅ <strong>7 anos de experiência</strong> no mercado</li>
                        <li>✅ <strong>Melhor preço</strong> da Grande Vitória</li>
                        <li>✅ <strong>Sem cortes</strong> por falta de pagamento</li>
                        <li>✅ <strong>Suporte técnico</strong> dedicado</li>
                        <li>✅ <strong>Instalação gratuita</strong> na sua região</li>
                    </ul>
                </div>
                
                <div class="footer">
                    <p><strong>Ponto Sky - Aluguel de Pontos Sky</strong></p>
                    <p>Atendemos toda a Grande Vitória: Serra, Cariacica, Vila Velha e Vitória</p>
                    <p>© 2025 Ponto Sky. Todos os direitos reservados.</p>
                </div>
            </div>
        </body>
        </html>';
    }

    private function getAdminNotificationTemplate($name, $email, $city, $interest, $message)
    {
        $currentDate = date('d/m/Y H:i:s');
        $template = file_get_contents(resource_path('views/emails/fusion/admin_notification_contact.html'));
        
        $replacements = [
            '{{name}}' => htmlspecialchars($name),
            '{{email}}' => htmlspecialchars($email),
            '{{city}}' => htmlspecialchars($city),
            '{{interest}}' => htmlspecialchars($interest),
            '{{message}}' => nl2br(htmlspecialchars($message)),
            '{{current_date}}' => $currentDate
        ];
        
        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }

    private function getAdminNotificationTemplateOLD($name, $email, $city, $interest, $message)
    {
        $currentDate = date('d/m/Y H:i:s');
        
        return '
        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Nova Mensagem do Site - Ponto Sky</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; margin: 0; padding: 0; background-color: #f4f4f4; }
                .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; }
                .header { background: linear-gradient(135deg, #1f2937, #374151); color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .info-box { background-color: #eff6ff; border: 1px solid #dbeafe; padding: 15px; margin: 15px 0; border-radius: 8px; }
                .message-box { background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 20px; margin: 15px 0; border-radius: 8px; }
                .footer { background-color: #1f2937; color: white; padding: 15px; text-align: center; font-size: 14px; }
                .highlight { color: #dc2626; font-weight: bold; }
                .label { font-weight: bold; color: #374151; }
                .urgent { background-color: #fef2f2; border-color: #fecaca; color: #991b1b; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>🚨 Nova Mensagem do Site</h1>
                    <p>Sistema de Contato - Ponto Sky</p>
                </div>
                
                <div class="content">
                    <div class="info-box urgent">
                        <h3>⚡ Ação Necessária</h3>
                        <p>Um visitante enviou uma mensagem através do formulário de contato do site. Entre em contato o quanto antes para não perder este lead!</p>
                    </div>
                    
                    <h3>📋 Dados do Contato:</h3>
                    
                    <div class="info-box">
                        <p><span class="label">👤 Nome:</span> <span class="highlight">' . htmlspecialchars($name) . '</span></p>
                        <p><span class="label">📧 E-mail:</span> <span class="highlight">' . htmlspecialchars($email) . '</span></p>
                        <p><span class="label">📍 Cidade:</span> <span class="highlight">' . htmlspecialchars($city) . '</span></p>
                        <p><span class="label">💡 Interesse:</span> <span class="highlight">' . htmlspecialchars($interest) . '</span></p>
                        <p><span class="label">📅 Data/Hora:</span> ' . $currentDate . '</p>
                    </div>
                    
                    <h3>💬 Mensagem:</h3>
                    <div class="message-box">
                        <p>' . nl2br(htmlspecialchars($message)) . '</p>
                    </div>
                    
                    <div class="info-box">
                        <h4>📝 Próximos Passos Recomendados:</h4>
                        <ol>
                            <li><strong>Responder rapidamente</strong> - Preferencialmente em até 2 horas</li>
                            <li><strong>Verificar o interesse específico</strong> do cliente</li>
                            <li><strong>Apresentar os planos disponíveis</strong> e benefícios</li>
                            <li><strong>Agendar instalação</strong> se houver interesse</li>
                        </ol>
                    </div>
                    
                    <div class="info-box">
                        <h4>📞 Sugestão de Resposta:</h4>
                        <p><em>"Olá ' . htmlspecialchars($name) . '! Recebemos sua mensagem e ficamos felizes com seu interesse nos nossos serviços. Vamos conversar sobre a melhor opção para você?"</em></p>
                    </div>
                </div>
                
                <div class="footer">
                    <p><strong>Sistema Ponto Sky</strong> - Notificação Automática</p>
                    <p>Este e-mail foi gerado automaticamente pelo sistema do site.</p>
                </div>
            </div>
        </body>
        </html>';
    }

    private function detectDevice($userAgent)
    {
        if (preg_match('/Mobile|Android|iPhone|iPad/', $userAgent)) {
            if (preg_match('/iPad/', $userAgent)) {
                return 'tablet';
            }
            return 'mobile';
        }
        return 'desktop';
    }
}