<?php 
include '../../Models/Pessoa.php';
session_start();

if (!isset($_SESSION['POST'])) {
   echo "sem dados!";
   exit;
}

$pessoas = $_SESSION['POST'];
unset($_SESSION['POST']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Pessoas</title>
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
            <th>NOME</th>
            <th>CPF</th>
            <th>CARGO</th>
            <th>AÇÕES</th> <!-- Nova coluna -->
         </tr>
      </thead>
      <tbody>
         <?php foreach ($pessoas as $pessoa): ?>
            <tr>
               <td>
                  <a href="http://localhost:8000/index.php?classe=Pessoa&metodo=show&id=<?= $pessoa->getId_pessoa(); ?>">
                     <?= $pessoa->getNome() . ' ' . $pessoa->getSobrenome(); ?>
                  </a>
               </td>
               <td><?= $pessoa->getCpf(); ?></td>
               <td><?= $pessoa->getTipo(); ?></td>
               <td class="action-links">
                  <a href="http://localhost:8000/index.php?classe=Pessoa&metodo=edit&id=<?= $pessoa->getId_pessoa(); ?>">Editar</a> |
                  <a href="http://localhost:8000/index.php?classe=Pessoa&metodo=delete&id=<?= $pessoa->getId_pessoa(); ?>"
                     onclick="return confirm('Tem certeza que deseja excluir esta pessoa?');">Excluir </a>
               </td>
            </tr>
         <?php endforeach; ?>
      </tbody>
   </table>

   <div class="add-button-container">
      <a href="http://localhost:8000/index.php?classe=Pessoa&metodo=create" class="add-button">Adicionar Pessoa</a>
   </div>
</body>
</html>
