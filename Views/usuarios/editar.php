<?php
  include '../../Models/Usuario.php';
  session_start();
  if (!isset($_SESSION['POST'])) {
    echo "Sem dados!";
    exit;
  }
  $usuario = $_SESSION['POST'];
  unset($_SESSION['POST']);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario</title>
  <style>
  
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Editar Usuario</h2>
    <form method="post" action="http://localhost:8000/index.php?classe=Usuario&metodo=update">
      <input type="hidden" name="id" value="<?= $usuario->getId() ?>" />

      <label for="email">Email:</label>
      <input type="text" id="email" name="email" value="<?= $usuario->getEmail(); ?>" required />

      <label for="senha">Senha:</label>
      <input type="text" id="senha" name="senha" value="<?= $usuario->getSenha(); ?>" required />

      <button type="submit" class="btn">Salvar Alterações</button>
    </form>
    <a class="back-link" href="http://localhost:8000/index.php?classe=Usuario&metodo=index">← Voltar</a>
  </div>
</body>
</html>