<?php

include_once "./Models/Apiario.php";
include "./Models/DAO/ApiarioDAO.php";

class ApiarioController {
  private $apiario;
  private $apiarioDAO;

  public function __construct() {
    $this->apiario = new Apiario();
    $this->apiarioDAO = new ApiarioDAO();
  }

  public function index() {
    $apiarios = $this->apiarioDAO->listarTudo();
    session_start();
    $_SESSION['POST'] = $apiarios;
    header('location: ./Views/apiarios/listar.php');
  }

 public function show($id) {
  $apiario = $this->apiarioDAO->exibir($id);
  session_start();
  $_SESSION['POST'] = $apiario;
  header('location: ./Views/apiarios/exibir.php');
}


  public function create() {
    header('location: ./Views/apiarios/inserir.php');   
  }

  public function store() {
    $this->apiario->setNome($_POST['nome']);
    $this->apiario->setLocal($_POST['local']);
    $this->apiario->setQuant_colmeias($_POST['quant_colmeias']);

    $this->apiarioDAO->inserir($this->apiario);
    header('location: ./index.php?classe=Apiario&metodo=index');
  }

  public function edit($id) {
    $apiario = $this->apiarioDAO->exibir($id);
    session_start();
    $_SESSION['POST'] = $apiario;
    header('location: ./Views/apiarios/editar.php');
  }

  public function update() {
    $this->apiario->setId($_POST['id']);
    $this->apiario->setNome($_POST['nome']);
    $this->apiario->setLocal($_POST['local']);
    $this->apiario->setQuant_colmeias($_POST['quant_colmeias']);

    $this->apiarioDAO->editar($this->apiario);
    header('location: ./index.php?classe=Apiario&metodo=index');
  }

  public function delete($id) {
    $this->apiarioDAO->excluir($id);
    header('location: ./index.php?classe=Apiario&metodo=index');
  }
}

?>
