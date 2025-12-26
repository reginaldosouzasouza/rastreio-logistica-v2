<?php
require 'auth.php';

$arquivo = __DIR__ . '/../dados/entregas.json';
$entregas = [];

if (file_exists($arquivo)) {
    $entregas = json_decode(file_get_contents($arquivo), true) ?: [];
}

/**
 * Monta lista preservando o código
 */
$listaEntregas = [];
foreach ($entregas as $codigo => $e) {
    $e['codigo'] = $codigo;
    $listaEntregas[] = $e;
}

/**
 * ORDENAÇÃO ROBUSTA
 */
usort($listaEntregas, function ($a, $b) {
    // Função auxiliar interna para pegar o timestamp do último evento
    $getTimestamp = function($item) {
        if (!isset($item['historico']) || !is_array($item['historico'])) {
            return 0;
        }
        
        // Pega o último elemento sem mover o ponteiro global
        $ultimoEvento = array_values($item['historico']);
        $ultimo = end($ultimoEvento);
        
        $dataStr = $ultimo['data'] ?? '';
        
        // Remove as barras invertidas do JSON (\/) e espaços
        $dataStr = trim(str_replace(['\\', '/'], ['', '/'], $dataStr));
        
        $dt = DateTime::createFromFormat('d/m/Y H:i', $dataStr);
        return $dt ? $dt->getTimestamp() : 0;
    };

    $timeA = $getTimestamp($a);
    $timeB = $getTimestamp($b);

    // Se os tempos forem iguais, decide pelo código para não embaralhar
    if ($timeA == $timeB) {
        return strcmp($b['codigo'], $a['codigo']);
    }

    // Mais recente PRIMEIRO (Descendente)
    return ($timeB > $timeA) ? 1 : -1;
});

// Descomente a linha abaixo se quiser limitar aos 3 primeiros após testar
// $listaEntregas = array_slice($listaEntregas, 0, 3);


/**
 * Mostra somente os 3 últimos eventos
 */
$listaEntregas = array_slice($listaEntregas, 0, 15);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Entregador</title>
    <link rel="stylesheet" href="../assets/painel.css">
</head>
<body>

<div class="container">

<h1>🚚 Painel do Entregador</h1>

<!-- CRIAR COLETA -->
<div class="box criar-coleta">
    <h2>📦 Criar coleta</h2>

    <form action="salvar.php" method="post" class="form-coleta">
        <input type="text" name="cliente" placeholder="Nome do cliente" required>
        <input type="text" name="telefone" placeholder="WhatsApp do cliente" required>
        <input type="text" name="endereco" placeholder="Endereço da entrega" required>
        <button type="submit">Criar coleta</button>
    </form>
</div>

<!-- LISTAGEM -->
<div class="box">
    <h2>📋 Últimas entregas</h2>

    <?php foreach ($listaEntregas as $e): ?>
        <div class="entrega status-<?= $e['status'] ?>">
            <strong><?= $e['codigo'] ?></strong><br>
            Cliente: <?= htmlspecialchars($e['cliente']) ?><br>
            Status: <?= ucfirst(str_replace('_',' ', $e['status'])) ?><br>
            📍 Endereço: <?= htmlspecialchars($e['endereco']) ?><br>

            <a class="maps" target="_blank"
               href="https://www.google.com/maps/dir/?api=1&origin=<?= urlencode('Av. das Palmeiras, 826, Maringá - PR') ?>&destination=<?= urlencode($e['endereco']) ?>">
               🚚 Abrir rota (Google Maps)
            </a>

            <form action="atualizar_status.php" method="post" class="form-status">
                <input type="hidden" name="codigo" value="<?= $e['codigo'] ?>">
                <select name="status">
                    <option value="coletado" <?= $e['status']=='coletado'?'selected':'' ?>>Coletado</option>
                    <option value="em_rota" <?= $e['status']=='em_rota'?'selected':'' ?>>Em rota</option>
                    <option value="entregue" <?= $e['status']=='entregue'?'selected':'' ?>>Entregue</option>
                </select>
                <button type="submit">Atualizar status</button>
            </form>
        </div>
    <?php endforeach; ?>

</div>

</div>
</body>
</html>



