<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

class EmailSettingController extends Controller
{
    public function index()
    {
        $setting = EmailSetting::getActiveConfig();
        
        return Inertia::render('Admin/EmailSettings', [
            'setting' => $setting
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'smtp_host' => 'required|string|max:255',
            'smtp_port' => 'required|integer|min:1|max:65535',
            'smtp_username' => 'required|string|max:255',
            'smtp_password' => 'required|string|max:255',
            'smtp_encryption' => 'required|in:tls,ssl',
            'from_email' => 'required|email|max:255',
            'from_name' => 'required|string|max:255',
            'admin_email' => 'required|email|max:255',
            'use_gmail' => 'boolean'
        ], [
            'smtp_host.required' => 'O host SMTP é obrigatório',
            'smtp_port.required' => 'A porta SMTP é obrigatória',
            'smtp_port.integer' => 'A porta deve ser um número válido',
            'smtp_username.required' => 'O usuário SMTP é obrigatório',
            'smtp_password.required' => 'A senha SMTP é obrigatória',
            'smtp_encryption.required' => 'O tipo de criptografia é obrigatório',
            'smtp_encryption.in' => 'A criptografia deve ser TLS ou SSL',
            'from_email.required' => 'O e-mail remetente é obrigatório',
            'from_email.email' => 'O e-mail remetente deve ser um e-mail válido',
            'from_name.required' => 'O nome do remetente é obrigatório',
            'admin_email.required' => 'O e-mail do administrador é obrigatório',
            'admin_email.email' => 'O e-mail do administrador deve ser um endereço válido'
        ]);

        try {
            // Desativa configurações anteriores
            EmailSetting::query()->update(['is_active' => false]);

            // Cria nova configuração ativa
            EmailSetting::create([
                'smtp_host' => $request->smtp_host,
                'smtp_port' => $request->smtp_port,
                'smtp_username' => $request->smtp_username,
                'smtp_password' => $request->smtp_password,
                'smtp_encryption' => $request->smtp_encryption,
                'from_email' => $request->from_email,
                'from_name' => $request->from_name,
                'admin_email' => $request->admin_email,
                'use_gmail' => $request->boolean('use_gmail'),
                'is_active' => true
            ]);

            return back()->with('success', 'Configurações de e-mail salvas com sucesso!');
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao salvar configurações: ' . $e->getMessage());
        }
    }

    public function update(Request $request, EmailSetting $emailSetting)
    {
        $request->validate([
            'smtp_host' => 'required|string|max:255',
            'smtp_port' => 'required|integer|min:1|max:65535',
            'smtp_username' => 'required|string|max:255',
            'smtp_password' => 'required|string|max:255',
            'smtp_encryption' => 'required|in:tls,ssl',
            'from_email' => 'required|email|max:255',
            'from_name' => 'required|string|max:255',
            'admin_email' => 'required|email|max:255',
            'use_gmail' => 'boolean'
        ], [
            'smtp_host.required' => 'O host SMTP é obrigatório',
            'smtp_port.required' => 'A porta SMTP é obrigatória',
            'smtp_port.integer' => 'A porta deve ser um número válido',
            'smtp_username.required' => 'O usuário SMTP é obrigatório',
            'smtp_password.required' => 'A senha SMTP é obrigatória',
            'smtp_encryption.required' => 'O tipo de criptografia é obrigatório',
            'smtp_encryption.in' => 'A criptografia deve ser TLS ou SSL',
            'from_email.required' => 'O e-mail remetente é obrigatório',
            'from_email.email' => 'O e-mail remetente deve ser um e-mail válido',
            'from_name.required' => 'O nome do remetente é obrigatório',
            'admin_email.required' => 'O e-mail do administrador é obrigatório',
            'admin_email.email' => 'O e-mail do administrador deve ser um endereço válido'
        ]);

        try {
            $emailSetting->update([
                'smtp_host' => $request->smtp_host,
                'smtp_port' => $request->smtp_port,
                'smtp_username' => $request->smtp_username,
                'smtp_password' => $request->smtp_password,
                'smtp_encryption' => $request->smtp_encryption,
                'from_email' => $request->from_email,
                'from_name' => $request->from_name,
                'admin_email' => $request->admin_email,
                'use_gmail' => $request->boolean('use_gmail')
            ]);

            return back()->with('success', 'Configurações de e-mail atualizadas com sucesso!');
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao atualizar configurações: ' . $e->getMessage());
        }
    }

