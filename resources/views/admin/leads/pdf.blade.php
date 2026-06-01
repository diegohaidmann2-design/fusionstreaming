<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Leads - Ponto Sky</title>
    <style>
        @page {
            margin: 15mm;
            size: A4 landscape;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 9px;
            line-height: 1.4;
            color: #2d3748;
            background: #ffffff;
        }

        /* Cabeçalho */
        .header {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            padding: 25px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .header h1 {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .header .subtitle {
            font-size: 12px;
            opacity: 0.9;
            margin-bottom: 5px;
        }

        .header .date {
            font-size: 10px;
            opacity: 0.8;
        }

        /* Cards de Info */
        .info-section {
            display: flex;
            margin-bottom: 20px;
        }

        .info-card {
            flex: 1;
            background: #f8fafc;
            padding: 15px;
            text-align: center;
            border-left: 4px solid #dc2626;
            margin-right: 10px;
            border-radius: 4px;
        }

        .info-card:last-child {
            margin-right: 0;
        }

        .info-number {
            font-size: 18px;
            font-weight: bold;
            color: #dc2626;
            display: block;
            margin-bottom: 4px;
        }

        .info-label {
            font-size: 9px;
            color: #4a5568;
            font-weight: 600;
            text-transform: uppercase;
        }

        /* Filtros */
        .filters-section {
            background: #fef5e7;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 4px;
            border-left: 4px solid #f6ad55;
        }

        .filters-title {
            font-weight: bold;
            color: #c05621;
            margin-bottom: 5px;
            font-size: 10px;
        }

        .filters-content {
            font-size: 9px;
            color: #744210;
        }

        /* Tabela */
        .table-container {
            margin-bottom: 20px;
        }

        .table-title {
            background: #2d3748;
            color: white;
            padding: 10px;
            font-weight: bold;
            font-size: 11px;
            text-align: center;
            border-radius: 4px 4px 0 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border-radius: 0 0 4px 4px;
        }

        th {
            background: #e2e8f0;
            color: #2d3748;
            padding: 8px 6px;
            text-align: left;
            font-weight: bold;
            font-size: 8px;
            text-transform: uppercase;
            border-bottom: 2px solid #cbd5e0;
        }

        td {
            padding: 6px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 8px;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background: #f7fafc;
        }

        /* Colunas específicas */
        .col-id { 
            width: 5%; 
            text-align: center; 
            font-weight: bold; 
            color: #dc2626; 
        }
        .col-name { 
            width: 15%; 
            font-weight: bold; 
        }
        .col-email { 
            width: 18%; 
            color: #3182ce; 
        }
        .col-phone { 
            width: 12%; 
            font-weight: 500; 
        }
        .col-city { 
            width: 12%; 
        }
        .col-interest { 
            width: 15%; 
            color: #38a169; 
            font-size: 7px;
        }
        .col-message { 
            width: 18%; 
            font-size: 7px; 
            line-height: 1.3; 
        }
        .col-device { 
            width: 8%; 
            text-align: center; 
        }
        .col-date { 
            width: 12%; 
            text-align: center; 
            font-size: 7px; 
        }

        /* Estatísticas */
        .stats-section {
            background: #f0fff4;
            padding: 15px;
            margin-top: 20px;
            border-radius: 4px;
            border-left: 4px solid #38a169;
        }

        .stats-title {
            font-size: 12px;
            font-weight: bold;
            color: #276749;
            margin-bottom: 10px;
            text-align: center;
        }

        .stats-grid {
            display: flex;
            justify-content: space-around;
        }

        .stats-item {
            text-align: center;
            padding: 8px;
            background: white;
            border-radius: 4px;
            min-width: 80px;
        }

        .stats-number {
            font-size: 16px;
            font-weight: bold;
            color: #276749;
            display: block;
        }

        .stats-label {
            font-size: 8px;
            color: #4a5568;
            margin-top: 2px;
        }

        /* Rodapé */
        .footer {
            background: #2d3748;
            color: white;
            padding: 15px;
            text-align: center;
            margin-top: 20px;
            border-radius: 4px;
        }

        .footer-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .footer-info {
            font-size: 9px;
            opacity: 0.9;
            line-height: 1.4;
        }

        .footer-contact {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid #4a5568;
            font-size: 8px;
        }

        /* Estados especiais */
        .no-data {
            text-align: center;
            padding: 40px;
            color: #718096;
            font-style: italic;
            background: #f7fafc;
            border-radius: 4px;
        }

        /* Quebra de página */
        .page-break {
            page-break-before: always;
        }

        /* Flexbox fallback para PDF */
        .flex-container {
            width: 100%;
            display: table;
        }
        
        .flex-item {
            display: table-cell;
            padding: 0 5px;
        }
        
        .flex-item:first-child {
            padding-left: 0;
        }
        
        .flex-item:last-child {
            padding-right: 0;
        }
    </style>
</head>
<body>
    <!-- Cabeçalho -->
    <div class="header">
        <h1>RELATÓRIO DE LEADS - PONTO SKY</h1>
        <div class="subtitle">Aluguel de Ponto Sky - Grande Vitória/ES</div>
        <div class="date">Gerado em: {{ $export_date }}</div>
    </div>

    <!-- Cards de Informações -->
    <div class="flex-container info-section">
        <div class="flex-item">
            <div class="info-card">
                <span class="info-number">{{ $total_leads }}</span>
                <div class="info-label">Total de Leads</div>
            </div>
        </div>
        <div class="flex-item">
            <div class="info-card">
                <span class="info-number">{{ $stats['with_email'] }}</span>
                <div class="info-label">Com E-mail</div>
            </div>
        </div>
        <div class="flex-item">
            <div class="info-card">
                <span class="info-number">{{ $stats['mobile'] }}</span>
                <div class="info-label">Acesso Mobile</div>
            </div>
        </div>
    </div>

    <!-- Filtros Aplicados -->
    @if($applied_filters && $applied_filters != 'Nenhum filtro aplicado')
    <div class="filters-section">
        <div class="filters-title">Filtros Aplicados</div>
        <div class="filters-content">{{ $applied_filters }}</div>
    </div>
    @endif

    <!-- Tabela de Leads -->
    <div class="table-container">
        <div class="table-title">DADOS COMPLETOS DOS LEADS</div>
        
        @if($leads->count() > 0)
        <table>
            <thead>
                <tr>
                    <th class="col-id">ID</th>
                    <th class="col-name">NOME</th>
                    <th class="col-email">E-MAIL</th>
                    <th class="col-phone">TELEFONE</th>
                    <th class="col-city">CIDADE</th>
                    <th class="col-interest">INTERESSE</th>
                    <th class="col-message">MENSAGEM</th>
                    <th class="col-device">DISPOSITIVO</th>
                    <th class="col-date">DATA/HORA</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leads as $lead)
                <tr>
                    <td class="col-id">{{ str_pad($lead->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="col-name">{{ mb_convert_case($lead->name, MB_CASE_TITLE, 'UTF-8') }}</td>
                    <td class="col-email">{{ strtolower($lead->email ?? 'Não informado') }}</td>
                    <td class="col-phone">{{ $lead->formatted_phone }}</td>
                    <td class="col-city">{{ mb_convert_case($lead->city, MB_CASE_TITLE, 'UTF-8') }}</td>
                    <td class="col-interest">{{ $lead->interest }}</td>
                    <td class="col-message">
                        @if($lead->message)
                            {{ mb_substr($lead->message, 0, 80) }}{{ mb_strlen($lead->message) > 80 ? '...' : '' }}
                        @else
                            <em>Não informado</em>
                        @endif
                    </td>
                    <td class="col-device">
                        @if($lead->device_type === 'mobile')
                            Móvel
                        @elseif($lead->device_type === 'tablet')
                            Tablet
                        @else
                            Desktop
                        @endif
                    </td>
                    <td class="col-date">
                        {{ $lead->created_at->format('d/m/Y') }}<br>
                        <small>{{ $lead->created_at->format('H:i') }}</small>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="no-data">
            <strong>Nenhum lead encontrado</strong><br>
            Tente ajustar os filtros para ver mais resultados.
        </div>
        @endif
    </div>

    <!-- Estatísticas -->
    <div class="stats-section">
        <div class="stats-title">ESTATÍSTICAS DO RELATÓRIO</div>
        <div class="flex-container stats-grid">
            <div class="flex-item">
                <div class="stats-item">
                    <span class="stats-number">{{ $stats['with_email'] }}</span>
                    <div class="stats-label">Com E-mail</div>
                </div>
            </div>
            <div class="flex-item">
                <div class="stats-item">
                    <span class="stats-number">{{ $stats['without_email'] }}</span>
                    <div class="stats-label">Sem E-mail</div>
                </div>
            </div>
            <div class="flex-item">
                <div class="stats-item">
                    <span class="stats-number">{{ $stats['mobile'] }}</span>
                    <div class="stats-label">Mobile</div>
                </div>
            </div>
            <div class="flex-item">
                <div class="stats-item">
                    <span class="stats-number">{{ $stats['desktop'] }}</span>
                    <div class="stats-label">Desktop</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rodapé -->
    <div class="footer">
        <div class="footer-title">PONTO SKY - EXCELÊNCIA EM ALUGUEL DE PONTO SKY</div>
        <div class="footer-info">
            Atendemos toda a Grande Vitória/ES com os melhores preços e suporte técnico especializado.<br>
            Transformamos leads em clientes satisfeitos através de atendimento personalizado.
        </div>
        <div class="footer-contact">
            Contato: (27) 98829-2633 | Website: {{ request()->getSchemeAndHttpHost() }} | E-mail: contato@pontosky.com.br<br>
            <small>Relatório gerado em {{ date('d/m/Y H:i:s') }} - Dados confidenciais</small>
        </div>
    </div>
</body>
</html>