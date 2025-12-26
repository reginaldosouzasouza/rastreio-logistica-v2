<?php

date_default_timezone_set('America/Sao_Paulo');

$arquivo = __DIR__ . '/../dados/entregas.json';

if (!file_exists($arquivo)) {
    die('Arquivo de dados não encontrado.');
}

$entregas = json_decode(file_get_contents($arquivo), true);

$codigo     = $_POST['codigo'] ?? '';
$novoStatus = $_POST['status'] ?? '';

if (!$codigo || !isset($entregas[$codigo])) {
    die('Entrega não encontrada.');
}

$entrega = &$entregas[$codigo];
$data = date('d/m/Y H:i');

// ========================
// ATUALIZA STATUS ATUAL
// ========================
$entrega['status'] = $novoStatus;

// ========================
// HISTÓRICO
// ========================
$mensagemHistorico = match ($novoStatus) {
    'em_rota'   => 'Saiu para entrega',
    'entregue'  => 'Entrega concluída com sucesso',
    default     => 'Coleta registrada com sucesso'
};

$entrega['historico'][] = [
    'data' => $data,
    'status' => ucfirst(str_replace('_', ' ', $novoStatus)),
    'descricao' => $mensagemHistorico
];

// ========================
// SALVA NO JSON
// ========================
file_put_contents(
    $arquivo,
    json_encode($entregas, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
);

// ========================
// DADOS PARA WHATSAPP
// ========================
$cliente   = $entrega['cliente'];
$telefone  = $entrega['telefone'];
$endereco  = $entrega['endereco'];

$linkRastreio = "https://gangrenous-gerda-unrevokable.ngrok-free.dev/?codigo=$codigo";

// ✅ LINK GOOGLE MAPS (PERFEITO – tempo diminui sozinho)
$linkMaps = "https://www.google.com/maps/dir/?api=1"
          . "&origin=" . urlencode("Av. das Palmeiras, 826, Maringá - PR")
          . "&destination=" . urlencode($endereco);


// ========================
// MENSAGENS WHATSAPP
// ========================
if ($novoStatus === 'em_rota') {

    $texto =
                "🏢 *A MARIGÁS INFORMA*\n\n"
        . "👋 Olá $cliente!\n\n"
        . "🚚 Seu pedido *saiu para entrega*\n\n"
        . "📍 Endereço:\n$endereco\n\n"
        . "🗺️ Acompanhe a rota no Google Maps:\n$linkMaps\n\n"
        . "⏱️ O tempo será atualizado automaticamente.";

} elseif ($novoStatus === 'entregue') {

    $texto = "✅ Olá $cliente!\n\n"
           . "Sua entrega foi *concluída com sucesso!* 🎉\n\n"
           . "Agradecemos pela preferência 🙌";

} else {
    // Se for COLETADO, não envia WhatsApp
    header("Location: painel.php");
    exit;
}

// ========================
// REDIRECIONA PARA WHATSAPP
// ========================
$linkWhats = "https://wa.me/55$telefone?text=" . urlencode($texto);

header("Location: $linkWhats");
exit;



