<?php
require 'auth.php'; // protege o painel


date_default_timezone_set('America/Sao_Paulo');


$arquivo = __DIR__ . '/../dados/entregas.json';

if (!file_exists($arquivo)) {
    file_put_contents($arquivo, json_encode([]));


}

$entregas = json_decode(file_get_contents($arquivo), true);

// Dados do formulário
$cliente  = trim($_POST['cliente'] ?? '');
$telefone = preg_replace('/\D/', '', $_POST['telefone'] ?? '');
$endereco = trim($_POST['endereco'] ?? '');

// Gera código único
$codigo = 'REG' . rand(100000, 999999) . 'BR';

// Data/hora atual
$data = date('d/m/Y H:i');

// Monta registro da coleta
$entregas[$codigo] = [
    'codigo'   => $codigo,
    'cliente'  => $cliente,
    'telefone' => $telefone,
    'endereco' => $endereco,
    'status'   => 'coletado',
    'historico' => [
        [
            'data' => $data,
            'status' => 'Coletado',
            'descricao' => 'Coleta registrada com sucesso'
        ]
    ]
];

// Salva no arquivo
file_put_contents($arquivo, json_encode($entregas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));


// Link público do rastreio
$linkRastreio = "https://gangrenous-gerda-unrevokable.ngrok-free.dev/?codigo=$codigo";

// Mensagem WhatsApp
$mensagem = urlencode(
    "🚨 MARIGÁS INFORMA 🚨".
    "Olá $cliente 👋\n\n" .
    "Sua *coleta foi registrada com sucesso* 📦\n\n" .
    "🔎 Código de rastreio: *$codigo*\n" .
    "📍 Endereço: $endereco\n\n" .
    "Acompanhe sua entrega em tempo real no link abaixo:\n$linkRastreio\n\n" .
    "Qualquer dúvida, estamos à disposição.\n\n"
    
);

$linkWhats = "https://wa.me/55$telefone?text=$mensagem";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coleta criada</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 15px;
        }

        .card {
            background: #ffffff;
            max-width: 420px;
            width: 100%;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            text-align: center;
        }

        .card h2 {
            margin-top: 0;
            color: #16a34a;
        }

        .info {
            text-align: left;
            margin-top: 20px;
            font-size: 15px;
        }

        .info p {
            margin: 8px 0;
        }

        .codigo {
            background: #f8fafc;
            padding: 10px;
            border-radius: 8px;
            font-weight: bold;
            margin: 12px 0;
            text-align: center;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 14px;
        }

        .btn-whatsapp {
            background: #22c55e;
            color: #fff;
        }

        .btn-whatsapp:hover {
            background: #16a34a;
        }

        .btn-voltar {
            background: #e5e7eb;
            color: #1f2937;
        }

        .btn-voltar:hover {
            background: #d1d5db;
        }

        @media (max-width: 600px) {
            .card {
                padding: 22px;
            }
        }
    </style>
</head>
<body>

<div class="card">
    <h2>✅ Coleta criada com sucesso!</h2>

    <div class="codigo">
        Código: <?= htmlspecialchars($codigo) ?>
    </div>

    <div class="info">
        <p><strong>Cliente:</strong> <?= htmlspecialchars($cliente) ?></p>
        <p><strong>Endereço:</strong> <?= htmlspecialchars($endereco) ?></p>
    </div>

    <a class="btn btn-whatsapp" href="<?= $linkWhats ?>" target="_blank">
        📲 Enviar WhatsApp ao cliente
    </a>

    <a class="btn btn-voltar" href="painel.php">
        ⬅ Voltar ao painel
    </a>
</div>

</body>
</html>