    public function testEmail(Request $request)
    {
        $request->validate([
            'test_email' => 'required|email'
        ], [
            'test_email.required' => 'O e-mail de destino é obrigatório',
            'test_email.email' => 'O e-mail deve ser um endereço válido'
        ]);

        $setting = EmailSetting::getActiveConfig();
        
        if (!$setting) {
            return response()->json([
                'success' => false,
                'error' => 'Nenhuma configuração de e-mail ativa encontrada.',
                'details' => 'É necessário salvar uma configuração antes de testar.'
            ]);
        }

        // Usar apenas PHPMailer para testes de e-mail

        try {
            $testResult = $this->performEmailTest($request->test_email, $setting);
            return response()->json($testResult);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Erro inesperado durante o teste',
                'details' => $e->getMessage()
            ]);
        }
    }

    private function performEmailTest($testEmail, $setting)
    {
        $results = [
            'success' => false,
            'tests' => [],
            'recommendations' => []
        ];

        // Teste PHPMailer (método único)
        try {
            $results['tests']['phpmailer'] = $this->testWithPHPMailer($testEmail, $setting);
            
            if ($results['tests']['phpmailer']['status'] === 'success') {
                $results['success'] = true;
                $results['recommendations'][] = '✅ E-mail enviado com sucesso via PHPMailer!';
                $results['recommendations'][] = '📧 Verifique a caixa de entrada (e pasta de spam) do destinatário';
            } else {
                $results['recommendations'][] = '❌ Falha no envio do e-mail';
                $results['recommendations'][] = '🔧 Verifique as configurações SMTP';
            }
        } catch (\Exception $e) {
            $results['tests']['phpmailer'] = [
                'status' => 'error',
                'message' => 'Erro no PHPMailer: ' . $e->getMessage()
            ];
            $results['recommendations'][] = '❌ Erro técnico no PHPMailer';
            $results['recommendations'][] = '🔧 Verifique credenciais e configurações';
        }

        // Teste 3: Verificação de conectividade SMTP
        try {
            $connection = @fsockopen($setting->smtp_host, $setting->smtp_port, $errno, $errstr, 10);
            if ($connection) {
                fclose($connection);
                $results['tests']['connectivity'] = [
                    'status' => 'success',
                    'message' => "Conectividade SMTP OK: {$setting->smtp_host}:{$setting->smtp_port}"
                ];
            } else {
                $results['tests']['connectivity'] = [
                    'status' => 'error',
                    'message' => "Falha na conexão SMTP: {$errstr} ({$errno})"
                ];
            }
        } catch (\Exception $e) {
            $results['tests']['connectivity'] = [
                'status' => 'error',
                'message' => 'Erro na verificação de conectividade: ' . $e->getMessage()
            ];
        }

        // Análise e recomendações específicas
        if (!$results['success']) {
            if (strpos($setting->smtp_host, 'gmail') !== false) {
                $results['recommendations'][] = '🔑 Gmail: Use senha de aplicativo (16 chars), não senha normal';
                $results['recommendations'][] = '⚙️ Gmail: Ative verificação em 2 etapas primeiro';
            }
            
            $results['recommendations'][] = '🔧 Verifique: host, porta, usuário, senha e criptografia';
        } else {
            if (strpos($testEmail, 'gmail.com') !== false && strpos($setting->from_email, 'gmail.com') !== false) {
                $results['recommendations'][] = '⚠️ Gmail→Gmail pode ser filtrado. Teste com outro provedor';
            }
        }

        return $results;
    }

    private function testWithPHPMailer($testEmail, $setting)
    {
        $mail = new PHPMailer(true);

        try {
            // Configurações do servidor SMTP
            $mail->isSMTP();
            $mail->Host = $setting->smtp_host;
            $mail->SMTPAuth = true;
            $mail->Username = $setting->smtp_username;
            $mail->Password = $setting->smtp_password;
            $mail->Port = $setting->smtp_port;
            
            // Configurar codificação UTF-8
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';
            
            // Configurar criptografia
            if ($setting->smtp_encryption === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($setting->smtp_encryption === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            }

            // Configurações do e-mail
            $mail->setFrom($setting->from_email, $setting->from_name);
            $mail->addAddress($testEmail);
            $mail->Subject = '✅ Teste PHPMailer - Sistema Ponto Sky';
            $mail->isHTML(true);
            
            $mail->Body = '
                <h2>🧪 Teste de E-mail - Sistema Ponto Sky</h2>
                <p>Este é um e-mail de teste enviado via <strong>PHPMailer</strong>.</p>
                <p>Se você recebeu esta mensagem, o sistema de e-mail está funcionando corretamente!</p>
                <hr>
                <p><small>Enviado em: ' . date('d/m/Y H:i:s') . '</small></p>
                <p><small>Servidor: ' . $setting->smtp_host . ':' . $setting->smtp_port . '</small></p>
                <p><small>Criptografia: ' . strtoupper($setting->smtp_encryption) . '</small></p>
            ';

            // Enviar e-mail
            $mail->send();
            
            return [
                'status' => 'success',
                'message' => 'E-mail enviado com sucesso via PHPMailer para ' . $testEmail
            ];

        } catch (PHPMailerException $e) {
            return [
                'status' => 'error',
                'message' => 'Erro PHPMailer: ' . $e->getMessage()
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Erro geral: ' . $e->getMessage()
            ];
        }
    }
}