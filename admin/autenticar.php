<?php
session_start();

$usuario = $_POST['usuario'] ?? '';
$senha   = $_POST['senha'] ?? '';

// CREDENCIAIS SIMPLES (por enquanto)
if ($usuario === 'admin' && $senha === '1234') {
    $_SESSION['logado'] = true;
    header("Location: painel.php");
    exit;
}

header("Location: login.php?erro=1");
exit;
