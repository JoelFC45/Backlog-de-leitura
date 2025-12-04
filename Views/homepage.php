<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Menu Principal</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 800px;
      margin: 0 auto;
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h1 {
      text-align: center;
      margin-bottom: 40px;
    }

    .menu {
      list-style: none;
      padding: 0;
    }

    .menu li {
      margin-bottom: 15px;
    }

    .entity {
      font-size: 20px;
      font-weight: bold;
      color: #333;
      margin-bottom: 5px;
    }

    .submenu a {
      display: inline-block;
      margin-right: 15px;
      text-decoration: none;
      color: #007bff;
    }

    .submenu a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Menu Principal</h1>
    <ul class="menu">
      <li>
        <div class="entity">Pessoas</div>
        <div class="submenu">
          <a href="index.php?classe=Pessoa&metodo=index">Listar</a>
          <a href="index.php?classe=Pessoa&metodo=create">Adicionar</a>
        </div>
      </li>
      <li>
        <div class="entity">Apiários</div>
        <div class="submenu">
          <a href="index.php?classe=Apiario&metodo=index">Listar</a>
          <a href="index.php?classe=Apiario&metodo=create">Adicionar</a>
        </div>
      </li>
      <li>
        <div class="entity">Colmeias</div>
        <div class="submenu">
          <a href="index.php?classe=Colmeia&metodo=index">Listar</a>
          <a href="index.php?classe=Colmeia&metodo=create">Adicionar</a>
        </div>
      </li>
      <li>
        <div class="entity">Colheitas</div>
        <div class="submenu">
          <a href="index.php?classe=Colheita&metodo=index">Listar</a>
          <a href="index.php?classe=Colheita&metodo=create">Adicionar</a>
        </div>
      </li>
    </ul>
  </div>
</body>
</html>
