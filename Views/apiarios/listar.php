<?php 
include_once '../../Models/Apiario.php';
session_start();
if (!isset($_SESSION['POST'])) {
  echo "Sem dados!";
  exit;
}
$apiarios = $_SESSION['POST'];
unset($_SESSION['POST']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Lista de Apiários</title>
  <style>
    table {
      border-collapse: collapse;
      width: 80%;
      margin: 20px auto;
    }
    th, td {
      border: 1px solid #000;
      padding: 8px;
      text-align: center;
    }
    th {
      background-color: #ccc;
    }
    .add-button {
      display: block;
      width: 200px;
      margin: 20px auto;
      text-align: center;
      background-color: #28a745;
      color: white;
      padding: 10px;
      border-radius: 5px;
      text-decoration: none;
    }
    .add-button:hover {
      background-color: #218838;
    }
  </style>
</head>
<body>
  <table>
    <thead>
      <tr>
        <th>Nome</th>
        <th>Local</th>
        <th>Quantidade de Colmeias</th>
        <th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($apiarios as $apiario): ?>
        <tr>
          <td>
            <a href="http://localhost:8000/index.php?classe=Apiario&metodo=show&id=<?= $apiario->getId(); ?>">
              <?= s($apiario->getNome()); ?>
            </a>
          </td>
          <td><?= $apiario->getLocal(); ?></td>
          <td><?=$apiario->getQuant_colmeias(); ?></td>
          <td>
            <a href="http://localhost:8000/index.php?classe=Apiario&metodo=edit&id=<?= $apiario->getId(); ?>">Editar</a> |
            <a href="http://localhost:8000/index.php?classe=Apiario&metodo=delete&id=<?= $apiario->getId(); ?>">Excluir</a> |
            <a href="http://localhost:8000/index.php?classe=Colmeia&metodo=create">Adicionar Colmeia</a>

          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <a class="add-button" href="http://localhost:8000/index.php?classe=Apiario&metodo=create">Adicionar Apiário</a>
</body>
</html>
