<?php
session_start();
$colmeia = $_SESSION['POST'];
unset($_SESSION['POST']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Colmeia #<?= $colmeia->getId(); ?></title>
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
    <h2>Detalhes da Colmeia</h2>
    <p><strong>ID:</strong> <?= $colmeia->getId(); ?></p>
    <p><strong>Número:</strong> <?= $colmeia->getNumero(); ?></p>
    <p><strong>Espécie:</strong> <?= $colmeia->getEspecie(); ?></p>
    <p><strong>ID Apiário:</strong> <?= $colmeia->getIdApiario(); ?></p>
    <a href="../../index.php?classe=Apiario&metodo=show&id=<?= $colmeia->getIdApiario(); ?>">← Voltar ao Apiário</a>
  </div>
</body>
</html>
