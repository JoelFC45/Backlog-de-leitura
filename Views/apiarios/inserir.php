<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Apiário</title>
  <style>
    body {
      font-family: Arial;
      background-color: #f8f8f8;
      padding: 20px;
    }
    .form-container {
      background: #fff;
      max-width: 500px;
      margin: 40px auto;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 { text-align: center; }
    label {
      display: block;
      margin: 12px 0 5px;
    }
    input[type="text"], input[type="number"] {
      width: 100%;
      padding: 8px;
      border-radius: 4px;
      border: 1px solid #ccc;
    }
    .btn {
      width: 100%;
      margin-top: 20px;
      padding: 10px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 5px;
    }
    .btn:hover {
      background-color: #0056b3;
    }
    .back-link {
      display: block;
      text-align: center;
      margin-top: 15px;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Cadastrar Apiário</h2>
    <form method="post" action="http://localhost:8000/index.php?classe=Apiario&metodo=store">
      <label for="nome">Nome:</label>
      <input type="text" id="nome" name="nome" required>

      <label for="local">Local:</label>
      <input type="text" id="local" name="local" required>

      <label for="quant_colmeias">Quantidade de Colmeias:</label>
      <input type="number" id="quant_colmeias" name="quant_colmeias" min="0" required>

      <button type="submit" class="btn">Cadastrar</button>
    </form>
    <a href="http://localhost:8000/index.php?classe=Apiario&metodo=index" class="back-link">← Voltar</a>
  </div>
</body>
</html>
