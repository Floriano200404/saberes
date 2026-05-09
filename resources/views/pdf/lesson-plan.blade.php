<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Planejamento — {{ $plano->tema }}</title>
    <style>
        @page { margin: 50px 40px; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11pt;
            color: #1f2937;
            line-height: 1.5;
        }

        .header {
            border-bottom: 2px solid #0284c7;
            padding-bottom: 12px;
            margin-bottom: 24px;
        }

        .brand {
            font-size: 10pt;
            color: #0284c7;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: bold;
        }

        .title {
            font-size: 18pt;
            font-weight: bold;
            margin: 8px 0 4px 0;
        }

        .meta {
            font-size: 10pt;
            color: #6b7280;
        }

        .info-box {
            background-color: #f3f4f6;
            padding: 12px 16px;
            margin-bottom: 20px;
        }

        .info-box table { width: 100%; }
        .info-box td {
            font-size: 10pt;
            padding: 2px 0;
        }
        .info-box .label {
            color: #6b7280;
            text-transform: uppercase;
            font-size: 8pt;
            letter-spacing: 1px;
            width: 100px;
        }
        .info-box .value {
            color: #111827;
            font-weight: bold;
        }

        h2.section {
            font-size: 11pt;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #0284c7;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 4px;
            margin-top: 20px;
            margin-bottom: 8px;
        }

        .text-content {
            white-space: pre-wrap;
            text-align: justify;
        }

        .skill {
            border-left: 3px solid #0284c7;
            padding-left: 10px;
            margin-bottom: 10px;
        }
        .skill .codigo {
            font-family: 'Courier', monospace;
            font-size: 9pt;
            color: #0284c7;
            font-weight: bold;
        }
        .skill .descricao {
            font-size: 10pt;
            margin-top: 2px;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            font-size: 8pt;
            color: #9ca3af;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">Saberes · Planejamento Pedagógico</div>
        <div class="title">{{ $plano->tema }}</div>
        <div class="meta">{{ $plano->disciplina }} · {{ $plano->serie }} · Turma {{ $plano->turma }}</div>
    </div>

    <div class="info-box">
        <table>
            <tr>
                <td class="label">Escola</td>
                <td class="value">{{ $plano->escola }}</td>
            </tr>
            <tr>
                <td class="label">Professor(a)</td>
                <td class="value">{{ $plano->user->name }}</td>
            </tr>
            <tr>
                <td class="label">Data</td>
                <td class="value">{{ $plano->created_at->format('d/m/Y') }}</td>
            </tr>
        </table>
    </div>

    <h2 class="section">Conteúdo</h2>
    <p class="text-content">{{ $plano->conteudo }}</p>

    @if ($plano->objetivos)
        <h2 class="section">Objetivos</h2>
        <p class="text-content">{{ $plano->objetivos }}</p>
    @endif

    @if ($plano->metodologia)
        <h2 class="section">Metodologia</h2>
        <p class="text-content">{{ $plano->metodologia }}</p>
    @endif

    @if ($plano->atividades)
        <h2 class="section">Atividades</h2>
        <p class="text-content">{{ $plano->atividades }}</p>
    @endif

    @if ($plano->avaliacao)
        <h2 class="section">Avaliação</h2>
        <p class="text-content">{{ $plano->avaliacao }}</p>
    @endif

    @if ($plano->recursos)
        <h2 class="section">Recursos</h2>
        <p class="text-content">{{ $plano->recursos }}</p>
    @endif

    @if ($plano->bnccSkills->isNotEmpty())
        <h2 class="section">Habilidades BNCC</h2>
        @foreach ($plano->bnccSkills as $skill)
            <div class="skill">
                <div class="codigo">{{ $skill->codigo }}</div>
                <div class="descricao">{{ $skill->descricao }}</div>
            </div>
        @endforeach
    @endif

    <div class="footer">
        Gerado em {{ now()->format('d/m/Y \à\s H:i') }} pela plataforma Saberes
    </div>
</body>
</html>
