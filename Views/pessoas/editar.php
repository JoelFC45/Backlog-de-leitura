<?php
  include '../../Models/Pessoa.php';
  session_start();
  if (!isset($_SESSION['POST'])) {
    echo "Sem dados!";
    exit;
  }
  $pessoa = $_SESSION['POST'];
  unset($_SESSION['POST']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Editar Pessoa</title>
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
  <div class="form-container">
    <h2>Editar Pessoa</h2>
    <form method="post" action="http://localhost:8000/index.php?classe=Pessoa&metodo=update">
      <input type="hidden" name="id_pessoa" value="<?= $pessoa->getId_pessoa() ?>" />

      <label for="nome">Nome:</label>
      <input type="text" id="nome" name="nome" value="<?= $pessoa->getNome(); ?>" required />

      <label for="sobrenome">Sobrenome:</label>
      <input type="text" id="sobrenome" name="sobrenome" value="<?= $pessoa->getSobrenome(); ?>" required />

      <label for="cpf">CPF:</label>
      <input type="text" id="cpf" name="cpf" value="<?= $pessoa->getCpf(); ?>" required />

      <label for="tipo">Tipo:</label>
      <input type="text" id="tipo" name="tipo" value="<?= $pessoa->getTipo(); ?>" required />

      <button type="submit" class="btn">Salvar Alterações</button>
    </form>
    <a class="back-link" href="http://localhost:8000/index.php?classe=Pessoa&metodo=index">← Voltar</a>
  </div>
</body>
</html>
