<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ebook Personalizado - {{ $email }}</title>
    <style>
        /* ============================================
           ESTILOS BASE DEL PDF
           ============================================ */
        @page {
            margin: 2.5cm 2cm 3cm 2cm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11pt;
            line-height: 1.7;
            color: #1a1a2e;
            margin: 0;
            padding: 0;
        }

        /* ============================================
           MARCA DE AGUA EN CADA PÁGINA
           ============================================ */
        .watermark {
            position: fixed;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-35deg);
            font-size: 48pt;
            color: rgba(99, 102, 241, 0.06);
            white-space: nowrap;
            z-index: -1;
            letter-spacing: 3px;
            font-weight: bold;
        }

        /* ============================================
           PIE DE PÁGINA CON EMAIL
           ============================================ */
        .footer {
            position: fixed;
            bottom: -2cm;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 7.5pt;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }

        .footer .email-tag {
            color: #6366f1;
            font-weight: bold;
        }

        /* ============================================
           PORTADA
           ============================================ */
        .cover {
            text-align: center;
            padding-top: 6cm;
            page-break-after: always;
        }

        .cover .brand-line {
            display: inline-block;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            border-radius: 2px;
            margin-bottom: 30px;
        }

        .cover h1 {
            font-size: 28pt;
            color: #1e1b4b;
            margin: 0 0 15px 0;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .cover .subtitle {
            font-size: 13pt;
            color: #6366f1;
            margin-bottom: 40px;
            font-weight: 600;
        }

        .cover .meta {
            font-size: 9pt;
            color: #64748b;
            margin-top: 60px;
            line-height: 2;
        }

        .cover .meta strong {
            color: #334155;
        }

        .cover .user-badge {
            display: inline-block;
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 6px;
            padding: 12px 24px;
            margin-top: 30px;
            font-size: 9pt;
        }

        .cover .user-badge .label {
            color: #64748b;
            font-size: 7pt;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 4px;
        }

        .cover .user-badge .email {
            color: #4f46e5;
            font-weight: bold;
            font-size: 11pt;
        }

        /* ============================================
           CAPÍTULOS
           ============================================ */
        .chapter {
            page-break-before: always;
        }

        .chapter-header {
            border-bottom: 3px solid #6366f1;
            padding-bottom: 12px;
            margin-bottom: 25px;
        }

        .chapter-header .chapter-number {
            font-size: 8pt;
            color: #6366f1;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .chapter-header h2 {
            font-size: 18pt;
            color: #1e1b4b;
            margin: 5px 0 0 0;
            line-height: 1.3;
        }

        /* ============================================
           CONTENIDO
           ============================================ */
        h3 {
            font-size: 13pt;
            color: #4f46e5;
            margin: 25px 0 10px 0;
            border-left: 3px solid #6366f1;
            padding-left: 12px;
        }

        p {
            margin: 0 0 12px 0;
            text-align: justify;
        }

        ul {
            margin: 10px 0 15px 0;
            padding-left: 25px;
        }

        ul li {
            margin-bottom: 6px;
            padding-left: 5px;
        }

        ul li::marker {
            color: #6366f1;
        }

        strong {
            color: #1e1b4b;
        }

        /* ============================================
           AVISO LEGAL
           ============================================ */
        .legal-page {
            page-break-before: always;
            padding-top: 3cm;
        }

        .legal-page h2 {
            font-size: 16pt;
            color: #1e1b4b;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .legal-page p {
            font-size: 9pt;
            color: #475569;
            line-height: 1.8;
        }

        .legal-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 6px;
            padding: 15px 20px;
            margin: 20px 0;
            font-size: 9pt;
        }

        .legal-box strong {
            color: #dc2626;
        }
    </style>
</head>
<body>

    {{-- ============================================
         MARCA DE AGUA (se repite en todas las páginas)
         ============================================ --}}
    <div class="watermark">Uso personal — {{ $email }}</div>

    {{-- ============================================
         PIE DE PÁGINA
         ============================================ --}}
    <div class="footer">
        Documento generado exclusivamente para <span class="email-tag">{{ $email }}</span>
        · Uso personal · Prohibida su redistribución · © {{ date('Y') }} Gigitals
    </div>

    {{-- ============================================
         PORTADA
         ============================================ --}}
    <div class="cover">
        <div class="brand-line"></div>
        <h1>Guía Completa de<br>Marketing Digital</h1>
        <div class="subtitle">Estrategias probadas para hacer crecer tu negocio</div>

        <div class="meta">
            <strong>Autor:</strong> Gigitals<br>
            <strong>Edición:</strong> 2.0 — Abril 2026<br>
            <strong>Páginas:</strong> {{ count($chapters) + 2 }}
        </div>

        <div class="user-badge">
            <div class="label">Licencia personal para</div>
            <div class="email">{{ $email }}</div>
        </div>
    </div>

    {{-- ============================================
         CAPÍTULOS
         ============================================ --}}
    @foreach ($chapters as $index => $chapter)
        <div class="chapter">
            <div class="chapter-header">
                <div class="chapter-number">Capítulo {{ $index + 1 }}</div>
                <h2>{{ preg_replace('/^Capítulo \d+:\s*/', '', $chapter['title']) }}</h2>
            </div>
            <div class="chapter-content">
                {!! $chapter['content'] !!}
            </div>
        </div>
    @endforeach

    {{-- ============================================
         AVISO LEGAL
         ============================================ --}}
    <div class="legal-page">
        <h2>Aviso Legal y Condiciones de Uso</h2>

        <p>Este documento ha sido generado de forma personalizada y exclusiva para
        <strong>{{ $user->name }}</strong> ({{ $email }}).
        Contiene marcas de identificación únicas que vinculan esta copia con su titular.</p>

        <div class="legal-box">
            <strong>⚠ Prohibida la redistribución.</strong><br>
            Este ebook es para uso personal e intransferible. Queda prohibida su copia,
            distribución, reventa o publicación total o parcial sin autorización expresa
            del autor. El incumplimiento de estas condiciones podrá dar lugar a acciones legales.
        </div>

        <p>Todos los derechos reservados © {{ date('Y') }} Gigitals.
        Para consultas sobre licencias comerciales o permisos especiales, contacta a
        <strong>soporte@gigitals.com</strong>.</p>

        <p style="margin-top: 30px; font-size: 8pt; color: #94a3b8; text-align: center;">
            Generado el {{ now()->format('d/m/Y H:i:s') }} · ID: {{ strtoupper(substr(md5($email . now()->timestamp), 0, 12)) }}
        </p>
    </div>

</body>
</html>
