<?php
$githubUrl = 'https://github.com/miaseemann/taskpilot';
$expoPreviewUrl = 'https://expo.dev/preview/update?message=erste+preview+version&updateRuntimeVersion=1.0.0&createdAt=2026-06-03T12%3A25%3A55.300Z&slug=exp&projectId=4a513f1e-0639-4b52-b9d1-02dfde78217c&group=4e805c43-cdb6-4351-9b4e-5baef163dc81';
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>TaskPilot API · React Native Demo Backend</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TaskPilot API ist ein CodeIgniter 4 Demo-Backend mit Login, Bearer Token, Refresh Token, JSON Storage, Swagger und Aufgaben-CRUD für React Native.">

    <style>
        * {
            box-sizing: border-box;
        }

        :root {
            --bg: #0f172a;
            --bg-dark: #020617;
            --card: rgba(15, 23, 42, 0.74);
            --card-light: rgba(255, 255, 255, 0.07);
            --border: rgba(255, 255, 255, 0.13);
            --text: #ffffff;
            --muted: #cbd5e1;
            --soft: #94a3b8;
            --cyan: #22d3ee;
            --cyan-soft: #67e8f9;
            --purple: #a78bfa;
            --pink: #f472b6;
            --green: #86efac;
            --orange: #fbbf24;
            --red: #fb7185;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(124, 58, 237, 0.65) 0, transparent 34%),
                radial-gradient(circle at bottom right, rgba(6, 182, 212, 0.55) 0, transparent 34%),
                radial-gradient(circle at center, rgba(244, 114, 182, 0.16) 0, transparent 38%),
                var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255,255,255,0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.035) 1px, transparent 1px);
            background-size: 42px 42px;
            mask-image: linear-gradient(to bottom, black, transparent 85%);
        }

        a {
            color: inherit;
        }

        .nav {
            position: relative;
            z-index: 2;
            width: 100%;
            padding: 24px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 22px;
            font-weight: 900;
            letter-spacing: 0.5px;
        }

        .logo span {
            color: var(--cyan);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: 0.2s;
        }

        .nav-links a:hover {
            color: var(--cyan);
        }

        .nav-button {
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid rgba(34, 211, 238, 0.35);
            background: rgba(34, 211, 238, 0.08);
        }

        .hero {
            position: relative;
            z-index: 1;
            min-height: calc(100vh - 90px);
            padding: 60px 8% 40px;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            align-items: center;
            gap: 48px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            border: 1px solid rgba(34, 211, 238, 0.42);
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.64);
            color: var(--cyan-soft);
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 24px;
            box-shadow: 0 0 30px rgba(34, 211, 238, 0.12);
        }

        .badge::before {
            content: "";
            width: 9px;
            height: 9px;
            border-radius: 999px;
            background: var(--green);
            box-shadow: 0 0 16px var(--green);
        }

        h1 {
            font-size: clamp(44px, 7vw, 86px);
            line-height: 0.94;
            margin: 0 0 24px;
            letter-spacing: -2.5px;
        }

        h1 span {
            background: linear-gradient(90deg, var(--cyan), var(--purple), var(--pink));
            -webkit-background-clip: text;
            color: transparent;
        }

        .subtitle {
            max-width: 700px;
            color: var(--muted);
            font-size: 19px;
            line-height: 1.7;
            margin: 0 0 36px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 30px;
        }

        .btn {
            padding: 15px 22px;
            border-radius: 15px;
            font-weight: 900;
            text-decoration: none;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--cyan);
            color: var(--bg-dark);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 35px rgba(34, 211, 238, 0.36);
        }

        .btn-secondary {
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            background: rgba(255,255,255,0.065);
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.12);
            transform: translateY(-3px);
        }

        .btn-github {
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(2, 6, 23, 0.65);
            color: #fff;
        }

        .btn-github:hover {
            background: rgba(255,255,255,0.12);
            transform: translateY(-3px);
        }

        .mini-info {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pill {
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255,255,255,0.075);
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--muted);
            font-size: 14px;
            font-weight: 800;
        }

        .card {
            position: relative;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 30px;
            padding: 28px;
            backdrop-filter: blur(18px);
            box-shadow: 0 30px 90px rgba(0,0,0,0.38);
        }

        .card::before {
            content: "";
            position: absolute;
            inset: -1px;
            border-radius: 30px;
            padding: 1px;
            background: linear-gradient(135deg, rgba(34,211,238,0.55), rgba(167,139,250,0.22), rgba(244,114,182,0.4));
            -webkit-mask:
                linear-gradient(#000 0 0) content-box,
                linear-gradient(#000 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        .terminal {
            background: var(--bg-dark);
            border-radius: 22px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .terminal-top {
            padding: 14px;
            background: #111827;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 999px;
            background: #ef4444;
        }

        .dot:nth-child(2) {
            background: #f59e0b;
        }

        .dot:nth-child(3) {
            background: #22c55e;
        }

        .terminal-title {
            margin-left: 10px;
            color: var(--soft);
            font-size: 13px;
            font-weight: 800;
        }

        pre {
            margin: 0;
            padding: 24px;
            color: #a7f3d0;
            font-size: 14px;
            line-height: 1.75;
            overflow-x: auto;
        }

        .section {
            position: relative;
            z-index: 1;
            padding: 40px 8%;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .feature {
            background: var(--card-light);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 24px;
            min-height: 160px;
            transition: 0.2s;
        }

        .feature:hover {
            transform: translateY(-4px);
            background: rgba(255,255,255,0.095);
        }

        .feature-icon {
            font-size: 28px;
            margin-bottom: 14px;
        }

        .feature h3 {
            margin: 0 0 10px;
            color: var(--cyan-soft);
            font-size: 21px;
        }

        .feature p {
            margin: 0;
            color: var(--muted);
            line-height: 1.55;
        }

        .app-preview {
            position: relative;
            z-index: 1;
            padding: 60px 8% 40px;
        }

        .app-preview-box {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 34px;
            align-items: center;
            background: rgba(255,255,255,0.075);
            border: 1px solid rgba(255,255,255,0.11);
            border-radius: 34px;
            padding: 34px;
            backdrop-filter: blur(14px);
            box-shadow: 0 30px 90px rgba(0,0,0,0.24);
        }

        .app-preview h2,
        .docs-box h2 {
            margin: 0 0 12px;
            font-size: clamp(30px, 4vw, 46px);
            letter-spacing: -1.2px;
        }

        .app-preview p,
        .docs-box p {
            margin: 0;
            color: var(--muted);
            line-height: 1.65;
            max-width: 760px;
        }

        .preview-meta {
            margin-top: 24px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .preview-stat {
            background: rgba(2, 6, 23, 0.45);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 18px;
            padding: 16px;
        }

        .preview-stat span {
            display: block;
            color: var(--soft);
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .preview-stat strong {
            color: #fff;
            font-size: 18px;
        }

        .qr-card {
            background: rgba(2, 6, 23, 0.62);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 28px;
            padding: 22px;
            text-align: center;
        }

        .qr-card img {
            width: 220px;
            max-width: 100%;
            height: auto;
            border-radius: 22px;
            background: #fff;
            padding: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.34);
        }

        .qr-card h3 {
            margin: 18px 0 8px;
            color: #fff;
            font-size: 22px;
        }

        .qr-card p {
            font-size: 14px;
            color: var(--soft);
            margin-bottom: 18px;
        }

        .docs {
            padding: 50px 8% 90px;
        }

        .docs-box {
            background: rgba(255,255,255,0.075);
            border: 1px solid rgba(255,255,255,0.11);
            border-radius: 30px;
            padding: 30px;
            backdrop-filter: blur(14px);
        }

        .docs-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 24px;
        }

        .route-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-top: 24px;
        }

        .route {
            background: rgba(2, 6, 23, 0.55);
            border: 1px solid rgba(255,255,255,0.09);
            border-radius: 18px;
            padding: 16px;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 12px;
            overflow-x: auto;
        }

        .method {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 76px;
            padding: 7px 10px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 900;
            color: var(--bg-dark);
            background: var(--cyan);
        }

        .method.post {
            background: var(--green);
        }

        .method.put {
            background: var(--orange);
        }

        .method.delete {
            background: var(--pink);
        }

        code {
            color: #e2e8f0;
            font-size: 14px;
        }

        .footer {
            position: relative;
            z-index: 1;
            padding: 34px 8%;
            color: var(--soft);
            border-top: 1px solid rgba(255,255,255,0.08);
            background: rgba(2, 6, 23, 0.35);
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
        }

        .footer-links {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: var(--muted);
            text-decoration: none;
            font-weight: 800;
            transition: 0.2s;
        }

        .footer-links a:hover {
            color: var(--cyan);
        }

        @media (max-width: 980px) {
            .hero {
                grid-template-columns: 1fr;
                padding-top: 30px;
            }

            .features {
                grid-template-columns: 1fr 1fr;
            }

            .app-preview-box {
                grid-template-columns: 1fr;
            }

            .preview-meta {
                grid-template-columns: 1fr;
            }

            .route-grid {
                grid-template-columns: 1fr;
            }

            .docs-head {
                display: block;
            }

            .docs-head .btn {
                margin-top: 20px;
            }
        }

        @media (max-width: 680px) {
            .nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
            }

            .nav-links {
                gap: 12px;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }

            .card {
                padding: 18px;
            }

            .app-preview-box,
            .docs-box {
                padding: 22px;
            }

            pre {
                font-size: 12px;
            }

            .route {
                align-items: flex-start;
                flex-direction: column;
            }

            .footer-inner {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<nav class="nav">
    <div class="logo">Task<span>Pilot</span> API</div>

    <div class="nav-links">
        <a href="<?= site_url('swagger') ?>">Swagger</a>
        <a href="<?= site_url('api-docs.json') ?>">OpenAPI JSON</a>
        <a href="#app">App Preview</a>
        <a href="#endpunkte">Endpunkte</a>
        <a href="<?= esc($githubUrl) ?>" target="_blank" rel="noopener noreferrer">GitHub</a>
        <a class="nav-button" href="<?= esc($expoPreviewUrl) ?>" target="_blank" rel="noopener noreferrer">App öffnen</a>
    </div>
</nav>

<main class="hero">
    <section>
        <div class="badge">Live auf taskpilot.mia.bio</div>

        <h1>
            API gebaut. <br>
            App <span>live.</span>
        </h1>

        <p class="subtitle">
            TaskPilot ist ein kompaktes Demo-Projekt aus CodeIgniter 4 Backend und React-Native-App.
            Mit Registrierung, Login, Access Token, Refresh Token, geschützten Routen und Aufgaben-CRUD.
            Die API läuft ohne Datenbank und speichert Daten sauber in JSON-Dateien.
        </p>

        <div class="actions">
            <a class="btn btn-primary" href="<?= esc($expoPreviewUrl) ?>" target="_blank" rel="noopener noreferrer">
                📱 App Preview öffnen
            </a>

            <a class="btn btn-secondary" href="<?= site_url('swagger') ?>">
                Swagger öffnen
            </a>

            <a class="btn btn-github" href="<?= esc($githubUrl) ?>" target="_blank" rel="noopener noreferrer">
                GitHub Repo
            </a>
        </div>

        <div class="mini-info">
            <span class="pill">Demo Login: mia@test.de</span>
            <span class="pill">Passwort: 12345678</span>
            <span class="pill">Auth: Access + Refresh Token</span>
        </div>
    </section>

    <section class="card">
        <div class="terminal">
            <div class="terminal-top">
                <span class="dot"></span>
                <span class="dot"></span>
                <span class="dot"></span>
                <span class="terminal-title">taskpilot-project.json</span>
            </div>

<pre>{
  "name": "TaskPilot",
  "api": "https://taskpilot.mia.bio",
  "app_preview": "Expo Update",
  "backend": "CodeIgniter 4",
  "mobile": "Expo React Native",
  "storage": "JSON files",
  "auth": [
    "register",
    "login",
    "access_token",
    "refresh_token",
    "logout"
  ],
  "qr": "/qr.svg",
  "status": "online 🚀"
}</pre>
        </div>
    </section>
</main>

<section class="section">
    <div class="features">
        <div class="feature">
            <div class="feature-icon">🔐</div>
            <h3>Auth</h3>
            <p>Registrierung, Login, Access Token, Refresh Token und Logout über eine sichere JSON-API.</p>
        </div>

        <div class="feature">
            <div class="feature-icon">✅</div>
            <h3>CRUD</h3>
            <p>Aufgaben erstellen, anzeigen, bearbeiten und löschen. Perfekt für eine mobile Demo-App.</p>
        </div>

        <div class="feature">
            <div class="feature-icon">📘</div>
            <h3>Swagger</h3>
            <p>Automatisch generierte API-Dokumentation über PHP Attributes und OpenAPI.</p>
        </div>

        <div class="feature">
            <div class="feature-icon">📱</div>
            <h3>Expo App</h3>
            <p>Die React-Native-App kann direkt über den QR-Code oder den Expo-Preview-Link geöffnet werden.</p>
        </div>
    </div>
</section>

<section class="app-preview" id="app">
    <div class="app-preview-box">
        <div>
            <div class="badge">Expo Preview Version</div>

            <h2>Scanne den QR-Code und teste die App.</h2>

            <p>
                Die TaskPilot-App verbindet sich direkt mit der Live-API auf
                <strong> taskpilot.mia.bio</strong>. Du kannst Registrierung, Login,
                Dashboard und Aufgaben-CRUD direkt auf dem Smartphone testen.
            </p>

            <div class="actions" style="margin-top: 28px;">
                <a class="btn btn-primary" href="<?= esc($expoPreviewUrl) ?>" target="_blank" rel="noopener noreferrer">
                    App Preview öffnen
                </a>

                <a class="btn btn-github" href="<?= esc($githubUrl) ?>" target="_blank" rel="noopener noreferrer">
                    GitHub Repo ansehen
                </a>
            </div>

            <div class="preview-meta">
                <div class="preview-stat">
                    <span>Runtime</span>
                    <strong>1.0.0</strong>
                </div>

                <div class="preview-stat">
                    <span>Preview</span>
                    <strong>erste Version</strong>
                </div>

                <div class="preview-stat">
                    <span>Stack</span>
                    <strong>Expo + CI4</strong>
                </div>
            </div>
        </div>

        <div class="qr-card">
            <a href="<?= esc($expoPreviewUrl) ?>" target="_blank" rel="noopener noreferrer">
                <img src="<?= base_url('qr.svg') ?>" alt="QR-Code zur TaskPilot Expo Preview">
            </a>

            <h3>TaskPilot App</h3>

            <p>
                QR-Code scannen oder klicken, um die Expo Preview zu öffnen.
            </p>

            <a class="btn btn-secondary" href="<?= esc($expoPreviewUrl) ?>" target="_blank" rel="noopener noreferrer">
                Preview öffnen
            </a>
        </div>
    </div>
</section>

<section class="docs" id="endpunkte">
    <div class="docs-box">
        <div class="docs-head">
            <div>
                <h2>API Endpunkte</h2>
                <p>
                    Die API ist bewusst klein gehalten, aber vollständig genug für eine echte mobile Demo:
                    Registrierung, Login, Token-Flow und geschütztes Aufgaben-CRUD.
                </p>
            </div>

            <a class="btn btn-secondary" href="<?= site_url('swagger') ?>">
                Direkt in Swagger testen
            </a>
        </div>

        <div class="route-grid">
            <div class="route">
                <span class="method post">POST</span>
                <code>/api/register</code>
            </div>

            <div class="route">
                <span class="method post">POST</span>
                <code>/api/login</code>
            </div>

            <div class="route">
                <span class="method post">POST</span>
                <code>/api/refresh</code>
            </div>

            <div class="route">
                <span class="method post">POST</span>
                <code>/api/logout</code>
            </div>

            <div class="route">
                <span class="method">GET</span>
                <code>/api/tasks</code>
            </div>

            <div class="route">
                <span class="method">GET</span>
                <code>/api/tasks/{id}</code>
            </div>

            <div class="route">
                <span class="method post">POST</span>
                <code>/api/tasks</code>
            </div>

            <div class="route">
                <span class="method put">PUT</span>
                <code>/api/tasks/{id}</code>
            </div>

            <div class="route">
                <span class="method delete">DELETE</span>
                <code>/api/tasks/{id}</code>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="footer-inner">
        <div>
            TaskPilot API · CodeIgniter 4 · JSON Storage · Swagger/OpenAPI · Expo React Native Demo App.
        </div>

        <div class="footer-links">
            <a href="<?= site_url('impressum') ?>">Impressum</a>
            <a href="<?= site_url('datenschutz') ?>">Datenschutz</a>
            <a href="<?= site_url('swagger') ?>">Swagger</a>
            <a href="<?= esc($githubUrl) ?>" target="_blank" rel="noopener noreferrer">GitHub</a>
            <a href="<?= esc($expoPreviewUrl) ?>" target="_blank" rel="noopener noreferrer">App Preview</a>
        </div>
    </div>
</footer>

</body>
</html>