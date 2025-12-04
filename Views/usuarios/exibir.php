<?php
  include '../../Models/Usuario.php';

  session_start();

  if (!isset($_SESSION['POST'])) {
     echo "sem dados!";
     exit;
  }

  $usuario = $_SESSION['POST']; 
  unset($_SESSION['POST']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
  <head> 
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detalhes do Usuário</title>
    <style>
      body {
        font-family: Arial, sans-serif;
        background-color: #f8f8f8;
        margin: 0;
        padding: 20px;
      }

      .container {
        background-color: #fff;
        padding: 30px;
        max-width: 500px;
        margin: 40px auto;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
      }

      h2 {
        text-align: center;
        margin-bottom: 20px;
      }

      .info {
        margin: 10px 0;
        font-size: 18px;
      }

      .label {
        font-weight: bold;
      }

      .back-link {
        display: block;
        margin-top: 30px;
        text-align: center;
        text-decoration: none;
        background-color: #007bff;
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
      }

      .back-link:hover {
        background-color: #0056b3;
      }
    </style>
  </head>

  <body>
    <div class="container">
      <h2>Detalhes do Usuário</h2>

      <div class="info"><span class="label">Email:</span> <?= htmlspecialchars($usuario->getEmail(), ENT_QUOTES, 'UTF-8'); ?></div>
      <div class="info"><span class="label">Senha:</span> <?= str_repeat('*', strlen($usuario->getSenha())); // Esconde a senha ?></div>

      <a class="back-link" href="http://localhost:8000/index.php?classe=Usuario&metodo=index">← Voltar para lista</a>
    </div>
  </body>
</html>
