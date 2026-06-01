<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="msapplication-TileColor" content="#dc2626">
        <meta name="theme-color" content="#dc2626">

        @if(isset($page['props']['seo']))
            <title>{{ $page['props']['seo']['title'] }}</title>
            <meta name="description" content="{{ $page['props']['seo']['description'] }}">
            <meta name="keywords" content="{{ $page['props']['seo']['keywords'] }}">
            
            <!-- Canonical URL -->
            <link rel="canonical" href="{{ $page['props']['seo']['canonical'] }}">
            
            <!-- Open Graph / Facebook -->
            <meta property="og:type" content="website">
            <meta property="og:url" content="{{ $page['props']['seo']['canonical'] }}">
            <meta property="og:title" content="{{ $page['props']['seo']['title'] }}">
            <meta property="og:description" content="{{ $page['props']['seo']['description'] }}">
            <meta property="og:image" content="{{ asset('images/fusioniptv-hero.jpg') }}">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
            <meta property="og:image:alt" content="Fusion Streaming - IPTV Brasil Premium com +1700 Canais">
            <meta property="og:site_name" content="Fusion Streaming">
            <meta property="og:locale" content="pt_BR">
            
            <!-- Twitter Card -->
            <meta name="twitter:card" content="summary_large_image">
            <meta name="twitter:url" content="{{ $page['props']['seo']['canonical'] }}">
            <meta name="twitter:title" content="{{ $page['props']['seo']['title'] }}">
            <meta name="twitter:description" content="{{ $page['props']['seo']['description'] }}">
            <meta name="twitter:image" content="{{ asset('images/fusioniptv-hero.jpg') }}">
            <meta name="twitter:image:alt" content="Fusion Streaming - IPTV Brasil Premium">
            
            <!-- Additional SEO -->
            <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
            <meta name="author" content="Fusion Streaming">
            <meta name="revisit-after" content="7 days">
        @else
            <title inertia>{{ config('app.name', 'Laravel') }}</title>
        @endif

        <!-- Favicon e Manifest -->
        <!-- O uso do helper asset() garante que os caminhos funcionem tanto em `dev` quanto em `build`, -->
        <!-- desde que a APP_URL no .env esteja configurada corretamente. -->
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="shortcut icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="icon" sizes="16x16" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="icon" sizes="32x32" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
        <link rel="manifest" href="{{ asset('manifest.json') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Schema.org Structured Data -->
        <script type="application/ld+json">
        @verbatim
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "Fusion Streaming - IPTV Brasil",
            "url": "@endverbatim{{ config('app.url') }}@verbatim",
            "description": "IPTV Brasil com teste grátis 6 horas. Melhor IPTV 2025 com +1700 canais, IPTV Smarters Pro e suporte especializado.",
            "inLanguage": "pt-BR",
            "potentialAction": {
                "@type": "SearchAction",
                "target": {
                    "@type": "EntryPoint",
                    "urlTemplate": "@endverbatim{{ url('/blog') }}@verbatim?search={search_term_string}"
                },
                "query-input": "required name=search_term_string"
            }
        }
        @endverbatim
        </script>

        <script type="application/ld+json">
        @verbatim
        {
            "@context": "https://schema.org",
            "@type": "Service",
            "serviceType": "IPTV Brasil - Serviço de Streaming Premium",
            "name": "IPTV Brasil - Fusion Streaming",
            "description": "Serviço de IPTV premium com +1700 canais ao vivo, filmes, séries, esportes e canais PPV. IPTV Smarters Pro, teste grátis e suporte especializado.",
            "provider": {
                "@type": "Organization",
                "name": "Fusion Streaming",
                "url": "@endverbatim{{ config('app.url') }}@verbatim"
            },
            "areaServed": {
                "@type": "Country",
                "name": "Brasil"
            },
            "hasOfferCatalog": {
                "@type": "OfferCatalog",
                "name": "Planos IPTV",
                "itemListElement": [
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "IPTV Básico"
                        },
                        "price": "10.00",
                        "priceCurrency": "BRL"
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "IPTV Premium"
                        },
                        "price": "29.99",
                        "priceCurrency": "BRL"
                    }
                ]
            },
            "offers": {
                "@type": "Offer",
                "availability": "https://schema.org/InStock",
                "priceSpecification": {
                    "@type": "PriceSpecification",
                    "minPrice": "10.00",
                    "maxPrice": "49.99",
                    "priceCurrency": "BRL"
                }
            }
        }
        @endverbatim
        </script>

        <script type="application/ld+json">
        @verbatim
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "Fusion Streaming",
            "alternateName": "Fusion IPTV Brasil",
            "url": "@endverbatim{{ config('app.url') }}@verbatim",
            "logo": "@endverbatim{{ asset('images/fusioniptv-hero.jpg') }}@verbatim",
            "description": "Provedor líder de IPTV Premium no Brasil com mais de 1700 canais ao vivo, filmes, séries e conteúdo PPV",
            "address": {
                "@type": "PostalAddress",
                "addressCountry": "BR"
            },
            "contactPoint": {
                "@type": "ContactPoint",
                "contactType": "customer service",
                "availableLanguage": ["Portuguese"]
            },
            "sameAs": []
        }
        @endverbatim
        </script>

        <script type="application/ld+json">
        @verbatim
        {
            "@context": "https://schema.org",
            "@type": "Product",
            "name": "Fusion Streaming - IPTV Brasil Premium",
            "description": "Serviço de IPTV premium com +1700 canais ao vivo, +100.000 filmes e séries, canais PPV incluindo Dazn, Caze TV, UFC e Nosso Futebol. Teste grátis 6 horas disponível.",
            "brand": {
                "@type": "Brand",
                "name": "Fusion Streaming"
            },
            "offers": {
                "@type": "AggregateOffer",
                "priceCurrency": "BRL",
                "lowPrice": "10.00",
                "highPrice": "49.99",
                "availability": "https://schema.org/InStock",
                "priceValidUntil": "2025-12-31"
            },
            "aggregateRating": {
                "@type": "AggregateRating",
                "ratingValue": "4.8",
                "reviewCount": "2547",
                "bestRating": "5",
                "worstRating": "1"
            }
        }
        @endverbatim
        </script>

        <script type="application/ld+json">
        @verbatim
        {
            "@context": "https://schema.org",
            "@type": "HowTo",
            "name": "Como Contratar IPTV Fusion Streaming",
            "description": "Passo a passo simples para contratar o serviço de IPTV premium Fusion Streaming com teste grátis",
            "step": [
                {
                    "@type": "HowToStep",
                    "name": "Escolha seu plano",
                    "text": "Selecione o plano de IPTV que melhor atende suas necessidades. Temos opções a partir de R$ 10,00/mês com mais de 1700 canais.",
                    "position": 1
                },
                {
                    "@type": "HowToStep",
                    "name": "Solicite teste grátis",
                    "text": "Preencha o formulário ou entre em contato via WhatsApp para receber 6 horas de teste grátis e experimentar todos os canais e recursos.",
                    "position": 2
                },
                {
                    "@type": "HowToStep",
                    "name": "Instale o aplicativo",
                    "text": "Baixe o IPTV Smarters Pro ou aplicativo compatível em seu dispositivo (Smart TV, celular, tablet ou TV Box).",
                    "position": 3
                },
                {
                    "@type": "HowToStep",
                    "name": "Configure e assista",
                    "text": "Insira suas credenciais no aplicativo e comece a assistir +1700 canais, filmes, séries e conteúdo PPV em alta qualidade.",
                    "position": 4
                }
            ]
        }
        @endverbatim
        </script>

        <script type="application/ld+json">
        @verbatim
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "O que é IPTV?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "IPTV (Internet Protocol Television) é uma tecnologia que permite assistir TV através da internet. Com IPTV você tem acesso a milhares de canais ao vivo, filmes, séries e conteúdo on-demand em alta qualidade, funcionando em Smart TV, celular, tablet e computador."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Como funciona o teste IPTV grátis?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Oferecemos teste IPTV grátis de 6 horas para você experimentar nosso serviço. Basta entrar em contato através do WhatsApp ou formulário do site, e você receberá as credenciais de acesso imediatamente para testar todos os canais e recursos."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Qual o melhor aplicativo para IPTV?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Os aplicativos mais populares e recomendados são IPTV Smarters Pro, IPTV Player e Stream Player. Todos são compatíveis com nosso serviço e funcionam em Android, iOS, Smart TV e TV Box. Oferecemos suporte completo para instalação e configuração."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Quanto custa assinar IPTV?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Nossos planos de IPTV começam a partir de R$ 10,00 reais mensais. Oferecemos diferentes opções de assinatura IPTV com planos básicos, intermediários e premium, todos com acesso a mais de 1700 canais e conteúdo on-demand."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Quais dispositivos são compatíveis com IPTV?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "O Fusion Streaming IPTV é compatível com Smart TVs (Samsung, LG, Sony), Android (celulares e tablets), iOS (iPhone e iPad), Windows, Mac, TV Box, Amazon Fire TV Stick e diversos outros dispositivos."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Preciso de internet rápida para IPTV?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Recomendamos conexão de internet de pelo menos 10 Mbps para canais Full HD e 25 Mbps para conteúdo 4K. Para canais em definição padrão, 5 Mbps são suficientes."
                    }
                }
            ]
        }
        @endverbatim
        </script>

        <script type="application/ld+json">
        @verbatim
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Início",
                    "item": "@endverbatim{{ url('/') }}@verbatim"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Planos",
                    "item": "@endverbatim{{ url('/planos') }}@verbatim"
                },
                {
                    "@type": "ListItem",
                    "position": 3,
                    "name": "Serviços",
                    "item": "@endverbatim{{ url('/servicos') }}@verbatim"
                },
                {
                    "@type": "ListItem",
                    "position": 4,
                    "name": "Blog",
                    "item": "@endverbatim{{ url('/blog') }}@verbatim"
                },
                {
                    "@type": "ListItem",
                    "position": 5,
                    "name": "Contato",
                    "item": "@endverbatim{{ url('/contato') }}@verbatim"
                }
            ]
        }
        @endverbatim
        </script>

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia

        {{-- Conteúdo SEO server-side renderizado para crawlers que não executam JS --}}
        {{-- Invisível para usuários (display:none), totalmente legível para Googlebot/Bingbot --}}
        <noscript>
            <div style="padding:24px;font-family:Arial,sans-serif;color:#111;background:#fff">
                <h1>Fusion Streaming — IPTV Brasil Premium com +1700 Canais e Teste Grátis 6 Horas</h1>
                <p>O <strong>melhor IPTV do Brasil 2025</strong> com mais de 1700 canais ao vivo em FullHD e 4K, +100.000 filmes e séries on-demand, canais PPV exclusivos (Dazn, Caze TV, UFC, Nosso Futebol) e suporte 24/7. Faça seu <strong>teste IPTV grátis</strong> de 6 horas agora mesmo.</p>
                <h2>Por que escolher a Fusion Streaming?</h2>
                <ul>
                    <li>IPTV barato a partir de R$ 10 reais com qualidade Premium</li>
                    <li>Compatível com IPTV Smarters Pro, IPTV Player e Stream Player</li>
                    <li>Funciona em Smart TV, Android, iOS, TV Box, Fire Stick, PC e Mac</li>
                    <li>Servidores estáveis com 99,9% de uptime e zero travamentos</li>
                    <li>Suporte técnico especializado via WhatsApp</li>
                </ul>
                <h2>Planos IPTV</h2>
                <p>Assinaturas IPTV flexíveis a partir de R$ 10,00 mensais. Conheça nossos <a href="{{ url('/planos') }}">planos IPTV</a>, descubra <a href="{{ url('/servicos') }}">como funciona o IPTV</a>, leia o <a href="{{ url('/blog') }}">blog IPTV</a> com guias e tutoriais, ou entre em <a href="{{ url('/contato') }}">contato</a> para solicitar seu teste grátis.</p>
                <h2>Palavras-chave</h2>
                <p>iptv brasil, iptv teste grátis, melhor iptv 2025, iptv smarters pro, iptv player, lista iptv, assinar iptv barato, iptv premium, iptv 4k, iptv smart tv, iptv android, iptv firestick.</p>
            </div>
        </noscript>
    </body>
</html>