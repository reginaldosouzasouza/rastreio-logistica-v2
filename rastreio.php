<?php
header('Content-Type: application/json');

$arquivo = 'dados/entregas.json';
$dados = json_decode(file_get_contents($arquivo), true);

$codigo = strtoupper(trim($_GET['codigo'] ?? ''));

if (isset($dados[$codigo])) {
  echo json_encode([
    'success' => true,
    'data' => $dados[$codigo]
  ]);
} else {
  echo json_encode([
    'success' => false,
    'message' => 'Código não encontrado'
  ]);
}

