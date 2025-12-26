<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Painel do Entregador</title>

  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      background: #f4f6f8;
      display: flex;
      height: 100vh;
      justify-content: center;
      align-items: center;
      padding: 15px;
    }

    .box {
      background: white;
      padding: 30px;
      border-radius: 10px;
      width: 320px;
      box-shadow: 0 4px 12px rgba(0,0,0,.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    input, button {
      width: 100%;
      
      padding: 12px;
      margin-top: 12px;
      font-size: 30px;
      border-radius: 6px;
    }

    input {
      border: 1px solid #cbd5f5;
    }

    button {
      background: #2563eb;
      color: white;
      border: none;
      cursor: pointer;
      font-weight: bold;
    }

    button:hover {
      background: #1d4ed8;
    }

    /* 📱 AJUSTES MOBILE */
    @media (max-width: 600px) {
      .box {
        width: 100%;
        max-width: 360px;
        padding: 25px;
      }
    }
  </style>
</head>

<body>

  <div class="box">
    <h2>🚚 Painel do Entregador</h2>

    <form action="autenticar.php" method="post">
      <input type="text" name="usuario" placeholder="Usuário" required>
      <input type="password" name="senha" placeholder="Senha" required>
      <button type="submit">Entrar</button>
    </form>

    <?php if (isset($_GET['erro'])): ?>
      <p style="color:red; text-align:center; margin-top:15px;">
        Usuário ou senha inválidos
      </p>
    <?php endif; ?>
  </div>

</body>
</html>


