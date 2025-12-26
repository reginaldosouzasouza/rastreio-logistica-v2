<?php
session_start();

if ($_POST) {
  if ($_POST['usuario'] === 'admin' && $_POST['senha'] === '123') {
    $_SESSION['logado'] = true;
    header('Location: painel.php');
    exit;
  }
  $erro = "Usuário ou senha inválidos";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login Entregador</title>
</head>
<body>
<h2>Login do Entregador</h2>

<?php if (isset($erro)) echo "<p style='color:red'>$erro</p>"; ?>

<form method="post">
  <input name="usuario" placeholder="Usuário"><br><br>
  <input name="senha" type="password" placeholder="Senha"><br><br>
  <button>Entrar</button>
</form>
</body>
</html>
