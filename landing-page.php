<?php
/**
 * Landing Page - Celularia Express
 * Sistema de venda, assistência técnica, PDV e controle de celulares.
 */

$appName = 'Celularia Express';
$brandName = 'Bacuri Digital';
$whatsapp = '5571993143374';

$mensagemWhatsapp = rawurlencode(
    'Olá, Bacuri Digital! Quero conhecer o Celularia Express para venda e conserto de celulares.'
);

$whatsappUrl = "https://wa.me/{$whatsapp}?text={$mensagemWhatsapp}";
$baseUrl = 'https://bacuridigital.com';
$ogImage = $baseUrl . '/assets/img/og-celularia-express.png';
$favicon = 'assets/img/favicon-celularia.png';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($appName) ?> | Sistema para Loja e Assistência de Celulares</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="Sistema completo para venda, conserto, estoque, caixa, ordens de serviço e atendimento em lojas de celulares.">
    <meta name="theme-color" content="#0f172a">

    <meta property="og:title" content="<?= htmlspecialchars($appName) ?> | Venda e Conserto de Celulares">
    <meta property="og:description" content="Controle sua loja de celulares com PDV, assistência técnica, estoque, caixa, clientes e ordens de serviço.">
    <meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">

    <link rel="icon" type="image/png" href="<?= htmlspecialchars($favicon) ?>">

    <style>
        :root {
            --bg: #070b18;
            --bg-2: #0f172a;
            --card: rgba(255,255,255,.08);
            --card-2: rgba(255,255,255,.12);
            --text: #f8fafc;
            --muted: #cbd5e1;
            --muted-2: #94a3b8;
            --line: rgba(255,255,255,.14);
            --blue: #38bdf8;
            --blue-2: #2563eb;
            --cyan: #22d3ee;
            --green: #22c55e;
            --yellow: #facc15;
            --radius: 24px;
            --shadow: 0 24px 70px rgba(0,0,0,.38);
            --header-h: 78px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            margin: 0;
            overflow-x: hidden;
            font-family: Arial, Helvetica, sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 15% 10%, rgba(34,211,238,.18), transparent 32%),
                radial-gradient(circle at 85% 15%, rgba(37,99,235,.26), transparent 36%),
                radial-gradient(circle at 50% 95%, rgba(34,197,94,.12), transparent 30%),
                linear-gradient(180deg, #050816 0%, #0f172a 52%, #050816 100%);
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            opacity: .08;
            background-image:
                linear-gradient(rgba(255,255,255,.14) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.14) 1px, transparent 1px);
            background-size: 44px 44px;
            mask-image: linear-gradient(to bottom, black, transparent 80%);
            z-index: -1;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        .container {
            width: min(1160px, calc(100% - 32px));
            margin: 0 auto;
        }

        .section {
            padding: 32px 0;
            scroll-margin-top: 96px;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 50;
            min-height: var(--header-h);
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,.10);
            background: rgba(5,8,22,.78);
            backdrop-filter: blur(16px);
        }

        .nav-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .brand-mark {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background:
                linear-gradient(135deg, rgba(34,211,238,.95), rgba(37,99,235,.9)),
                #0ea5e9;
            box-shadow: 0 0 0 6px rgba(56,189,248,.10), 0 18px 40px rgba(37,99,235,.36);
            animation: pulseBrand 2.8s ease-in-out infinite;
            flex: 0 0 auto;
            position: relative;
            overflow: hidden;
        }

        .brand-mark::after,
        .btn-shine::after,
        .logo-shine::after {
            content: "";
            position: absolute;
            top: -45%;
            left: 120%;
            width: 42%;
            height: 190%;
            transform: rotate(24deg);
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.72), transparent);
            animation: shineRightToLeft 3.6s ease-in-out infinite;
            pointer-events: none;
        }

        .brand-icon {
            font-size: 24px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,.28));
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.05;
        }

        .brand-title {
            font-size: 19px;
            font-weight: 700;
            letter-spacing: -.03em;
        }

        .brand-subtitle {
            font-size: 12px;
            color: var(--muted-2);
            margin-top: 3px;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav a {
            padding: 10px 11px;
            border-radius: 999px;
            font-size: 14px;
            transition: .2s ease;
            white-space: nowrap;
            margin-right: 50px;
            font-weight: 600;
        }
        
        .nav a:hover {
            color: #fff;
            background: rgba(255,255,255,.09);
        }

        .menu-btn {
            display: none;
            border: 1px solid var(--line);
            color: var(--text);
            background: rgba(255,255,255,.08);
            border-radius: 14px;
            padding: 10px 12px;
            font-size: 15px;
            cursor: pointer;
        }

        .hero {
            padding: 20px 0 60px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            gap: 44px;
            align-items: center;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border: 1px solid rgba(56,189,248,.30);
            color: #dff8ff;
            border-radius: 999px;
            background: rgba(56,189,248,.10);
            font-size: 14px;
            margin-bottom: 18px;
        }

        .hero h1 {
            margin: 0;
            font-size: clamp(38px, 5vw, 70px);
            line-height: .98;
            letter-spacing: -.045em;
        }

        .gradient-text {
            background: linear-gradient(90deg, #fff, #7dd3fc 42%, #22c55e);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero p {
            max-width: 660px;
            margin: 22px 0 0;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.65;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 0;
            border-radius: 999px;
            padding: 14px 20px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
            white-space: nowrap;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            color: #02111f;
            background: linear-gradient(135deg, #67e8f9, #38bdf8 45%, #22c55e);
            box-shadow: 0 18px 42px rgba(34,211,238,.24);
        }

        .btn-secondary {
            color: #fff;
            border: 1px solid rgba(255,255,255,.18);
            background: rgba(255,255,255,.08);
        }

        .hero-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-top: 34px;
        }

        .stat {
            padding: 16px;
            border-radius: 18px;
            border: 1px solid var(--line);
            background: rgba(255,255,255,.06);
        }

        .stat strong {
            display: block;
            font-size: 21px;
        }

        .stat span {
            display: block;
            margin-top: 4px;
            font-size: 12px;
            color: var(--muted-2);
        }

        .phone-card {
            position: relative;
            padding: 18px;
            border: 1px solid rgba(255,255,255,.16);
            border-radius: 34px;
            background:
                linear-gradient(180deg, rgba(255,255,255,.14), rgba(255,255,255,.06)),
                rgba(15,23,42,.76);
            box-shadow: var(--shadow);
        }

        .phone-card::before {
            content: "";
            position: absolute;
            inset: -1px;
            border-radius: inherit;
            padding: 1px;
            background: linear-gradient(135deg, rgba(56,189,248,.65), transparent, rgba(34,197,94,.55));
            -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        .mock-window {
            border-radius: 26px;
            overflow: hidden;
            background: #0b1224;
            border: 1px solid rgba(255,255,255,.13);
        }

        .mock-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 16px;
            border-bottom: 1px solid rgba(255,255,255,.10);
            background: rgba(255,255,255,.05);
        }

        .dots {
            display: flex;
            gap: 6px;
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 99px;
            background: rgba(255,255,255,.25);
        }

        .mock-body {
            padding: 18px;
        }

        .mock-search {
            padding: 13px 14px;
            border-radius: 16px;
            background: rgba(255,255,255,.08);
            color: var(--muted-2);
            font-size: 13px;
            margin-bottom: 14px;
        }

        .mock-product {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            align-items: center;
            padding: 14px;
            border-radius: 18px;
            margin-bottom: 10px;
            background: rgba(255,255,255,.07);
            border: 1px solid rgba(255,255,255,.10);
        }

        .mock-product strong {
            display: block;
            font-size: 14px;
        }

        .mock-product span {
            display: block;
            color: var(--muted-2);
            font-size: 12px;
            margin-top: 4px;
        }

        .mock-price {
            color: #86efac;
            font-weight: 700;
            font-size: 14px;
        }

        .mock-cart {
            margin-top: 18px;
            padding: 16px;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(56,189,248,.16), rgba(34,197,94,.12));
            border: 1px solid rgba(125,211,252,.18);
        }

        .mock-cart h3 {
            margin: 0 0 10px;
            font-size: 16px;
        }

        .mock-row {
            display: flex;
            justify-content: space-between;
            color: var(--muted);
            font-size: 13px;
            padding: 6px 0;
        }

        .mock-total {
            margin-top: 10px;
            padding-top: 12px;
            border-top: 1px dashed rgba(255,255,255,.20);
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            color: #fff;
        }

        .section-title {
            text-align: center;
            max-width: 780px;
            margin: 0 auto 42px;
        }

        .eyebrow {
            color: #7dd3fc;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .section-title h2 {
            margin: 0;
            font-size: clamp(30px, 4vw, 48px);
            line-height: 1.05;
            letter-spacing: -.05em;
        }

        .section-title p {
            color: var(--muted);
            line-height: 1.65;
            margin: 16px 0 0;
            font-size: 17px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .feature-card {
            padding: 24px;
            border-radius: var(--radius);
            background: var(--card);
            border: 1px solid var(--line);
            min-height: 210px;
            transition: .22s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            background: var(--card-2);
            border-color: rgba(56,189,248,.35);
        }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            font-size: 24px;
            background: rgba(56,189,248,.12);
            border: 1px solid rgba(56,189,248,.20);
            margin-bottom: 16px;
        }

        .feature-card h3 {
            margin: 0;
            font-size: 20px;
            letter-spacing: -.02em;
        }

        .feature-card p {
            margin: 11px 0 0;
            color: var(--muted);
            line-height: 1.55;
            font-size: 15px;
        }

        .workflow {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            gap: 20px;
            align-items: stretch;
        }

        .workflow-card,
        .pricing-card {
            border-radius: 30px;
            border: 1px solid var(--line);
            background: rgba(255,255,255,.07);
            padding: 28px;
            box-shadow: 0 18px 50px rgba(0,0,0,.22);
        }

        .workflow-card h2 {
            margin: 0;
            font-size: clamp(28px, 3vw, 42px);
            letter-spacing: -.04em;
        }

        .workflow-card p {
            color: var(--muted);
            line-height: 1.65;
            margin: 16px 0 0;
        }

        .steps {
            display: grid;
            gap: 12px;
        }

        .step {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 14px;
            padding: 18px;
            border-radius: 22px;
            border: 1px solid var(--line);
            background: rgba(255,255,255,.06);
        }

        .step-number {
            width: 38px;
            height: 38px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-weight: 700;
            color: #031525;
            background: linear-gradient(135deg, #67e8f9, #22c55e);
        }

        .step h3 {
            margin: 0;
            font-size: 17px;
        }

        .step p {
            margin: 7px 0 0;
            color: var(--muted);
            line-height: 1.5;
            font-size: 14px;
        }

        .modules-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .module {
            padding: 16px;
            border-radius: 20px;
            border: 1px solid var(--line);
            background: rgba(255,255,255,.06);
        }

        .module strong {
            display: block;
            margin-top: 10px;
            font-size: 15px;
        }

        .module span {
            color: var(--muted-2);
            font-size: 13px;
            display: block;
            margin-top: 5px;
            line-height: 1.4;
        }

        .pricing-wrap {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            align-items: stretch;
        }

        .pricing-card.featured {
            background:
                linear-gradient(135deg, rgba(56,189,248,.14), rgba(34,197,94,.12)),
                rgba(255,255,255,.08);
            border-color: rgba(56,189,248,.32);
        }

        .pricing-card h3 {
            margin: 0;
            font-size: 26px;
            letter-spacing: -.03em;
        }

        .pricing-card p {
            color: var(--muted);
            line-height: 1.55;
        }

        .price {
            margin: 20px 0;
            font-size: 38px;
            font-weight: 700;
            letter-spacing: -.05em;
        }

        .price small {
            font-size: 15px;
            color: var(--muted-2);
            font-weight: 400;
        }

        .checklist {
            list-style: none;
            padding: 0;
            margin: 18px 0 0;
            display: grid;
            gap: 10px;
        }

        .checklist li {
            display: flex;
            gap: 10px;
            color: var(--muted);
            line-height: 1.45;
        }

        .checklist li::before {
            content: "✓";
            color: #86efac;
            font-weight: 700;
            flex: 0 0 auto;
        }

        .cta {
            padding: 64px 0 92px;
        }

        .cta-box {
            position: relative;
            overflow: hidden;
            border-radius: 34px;
            padding: 42px;
            border: 1px solid rgba(255,255,255,.16);
            background:
                radial-gradient(circle at 18% 10%, rgba(34,211,238,.28), transparent 36%),
                linear-gradient(135deg, rgba(37,99,235,.26), rgba(34,197,94,.13)),
                rgba(255,255,255,.08);
            box-shadow: var(--shadow);
        }

        .cta-box h2 {
            margin: 0;
            font-size: clamp(30px, 4vw, 52px);
            letter-spacing: -.05em;
            max-width: 820px;
        }

        .cta-box p {
            color: var(--muted);
            max-width: 760px;
            line-height: 1.65;
            font-size: 17px;
            margin: 16px 0 26px;
        }

        .footer {
            border-top: 1px solid rgba(255,255,255,.10);
            padding: 30px 0;
            color: var(--muted-2);
            font-size: 14px;
        }

        .footer-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .logo-shine {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            border-radius: 18px;
            padding: 8px 12px;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.12);
        }

        @keyframes pulseBrand {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 0 6px rgba(56,189,248,.10), 0 18px 40px rgba(37,99,235,.36);
            }
            50% {
                transform: scale(1.04);
                box-shadow: 0 0 0 10px rgba(56,189,248,.07), 0 24px 56px rgba(34,211,238,.34);
            }
        }

        @keyframes shineRightToLeft {
            0% {
                left: 130%;
                opacity: 0;
            }
            18% {
                opacity: .85;
            }
            42% {
                left: -70%;
                opacity: 0;
            }
            100% {
                left: -70%;
                opacity: 0;
            }
        }

        @media (max-width: 960px) {
            .hero-grid,
            .workflow,
            .pricing-wrap {
                grid-template-columns: 1fr;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .modules-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav {
                position: fixed;
                top: var(--header-h);
                left: 16px;
                right: 16px;
                display: none;
                flex-direction: column;
                align-items: stretch;
                padding: 12px;
                border-radius: 22px;
                border: 1px solid var(--line);
                background: rgba(5,8,22,.96);
                box-shadow: var(--shadow);
            }

            .nav.is-open {
                display: flex;
            }

            .nav a {
                border-radius: 14px;
                padding: 13px 14px;
            }

            .menu-btn {
                display: inline-flex;
            }
        }

        @media (max-width: 640px) {
            :root {
                --header-h: 72px;
            }

            .container {
                width: min(100% - 22px, 1160px);
            }

            .section {
                padding: 70px 0;
            }

            .hero {
                padding: 52px 0 46px;
                text-align: center;
            }

            .brand-mark {
                width: 42px;
                height: 42px;
                border-radius: 15px;
            }

            .brand-title {
                font-size: 17px;
            }

            .brand-subtitle {
                display: none;
            }

            .hero p {
                font-size: 16px;
            }

            .hero-actions {
                justify-content: center;
            }

            .btn {
                width: 100%;
                max-width: 330px;
                padding: 14px 16px;
            }

            .hero-stats {
                grid-template-columns: 1fr;
            }

            .features-grid,
            .modules-grid {
                grid-template-columns: 1fr;
            }

            .feature-card {
                min-height: auto;
                padding: 20px;
            }

            .phone-card {
                padding: 12px;
                border-radius: 26px;
            }

            .mock-window {
                border-radius: 22px;
            }

            .cta-box {
                padding: 28px 20px;
                text-align: center;
            }

            .footer-row {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="#inicio" aria-label="<?= htmlspecialchars($appName) ?>">
            <span class="brand-mark">
                <span class="brand-icon">📱</span>
            </span>
            <span class="brand-text">
                <span class="brand-title"><?= htmlspecialchars($appName) ?></span>
                <span class="brand-subtitle">Venda, conserto e gestão</span>
            </span>
        </a>

        <button class="menu-btn" type="button" id="menuBtn" aria-label="Abrir menu">
            ☰ Menu
        </button>

        <nav class="nav" id="mainNav">
            <a href="#funcionalidades">Funcionalidades</a>
            <a href="#fluxo">Fluxo</a>
            <a href="#modulos">Módulos</a>
            <a id="plano" href="#planos">Planos</a>
            <a class="btn btn-primary btn-shine" href="<?= htmlspecialchars($whatsappUrl) ?>" target="_blank" rel="noopener">
                Fale com a Bacuri
            </a>
        </nav>
    </div>
</header>

<main>
    <section class="hero" id="inicio">
        <div class="container hero-grid">
            <div>
                <div class="badge">⚡ Sistema completo para lojas de celulares</div>

                <h1>
                    Venda, conserte e controle sua loja com o
                    <span class="gradient-text">Celularia Express</span>
                </h1>

                <p>
                    Uma plataforma prática para gerenciar vendas, assistência técnica, ordens de serviço,
                    estoque, clientes, caixa, pagamentos e relatórios em um só lugar.
                </p>

                <div class="hero-actions">
                    <a class="btn btn-primary btn-shine" href="<?= htmlspecialchars($whatsappUrl) ?>" target="_blank" rel="noopener">
                        Quero conhecer o sistema
                    </a>
                    <a class="btn btn-secondary" href="#funcionalidades">
                        Ver funcionalidades
                    </a>
                </div>

                <div class="hero-stats">
                    <div class="stat">
                        <strong>PDV</strong>
                        <span>Venda rápida no balcão</span>
                    </div>
                    <div class="stat">
                        <strong>OS</strong>
                        <span>Consertos organizados</span>
                    </div>
                    <div class="stat">
                        <strong>Caixa</strong>
                        <span>Controle financeiro diário</span>
                    </div>
                </div>
            </div>

            <div class="phone-card">
                <div class="mock-window">
                    <div class="mock-top">
                        <div class="dots">
                            <span class="dot"></span>
                            <span class="dot"></span>
                            <span class="dot"></span>
                        </div>
                        <small>PDV Celularia</small>
                    </div>

                    <div class="mock-body">
                        <div class="mock-search">Buscar produto, peça, acessório ou cliente...</div>

                        <div class="mock-product">
                            <div>
                                <strong>Película 3D iPhone</strong>
                                <span>Acessórios · Estoque: 18</span>
                            </div>
                            <div class="mock-price">49,90</div>
                        </div>

                        <div class="mock-product">
                            <div>
                                <strong>Troca de Tela Samsung</strong>
                                <span>Serviço · OS em andamento</span>
                            </div>
                            <div class="mock-price">280,00</div>
                        </div>

                        <div class="mock-product">
                            <div>
                                <strong>Carregador Turbo USB-C</strong>
                                <span>Produto · Garantia registrada</span>
                            </div>
                            <div class="mock-price">69,90</div>
                        </div>

                        <div class="mock-cart">
                            <h3>Seu carrinho</h3>
                            <div class="mock-row">
                                <span>2 itens</span>
                                <span>119,80</span>
                            </div>
                            <div class="mock-row">
                                <span>Serviço técnico</span>
                                <span>280,00</span>
                            </div>
                            <div class="mock-total">
                                <span>Total</span>
                                <span>399,80</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="funcionalidades">
        <div class="container">
            <div class="section-title">
                <div class="eyebrow">Funcionalidades</div>
                <h2>Controle completo da operação</h2>
                <p>
                    O Celularia Express foi pensado para lojas que vendem celulares, acessórios,
                    peças e também trabalham com manutenção e assistência técnica.
                </p>
            </div>

            <div class="features-grid">
                <article class="feature-card">
                    <div class="feature-icon">🧾</div>
                    <h3>PDV rápido</h3>
                    <p>Venda produtos, acessórios, peças e serviços com carrinho simples, total automático e baixa de estoque.</p>
                </article>

                <article class="feature-card">
                    <div class="feature-icon">🛠️</div>
                    <h3>Ordens de serviço</h3>
                    <p>Cadastre aparelhos, defeitos, diagnóstico, orçamento, status do reparo e entrega ao cliente.</p>
                </article>

                <article class="feature-card">
                    <div class="feature-icon">📦</div>
                    <h3>Estoque organizado</h3>
                    <p>Controle celulares, acessórios, películas, capas, carregadores, peças e componentes técnicos.</p>
                </article>

                <article class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3>Caixa diário</h3>
                    <p>Acompanhe abertura, movimentações, vendas, pagamentos, retirada, reforço e fechamento do caixa.</p>
                </article>

                <article class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3>Clientes e histórico</h3>
                    <p>Consulte compras, consertos, garantias, contatos e histórico de atendimento por cliente.</p>
                </article>

                <article class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Relatórios</h3>
                    <p>Veja vendas, serviços realizados, produtos mais vendidos, formas de pagamento e desempenho da loja.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section" id="fluxo">
        <div class="container workflow">
            <div class="workflow-card">
                <div class="eyebrow">Fluxo inteligente</div>
                <h2>Da entrada do aparelho até a venda final.</h2>
                <p>
                    O sistema ajuda sua equipe a não perder informações importantes.
                    Cada atendimento pode virar venda, ordem de serviço, orçamento,
                    garantia ou histórico para futuras consultas.
                </p>

                <ul class="checklist">
                    <li>Cadastro de cliente com WhatsApp.</li>
                    <li>Registro do aparelho, problema informado e estado físico.</li>
                    <li>Controle de status da OS: recebido, em análise, aprovado, pronto e entregue.</li>
                    <li>Venda no PDV com produtos, peças, serviços e formas de pagamento.</li>
                </ul>
            </div>

            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div>
                        <h3>Atendimento inicial</h3>
                        <p>Cadastre o cliente, aparelho, defeito relatado e observações importantes.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">2</div>
                    <div>
                        <h3>Diagnóstico e orçamento</h3>
                        <p>Informe peças, serviços, valor, prazo e condição para aprovação do cliente.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">3</div>
                    <div>
                        <h3>Execução do conserto</h3>
                        <p>Acompanhe status, responsável, conclusão técnica e controle de peças usadas.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">4</div>
                    <div>
                        <h3>Pagamento e entrega</h3>
                        <p>Finalize no caixa, registre pagamento, garantia e histórico completo do atendimento.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="modulos">
        <div class="container">
            <div class="section-title">
                <div class="eyebrow">Módulos do sistema</div>
                <h2>Tudo que uma loja de celulares precisa</h2>
                <p>
                    Uma base simples, funcional e pronta para evoluir conforme sua operação crescer.
                </p>
            </div>

            <div class="modules-grid">
                <div class="module">
                    <div>📱</div>
                    <strong>Produtos</strong>
                    <span>Celulares, peças, acessórios e serviços.</span>
                </div>

                <div class="module">
                    <div>🛒</div>
                    <strong>PDV</strong>
                    <span>Carrinho, busca, pagamento e impressão.</span>
                </div>

                <div class="module">
                    <div>🧰</div>
                    <strong>Assistência</strong>
                    <span>OS, defeitos, diagnóstico e garantia.</span>
                </div>

                <div class="module">
                    <div>👤</div>
                    <strong>Clientes</strong>
                    <span>Contato, histórico, compras e aparelhos.</span>
                </div>

                <div class="module">
                    <div>💳</div>
                    <strong>Pagamentos</strong>
                    <span>Dinheiro, pix, cartão e conta a prazo.</span>
                </div>

                <div class="module">
                    <div>📦</div>
                    <strong>Estoque</strong>
                    <span>Entradas, saídas e alertas de quantidade.</span>
                </div>

                <div class="module">
                    <div>🔐</div>
                    <strong>Usuários</strong>
                    <span>Permissões para admin, vendedor e técnico.</span>
                </div>

                <div class="module">
                    <div>📈</div>
                    <strong>Relatórios</strong>
                    <span>Resultados, caixa, vendas e serviços.</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="planos">
        <div class="container">
            <div class="section-title">
                <div class="eyebrow">Implantação</div>
                <h2>Um sistema sob medida para sua operação</h2>
                <p>
                    Ideal para lojas que precisam sair do controle manual e profissionalizar
                    vendas, assistência, estoque e caixa.
                </p>
            </div>

            <div class="pricing-wrap">
                <article class="pricing-card">
                    <h3>Essencial</h3>
                    <p>Para lojas que precisam organizar vendas, produtos, clientes e caixa.</p>

                    <div class="price">PDV + Estoque</div>

                    <ul class="checklist">
                        <li>Cadastro de produtos e serviços.</li>
                        <li>PDV com carrinho e formas de pagamento.</li>
                        <li>Controle de clientes.</li>
                        <li>Relatório de vendas.</li>
                    </ul>
                </article>

                <article class="pricing-card featured">
                    <h3>Completo</h3>
                    <p>Para lojas que vendem e também fazem manutenção de celulares.</p>

                    <div class="price">PDV + OS <small>+ assistência técnica</small></div>

                    <ul class="checklist">
                        <li>Tudo do plano essencial.</li>
                        <li>Ordens de serviço completas.</li>
                        <li>Controle de aparelhos, defeitos e garantias.</li>
                        <li>Caixa, relatórios e histórico do cliente.</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <div class="cta-box">
                <h2>Transforme sua loja de celulares em uma operação mais profissional.</h2>
                <p>
                    Fale com a Bacuri Digital e veja como o Celularia Express pode ser implantado
                    para controlar vendas, consertos, estoque, caixa e atendimento.
                </p>

                <a class="btn btn-primary btn-shine" href="<?= htmlspecialchars($whatsappUrl) ?>" target="_blank" rel="noopener">
                    Chamar no WhatsApp
                </a>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer-row">
        <div class="logo-shine">
            <?= htmlspecialchars($appName) ?> · <?= htmlspecialchars($brandName) ?>
        </div>

        <div>
            © <?= date('Y') ?> <?= htmlspecialchars($brandName) ?>. Todos os direitos reservados.
        </div>
    </div>
</footer>

<script>
    const menuBtn = document.getElementById('menuBtn');
    const mainNav = document.getElementById('mainNav');

    if (menuBtn && mainNav) {
        menuBtn.addEventListener('click', () => {
            mainNav.classList.toggle('is-open');
        });

        mainNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mainNav.classList.remove('is-open');
            });
        });
    }
</script>

</body>
</html>