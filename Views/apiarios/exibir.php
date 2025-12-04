<?php
include_once '../../Models/Apiario.php';
include '../../Models/Colmeia.php'; 
session_start();

if (!isset($_SESSION['POST'])) {
  echo "Sem dados!";
  exit;
}

$apiario = $_SESSION['POST'];
$colmeias = isset($_SESSION['COLMEIAS']) ? $_SESSION['COLMEIAS'] : [];
unset($_SESSION['POST']);
unset($_SESSION['COLMEIAS']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Detalhes do Apiário</title>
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
      max-width: 700px;
      margin: 40px auto;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h2, h3 {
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

    .back-link, .add-link {
      display: inline-block;
      margin-top: 30px;
      text-align: center;
      text-decoration: none;
      background-color: #007bff;
      color: white;
      padding: 10px 20px;
      border-radius: 5px;
    }

    .add-link {
      background-color: #28a745;
      margin-left: 10px;
    }

    .back-link:hover {
      background-color: #0056b3;
    }

    .add-link:hover {
      background-color: #218838;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }

    th {
      background-color: #f0f0f0;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Detalhes do Apiário</h2>
    <div class="info"><span class="label">Nome:</span> <?= $apiario->getNome(); ?></div>
    <div class="info"><span class="label">Local:</span> <?= $apiario->getLocal(); ?></div>
    <div class="info"><span class="label">Quantidade de Colmeias:</span> <?= $apiario->getQuant_colmeias(); ?></div>

    <!-- Botões -->
    <a class="back-link" href="http://localhost:8000/index.php?classe=Apiario&metodo=index">← Voltar para lista</a>
    <a class="add-link" href="http://localhost:8000/index.php?classe=Colmeia&metodo=create&id_apiario=<?= $apiario->getId(); ?>">+ Adicionar Colmeia</a>

    <!-- Tabela de Colmeias -->
    <h3>Colmeias neste Apiário</h3>
    <?php if (count($colmeias) > 0): ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Número</th>
            <th>Espécie</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($colmeias as $colmeia): ?>
            <tr>
              <td><?= $colmeia->getId(); ?></td>
              <td><?= $colmeia->getNumero(); ?></td>
              <td><?= $colmeia->getEspecie(); ?></td>
              <td>
                <a href="http://localhost:8000/index.php?classe=Colmeia&metodo=delete&id=<?= $colmeia->getId(); ?>" onclick="return confirm('Excluir esta colmeia?');">
                  Excluir
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p style="text-align: center;">Nenhuma colmeia cadastrada neste apiário.</p>
    <?php endif; ?>
  </div>
</body>
</html>
