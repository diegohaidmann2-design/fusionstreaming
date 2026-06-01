<?php

namespace App\Http\Controllers;

use App\Models\TestLink;
use App\Models\TestRequest;
use App\Services\SecurityLogService;
use App\Services\CaptchaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class TestController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Validar dados da requisição
            $request->validate([
                'name' => 'required|string|max:255',
                'phone' => [
                    'required',
                    'string',
                    'regex:/^(\+55\s?)?\(?[1-9]{2}\)?\s?9?[0-9]{4}-?[0-9]{4}$/',
                    'min:10',
                    'max:20'
                ],
                'email' => 'nullable|email|max:255',
                'test_type' => ['required', Rule::in(['com_adulto', 'sem_adulto'])],
            ], [
                'name.required' => 'O nome é obrigatório.',
                'phone.required' => 'O número de WhatsApp é obrigatório.',
                'phone.regex' => 'Por favor, insira um número de WhatsApp válido no formato brasileiro (ex: (11) 99999-9999).',
                'phone.min' => 'O número de WhatsApp deve ter pelo menos 10 dígitos.',
                'phone.max' => 'O número de WhatsApp não deve exceder 20 caracteres.',
                'email.email' => 'Por favor, insira um e-mail válido.',
                'test_type.required' => 'O tipo de teste é obrigatório.',
                'test_type.in' => 'Tipo de teste inválido.',
            ]);

            $ipAddress = $request->ip();
            
            // Capturar user agent
        $userAgent = $request->header('User-Agent', '');
        $ip = $request->ip();
        
        // Verificar se precisa de captcha
        if (CaptchaService::requiresCaptcha($ip)) {
            if (!$request->has('captcha_token') || !$request->has('captcha_answer')) {
                $captcha = CaptchaService::generate();
                return response()->json([
                    'success' => false,
                    'requires_captcha' => true,
                    'captcha' => $captcha,
                    'message' => 'Por favor, resolva o captcha para continuar.'
                ], 422);
            }
            
            if (!CaptchaService::verify($request->captcha_token, $request->captcha_answer)) {
                CaptchaService::markSuspicious($ip);
                SecurityLogService::logSuspiciousActivity($request, 'Failed captcha verification');
                return response()->json([
                    'success' => false,
                    'message' => 'Captcha incorreto. Tente novamente.'
                ], 422);
            }
        }
        
        // Detecção básica de bots
        if ($this->isBotUserAgent($userAgent)) {
            CaptchaService::markSuspicious($ip);
            SecurityLogService::logBotAttempt($request, 'Bot user agent detected');
            return response()->json([
                'success' => false,
                'message' => 'Acesso negado: comportamento suspeito detectado.'
            ], 403);
        }
            
            // Verificar limite de IP (1 teste a cada 30 dias)
            $recentIpRequest = TestRequest::byIp($ipAddress)
                ->recentRequests(30)
                ->first();

            if ($recentIpRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Você já solicitou um teste recentemente pelo seu IP. Por favor, aguarde 30 dias entre solicitações ou entre em contato com o suporte.',
                ], 429);
            }

            // Verificar limite por telefone (1 teste a cada 30 dias)
            $phone = preg_replace('/[^0-9]/', '', $request->phone);
            $recentPhoneRequest = TestRequest::where('phone', $phone)
                ->recentRequests(30)
                ->first();

            if ($recentPhoneRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Este número de telefone já solicitou um teste recentemente. Por favor, aguarde 30 dias entre solicitações.',
                ], 429);
            }

            // Verificar limite por e-mail (se fornecido)
            if (!empty($request->email)) {
                $recentEmailRequest = TestRequest::where('email', $request->email)
                    ->recentRequests(30)
                    ->first();

                if ($recentEmailRequest) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Este e-mail já solicitou um teste recentemente. Por favor, aguarde 30 dias entre solicitações.',
                    ], 429);
                }
            }

            // Buscar link disponível
            $isAdult = $request->test_type === 'com_adulto';
            
            $testLink = TestLink::active()
                ->adult($isAdult)
                ->byPriority()
                ->first();

            // Se não encontrar link específico, buscar qualquer link ativo
            if (!$testLink) {
                $testLink = TestLink::active()->byPriority()->first();
            }

            if (!$testLink) {
                return response()->json([
                    'success' => false,
                    'message' => 'Não há links de teste disponíveis no momento. Nossa equipe entrará em contato em breve.',
                ], 503);
            }

            // Número já foi limpo na validação de limite

            // Criar solicitação de teste
            $testRequest = TestRequest::create([
                'name' => $request->name,
                'phone' => $phone,
                'email' => $request->email,
                'test_type' => $request->test_type,
                'test_link_id' => $testLink->id,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'status' => 'pending',
            ]);

            // Incrementar uso do link
            $testLink->incrementUsage();

            // Marcar como enviado
            $testRequest->markAsSent();

            // 3. Fazer POST para a API do link de teste para obter credenciais dinâmicas
            $apiCredentials = $this->callTestLinkAPI($testLink->url, [
                'username' => $this->generateUsername(),
                'password' => $this->generatePassword(),
                'email' => $request->email ?: 'usuario@example.com',
                'nome' => $request->name,
                'whatsapp' => $phone,
                'tipo_teste' => $request->test_type
            ]);

            // Preparar dados para resposta
            $linkData = [
                'url' => $apiCredentials['server'] ?? $this->extractServerFromUrl($testLink->url),
                'username' => $apiCredentials['username'],
                'password' => $apiCredentials['password'],
            ];

            // Log da solicitação
            Log::info('Nova solicitação de teste', [
                'request_id' => $testRequest->id,
                'name' => $request->name,
                'phone' => $phone,
                'test_type' => $request->test_type,
                'ip' => $ipAddress,
                'link_id' => $testLink->id,
            ]);
            
            // Log de segurança
            SecurityLogService::logTestRequest($request, [
                'phone' => $phone,
                'email' => $request->email,
                'test_request_id' => $testRequest->id
            ]);
            
            // Limpar marcação suspeita após sucesso
            CaptchaService::clearSuspicious($request->ip());

            // Gerar mensagem formatada para o cliente
            $formattedMessage = $this->formatTestMessage(
                $apiCredentials['username'],
                $apiCredentials['password'],
                $request->test_type,
                $linkData['url']
            );

            return response()->json([
                'success' => true,
                'message' => 'Teste solicitado com sucesso!',
                'data' => [
                    'request_id' => $testRequest->id,
                    'link' => $linkData,
                    'expires_at' => $testRequest->expires_at->format('d/m/Y H:i'),
                    'formatted_message' => $formattedMessage,
                    'instructions' => $this->getInstructions(),
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dados inválidos.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erro ao processar solicitação de teste', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor. Tente novamente em alguns minutos.',
            ], 500);
        }
    }

    private function callTestLinkAPI($apiUrl, $params)
    {
        try {
            // Configurar parâmetros para POST
            $postData = http_build_query($params);
            
            $options = [
                'http' => [
                    'method' => 'POST',
                    'header' => 'Content-Type: application/x-www-form-urlencoded',
                    'content' => $postData,
                    'timeout' => 30,
                    'ignore_errors' => true
                ]
            ];

            Log::info('Chamando API de teste', [
                'url' => $apiUrl,
                'params' => $params
            ]);

            $context = stream_context_create($options);
            $apiResponse = @file_get_contents($apiUrl, false, $context);

            if ($apiResponse !== false) {
                Log::info('Resposta da API', ['response' => $apiResponse]);
                
                // Tentar decodificar JSON
                $jsonResponse = json_decode($apiResponse, true);
                
                if ($jsonResponse && isset($jsonResponse['username']) && isset($jsonResponse['password'])) {
                    return [
                        'username' => $jsonResponse['username'],
                        'password' => $jsonResponse['password'],
                        'server' => $jsonResponse['server'] ?? null
                    ];
                } else {
                    throw new \Exception('A API não retornou dados válidos. Resposta: ' . $apiResponse);
                }
            } else {
                throw new \Exception('Não foi possível conectar ao servidor de testes.');
            }
        } catch (\Exception $e) {
            Log::error('Erro ao chamar API de teste', [
                'error' => $e->getMessage(),
                'url' => $apiUrl
            ]);
            throw new \Exception('Serviço de testes temporariamente indisponível. Nossa equipe técnica foi notificada e está trabalhando para resolver o problema. Tente novamente em alguns minutos ou entre em contato pelo WhatsApp.');
        }
    }

    private function generateUsername()
    {
        return 'teste' . rand(100000, 999999);
    }

    private function generatePassword()
    {
        return 'pass' . rand(100000, 999999);
    }

    private function extractServerFromUrl($url)
    {
        if (preg_match('/https?:\/\/([^:\/]+)/', $url, $matches)) {
            return $matches[1];
        }
        return $url;
    }

    private function formatTestMessage($username, $password, $testType, $server)
    {
        $tipoPacote = ($testType === 'com_adulto') ? 'TESTE + ADULTO' : 'TESTE';
        $dataAtual = date('d/m/Y H:i:s');
        $dataVencimento = date('d/m/Y H:i:s', strtotime('+6 hours'));
        
        // Construir links formatados para os diferentes protocolos (igual ao teste.php)
        $baseUrl = "http://{$server}:80";
        $linkM3U = "{$baseUrl}/get.php?username={$username}&password={$password}&type=m3u_plus&output=mpegts";
        $linkHLS = "{$baseUrl}/get.php?username={$username}&password={$password}&type=m3u_plus&output=hls";
        $linkSSIPTV = "http://e.isstv.top:80/p/{$username}/{$password}/ssiptv";

        $testMessage = "
✅ *Usuário:* {$username}
✅ *Senha:* {$password}
📦 *Plano:* {$tipoPacote}
💳 *Assinar/Renovar Plano:* https://pay.sigma.st/#/checkout/en12rwv1PE/QBWQkJzLGR
💵 *Preço do Plano:* R$ 0,00
🗓️ *Criado em:* {$dataAtual}
🗓️ *Vencimento:* {$dataVencimento}
📶 *Conexões:* 1

📌 XCLOUD (LG, SAMSUNG, ROKU, IOS)
✅ *Provider:* fusionx
✅ *Usuário:* {$username}
✅ *Senha:* {$password}

📌 DNS/URL
🌐 XCIPTV: http://fts1.top
🌐 EUROPA: http://isstv.top
🌐 SMARTERS: http://issplay.top

📌 *SMART STB*
✅ DNS 1: 5.161.72.64

📌 DOWNLOADS
✅ https://bit.ly/fusionappstore (Loja)
✅ Fusion Vu: 8074347 downloader / 41641 ntdown.
✅ Fusion XC: 524125 downloader / 53478 ntdown.

🟢 *Link (M3U):* {$linkM3U}

🟡 *Link (HLS):* {$linkHLS}

🔴 *Link (SSIPTV):* {$linkSSIPTV}
";

        return trim($testMessage);
    }

    private function getInstructions()
    {
        return [
            'Instale um aplicativo IPTV compatível (IPTV Smarters, GSE IPTV, TiviMate)',
            'Configure com exatamente os dados fornecidos',
            'Aproveite seu período de teste de 6 horas',
            'Entre em contato pelo WhatsApp se precisar de ajuda'
        ];
    }

    private function isBotUserAgent($userAgent)
    {
        $botPatterns = [
            'bot', 'crawler', 'spider', 'scraper', 'curl', 'wget', 'python',
            'java', 'go-http-client', 'okhttp', 'apache-httpclient',
            'postman', 'insomnia', 'facebookexternalhit', 'twitterbot',
            'linkedinbot', 'whatsapp', 'telegram', 'slackbot'
        ];
        
        $userAgentLower = strtolower($userAgent);
        
        foreach ($botPatterns as $pattern) {
            if (strpos($userAgentLower, $pattern) !== false) {
                return true;
            }
        }
        
        return false;
    }
}
