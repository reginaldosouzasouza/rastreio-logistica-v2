<?php
session_start();
if (!isset($_SESSION['logado'])) {
  exit('Acesso negado');
}

$arquivo = '../dados/entregas.json';

if (!file_exists($arquivo)) {
  exit('Arquivo de dados não encontrado');
}

$dados = json_decode(file_get_contents($arquivo), true);

$codigo = strtoupper(trim($_POST['codigo'] ?? ''));
$lat = $_POST['lat'] ?? null;
$lng = $_POST['lng'] ?? null;

if (!$codigo || !$lat || !$lng) {
  exit('Dados inválidos');
}

if (!isset($dados[$codigo])) {
  exit('Código não encontrado');
}

/* Atualiza localização */
$dados[$codigo]['lat'] = (float)$lat;
$dados[$codigo]['lng'] = (float)$lng;

/* Histórico */
$dados[$codigo]['historico'][] = [
  'data' => date('d/m/Y H:i'),
  'titulo' => 'Localização atualizada',
  'descricao' => 'GPS do entregador atualizado'
];

file_put_contents($arquivo, json_encode($dados, JSON_PRETTY_PRINT));

echo 'Localização atualizada com sucesso!';
