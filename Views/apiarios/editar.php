<?php
include_once '../../Models/Apiario.php';
session_start();

if (!isset($_SESSION['POST'])) {
  echo "Sem dados!";
  exit;
}

$apiario = $_SESSION['POST'];
unset($_SESSION['POST']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Editar Apiário</title>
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
    input[type="text"], input[type="number"] {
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
      background-color: #ffc107;
      border: none;
      color: white;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
    }
    .btn:hover {
      background-color: #e0a800;
    }
    .back-link {
      display: block;
      margin-top: 15px;
      text-align: center;
      text-decoration: none;
      color: #007bff;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Editar Apiário</h2>

    <form method="post" action="http://localhost:8000/index.php?classe=Apiario&metodo=update">
      <input type="hidden" name="id" value="<?= $apiario->getId(); ?>" />

      <label for="nome">Nome:</label>
      <input type="text" id="nome" name="nome" value="<?= $apiario->getNome(); ?>" required />

      <label for="local">Local:</label>
      <input type="text" id="local" name="local" value="<?= $apiario->getLocal(); ?>" required />

      <label for="quant_colmeias">Quantidade de Colmeias:</label>
      <input type="number" id="quant_colmeias" name="quant_colmeias" min="0" value="<?= $apiario->getQuant_colmeias(); ?>" required />

      <button type="submit" class="btn">Salvar Alterações</button>
    </form>

    <a class="back-link" href="http://localhost:8000/index.php?classe=Apiario&metodo=index">← Voltar para lista</a>
  </div>

</body>
</html>
