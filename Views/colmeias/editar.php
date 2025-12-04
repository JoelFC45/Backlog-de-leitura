<?php
session_start();
$colmeia = $_SESSION['POST'];
unset($_SESSION['POST']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Editar Colmeia</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      margin: 0;
      padding: 20px;
    }

    .form-container {
      background-color: white;
      max-width: 500px;
      margin: 40px auto;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin: 12px 0 5px;
    }

    input[type="text"] {
      width: 100%;
      padding: 8px;
      box-sizing: border-box;
      border-radius: 4px;
      border: 1px solid #ccc;
    }

    .btn {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background-color: #007bff;
      border: none;
      color: white;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
    }

    .btn:hover {
      background-color: #0056b3;
    }

    .back-link {
      display: block;
      margin-top: 15px;
      text-align: center;
      text-decoration: none;
      color: #007bff;
    }

    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Editar Colmeia</h2>
    <form method="POST" action="../../index.php?classe=Colmeia&metodo=update">
      <input type="hidden" name="id" value="<?= $colmeia->getId(); ?>">
      <input type="hidden" name="id_apiario" value="<?= $colmeia->getIdApiario(); ?>">

      <label for="numero">Número:</label>
      <input type="text" name="numero" id="numero" value="<?= $colmeia->getNumero(); ?>" required>

      <label for="especie">Espécie:</label>
      <input type="text" name="especie" id="especie" value="<?= $colmeia->getEspecie(); ?>" required>

      <button type="submit">Salvar Alterações</button>
    </form>
  </div>
</body>
</html>
