<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sedang Dalam Pemeliharaan — Maro Adventure</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0EA5E9;
            --primary-dark: #0369A1;
            --navy: #0C4A6E;
            --sky-soft: #E0F2FE;
            --text: #1E293B;
            --muted: #64748B;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--text);
            background: linear-gradient(155deg, #072A40 0%, #0C4A6E 45%, #0369A1 80%, #0EA5E9 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient background glows */
        .bg-glow {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.28;
            pointer-events: none;
            z-index: 0;
        }
        .bg-glow-1 {
            width: 420px;
            height: 420px;
            background: #38BDF8;
            top: -120px;
            right: -100px;
        }
        .bg-glow-2 {
            width: 360px;
            height: 360px;
            background: #7DD3FC;
            bottom: 40px;
            left: -120px;
        }

        /* Mountain silhouette at bottom */
        .mountain-bg {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 220px;
            pointer-events: none;
            z-index: 0;
            opacity: 0.35;
        }

        .card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 580px;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 28px;
            padding: 44px 38px 36px;
            text-align: center;
            box-shadow: 0 24px 64px rgba(7, 42, 64, 0.35);
            animation: fadeUp 0.6s ease-out both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Poppins', system-ui, sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.04em;
            color: var(--navy);
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .brand-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary);
        }

        .icon-wrap {
            width: 92px;
            height: 92px;
            margin: 0 auto 22px;
            border-radius: 24px;
            background: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(14, 165, 233, 0.18);
            position: relative;
        }

        .icon-wrap svg {
            width: 48px;
            height: 48px;
            color: var(--primary-dark);
        }

        .gear-badge {
            position: absolute;
            right: -6px;
            bottom: -6px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.4);
        }

        .gear-badge svg {
            width: 18px;
            height: 18px;
            color: #fff;
            animation: spin 7s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: #FEF3C7;
            color: #92400E;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.03em;
            margin-bottom: 16px;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #F59E0B;
            animation: pulse 1.6s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.45); opacity: 0.45; }
        }

        h1 {
            font-family: 'Poppins', system-ui, sans-serif;
            font-size: 1.7rem;
            font-weight: 700;
            line-height: 1.3;
            color: var(--navy);
            margin-bottom: 12px;
        }

        .subtitle {
            font-size: 0.96rem;
            line-height: 1.7;
            color: var(--muted);
            max-width: 460px;
            margin: 0 auto 24px;
        }

        .progress-track {
            width: 100%;
            max-width: 340px;
            height: 6px;
            margin: 0 auto 24px;
            border-radius: 999px;
            background: var(--sky-soft);
            overflow: hidden;
        }

        .progress-bar {
            width: 45%;
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--primary-dark), var(--primary), #38BDF8);
            animation: slide 2.2s ease-in-out infinite;
        }

        @keyframes slide {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(300%); }
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 28px;
        }

        .info-chip {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 12px 10px;
        }

        .info-chip strong {
            display: block;
            font-size: 0.8rem;
            color: var(--navy);
            margin-bottom: 2px;
        }

        .info-chip span {
            font-size: 0.74rem;
            color: var(--muted);
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 999px;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #fff;
            box-shadow: 0 8px 20px rgba(14, 165, 233, 0.3);
        }

        .btn-primary:hover {
            box-shadow: 0 12px 24px rgba(14, 165, 233, 0.4);
        }

        .btn-whatsapp {
            background: #ECFDF5;
            color: #047857;
            border: 1px solid #A7F3D0;
        }

        .btn-whatsapp:hover {
            background: #D1FAE5;
        }

        .footer-note {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #E2E8F0;
            font-size: 0.78rem;
            color: #94A3B8;
        }

        @media (max-width: 540px) {
            .card {
                padding: 32px 22px 26px;
                border-radius: 22px;
            }
            h1 {
                font-size: 1.38rem;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="bg-glow bg-glow-1"></div>
    <div class="bg-glow bg-glow-2"></div>

    <!-- Layered Mountain Silhouette -->
    <svg class="mountain-bg" viewBox="0 0 1440 220" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M0,220 L0,150 L180,75 L340,140 L540,40 L760,130 L960,55 L1180,145 L1340,85 L1440,120 L1440,220 Z" fill="#072A40"/>
        <path d="M0,220 L0,175 L240,115 L440,170 L680,85 L890,165 L1120,105 L1320,165 L1440,145 L1440,220 Z" fill="#041C2C" opacity="0.75"/>
    </svg>

    <main class="card" role="main">
        <div class="brand">
            <span class="brand-dot"></span>
            Maro Adventure
        </div>

        <div class="icon-wrap" aria-hidden="true">
            <!-- Mountain Icon -->
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 19h18L14.5 6.5a1 1 0 0 0-1.7 0L9.5 12l-2-3a1 1 0 0 0-1.65.05L3 19z"/>
                <path d="M9.5 12l2.5 3.5"/>
            </svg>
            <!-- Rotating Gear Badge -->
            <div class="gear-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.01a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h.01a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.01a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                </svg>
            </div>
        </div>

        <div class="status-pill">
            <span class="pulse-dot"></span>
            MAINTENANCE MODE &bull; 503
        </div>

        <h1>Website Sedang Dalam Pemeliharaan</h1>

        <p class="subtitle">
            Kami sedang melakukan pembaruan dan peningkatan sistem agar pengalaman merencanakan petualangan Anda bersama <strong>Maro Adventure</strong> menjadi lebih cepat dan nyaman. Silakan kembali beberapa saat lagi.
        </p>

        <div class="progress-track" aria-hidden="true">
            <div class="progress-bar"></div>
        </div>

        <div class="info-grid">
            <div class="info-chip">
                <strong>Upgrade Sistem</strong>
                <span>Performa &amp; fitur baru</span>
            </div>
            <div class="info-chip">
                <strong>Data Aman</strong>
                <span>Pesanan tetap terjaga</span>
            </div>
            <div class="info-chip">
                <strong>Segera Kembali</strong>
                <span>Mohon tunggu sebentar</span>
            </div>
        </div>

        <div class="actions">
            <button type="button" class="btn btn-primary" onclick="window.location.reload()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12a9 9 0 1 1-2.64-6.36L21 8"/>
                    <path d="M21 3v5h-5"/>
                </svg>
                Muat Ulang Halaman
            </button>

            <a href="https://wa.me/6285894535172?text=Halo%20Maro%20Adventure%2C%20saya%20butuh%20bantuan%20saat%20website%20sedang%20maintenance." target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                </svg>
                Hubungi Admin WhatsApp
            </a>
        </div>

        <div class="footer-note">
            &copy; {{ date('Y') }} Maro Adventure Indonesia. Terima kasih atas kesabaran Anda.
        </div>
    </main>
</body>
</html>
