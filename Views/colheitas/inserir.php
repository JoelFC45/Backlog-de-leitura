<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Cadastrar Colheita</title>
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

    input[type="text"],
    input[type="number"] {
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
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Cadastro de Colheita</h2>

    <form method="post" action="http://localhost:8000/index.php?classe=Colheita&metodo=store">
      <label for="florada">Florada:</label>
      <input type="text" id="florada" name="florada" required />

      <label for="quadros">Quantidade de Quadros:</label>
      <input type="number" id="quadros" name="quadros" min="1" required />

      <label for="colmeia">ID da Colmeia:</label>
      <input type="number" id="colmeia" name="colmeia" min="1" required />

      <button type="submit" class="btn">Cadastrar</button>
    </form>

    <a class="back-link" href="http://localhost:8000/index.php?classe=Colheita&metodo=index">← Voltar para lista</a>
  </div>

</body>
</html>
