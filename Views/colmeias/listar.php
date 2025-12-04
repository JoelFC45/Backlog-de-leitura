<?php 
include '../../Models/Colmeia.php';
session_start();

if (!isset($_SESSION['POST'])) {
   echo "Sem dados de colmeias!";
   exit;
}

$colmeias = $_SESSION['POST'];
unset($_SESSION['POST']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Colmeias</title>
   <style>
      body {
         font-family: Arial, sans-serif;
         background-color: #f2f2f2;
         padding: 20px;
      }

      table {
         border-collapse: collapse;
         width: 80%;
         margin: 20px auto;
         background-color: white;
         box-shadow: 0 0 10px rgba(0,0,0,0.1);
      }

      th, td {
         border: 1px solid #000;
         padding: 10px;
         text-align: center;
      }

      th {
         background-color: #ccc;
      }

      .add-button-container {
         text-align: center;
         margin-top: 20px;
      }

      .add-button {
         background-color: #28a745;
         color: white;
         padding: 10px 20px;
         text-decoration: none;
         border-radius: 5px;
      }

      .add-button:hover {
         background-color: #218838;
      }

      .action-links a {
         margin: 0 5px;
         color: #007bff;
         text-decoration: none;
      }

      .action-links a:hover {
         text-decoration: underline;
      }
   </style>
</head>
<body>
   <table>
      <thead>
         <tr>
            <th>ID</th>
            <th>NÚMERO</th>
            <th>ESPÉCIE</th>
            <th>APIÁRIO ID</th>
            <th>AÇÕES</th>
         </tr>
      </thead>
      <tbody>
         <?php foreach ($colmeias as $colmeia): ?>
            <tr>
               <td><?= $colmeia->getId(); ?></td>
               <td>
                  <a href="http://localhost:8000/index.php?classe=Colmeia&metodo=show&id=<?= $colmeia->getId(); ?>">
                     <?= $colmeia->getNumero(); ?>
                  </a>
               </td>
               <td><?= $colmeia->getEspecie(); ?></td>
               <td><?= $colmeia->getApiario_id(); ?></td>
               <td class="action-links">
                  <a href="http://localhost:8000/index.php?classe=Colmeia&metodo=edit&id=<?= $colmeia->getId(); ?>">Editar</a> |
                  <a href="http://localhost:8000/index.php?classe=Colmeia&metodo=delete&id=<?= $colmeia->getId(); ?>"
                     onclick="return confirm('Tem certeza que deseja excluir esta colmeia?');">Excluir</a>
               </td>
            </tr>
         <?php endforeach; ?>
      </tbody>
   </table>

   <div class="add-button-container">
      <a href="http://localhost:8000/index.php?classe=Colmeia&metodo=create" class="add-button">Adicionar Colmeia</a>
   </div>
</body>
</html>
