<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Lead - Chat Quiz Ponto Sky</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 16px;
        }
        .content {
            padding: 30px;
        }
        .lead-info {
            background: #f8fafc;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            border-left: 4px solid #dc2626;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #374151;
            min-width: 120px;
        }
        .info-value {
            color: #1f2937;
            flex: 1;
            text-align: right;
        }
        .whatsapp-button {
            display: inline-block;
            background: #25d366;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            margin: 20px 0;
            transition: all 0.3s ease;
        }
        .whatsapp-button:hover {
            background: #128c7e;
            transform: translateY(-2px);
        }
        .timestamp {
            background: #fef3c7;
            color: #92400e;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            margin: 20px 0;
        }
        .footer {
            background: #f9fafb;
            padding: 20px;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
            border-top: 1px solid #e5e7eb;
        }
        .logo {
            max-width: 150px;
            height: auto;
            margin-bottom: 10px;
        }
        .priority-high {
            background: #fef2f2;
            border-left-color: #dc2626;
        }
        .priority-medium {
            background: #fefbf2;
            border-left-color: #f59e0b;
        }
        .priority-low {
            background: #f0f9ff;
            border-left-color: #3b82f6;
        }
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            .header h1 {
                font-size: 24px;
            }
            .info-row {
                flex-direction: column;
                align-items: flex-start;
            }
            .info-value {
                text-align: left;
                margin-top: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>🚀 Novo Lead Capturado!</h1>
            <p>Um potencial cliente completou o chat quiz da Ponto Sky</p>
        </div>

        <!-- Content -->
        <div class="content">
            <p>Olá!</p>
            <p>Um novo lead foi capturado através do sistema de chat quiz do site da Ponto Sky. Veja os detalhes abaixo:</p>

            <!-- Lead Information -->
            <div class="lead-info {{ $priority ?? 'priority-medium' }}">
                <div class="info-row">
                    <span class="info-label">👤 Nome:</span>
                    <span class="info-value"><strong>{{ $leadData['nome'] ?? 'Não informado' }}</strong></span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">📱 WhatsApp:</span>
                    <span class="info-value">
                        <a href="https://wa.me/55{{ preg_replace('/\D/', '', $leadData['telefone'] ?? '') }}" 
                           style="color: #25d366; text-decoration: none;">
                            {{ $leadData['telefone'] ?? 'Não informado' }}
                        </a>
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">📍 Cidade:</span>
                    <span class="info-value">{{ $leadData['cidade'] ?? 'Não informado' }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">💼 Interesse:</span>
                    <span class="info-value">{{ $leadData['interesse'] ?? 'Não informado' }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">📺 Histórico Sky:</span>
                    <span class="info-value">{{ $leadData['historico_sky'] ?? 'Não informado' }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">💬 Motivo do Contato:</span>
                    <span class="info-value">{{ $leadData['mensagem'] ?? 'Não informado' }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">📱 Dispositivo:</span>
                    <span class="info-value">{{ ucfirst($leadData['device'] ?? 'Não identificado') }}</span>
                </div>
            </div>

            <!-- Timestamp -->
            <div class="timestamp">
                ⏰ Lead capturado em: {{ now()->format('d/m/Y \à\s H:i:s') }}
            </div>

            <!-- WhatsApp Quick Action -->
            <div style="text-align: center;">
                <a href="https://wa.me/55{{ preg_replace('/\D/', '', $leadData['telefone'] ?? '') }}?text=Olá {{ $leadData['nome'] ?? '' }}! Vi que você demonstrou interesse nos nossos serviços da Ponto Sky. Como posso te ajudar?" 
                   class="whatsapp-button">
                    📱 Contatar via WhatsApp
                </a>
            </div>

            <p style="margin-top: 30px; color: #6b7280; font-size: 14px;">
                <strong>Dica:</strong> Responda rapidamente para aumentar as chances de conversão. 
                Leads que recebem resposta em até 5 minutos têm 9x mais probabilidade de conversão.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Sistema de Chat Quiz - Ponto Sky</strong></p>
            <p>Este e-mail foi gerado automaticamente pelo sistema de captura de leads.</p>
            <p style="margin-top: 10px; color: #9ca3af; font-size: 12px;">
                Painel Administrativo: <a href="{{ route('admin.leads') }}" style="color: #dc2626;">Ver todos os leads</a>
            </p>
        </div>
    </div>
</body>
</html>