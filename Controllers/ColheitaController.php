<?php

include "./Models/Colheita.php";
include "./Models/DAO/ColheitaDAO.php";

class ColheitaController {
  private $colheita;
  private $colheitaDAO;

  public function __construct() {
    $this->colheita = new Colheita();
    $this->colheitaDAO = new ColheitaDAO();
  }

  public function index() {
    $colheitas = $this->colheitaDAO->listarTudo();
    session_start();
    $_SESSION['POST'] = $colheitas;
    header('location: ./Views/colheitas/listar.php');
  }

  public function show($id) {
    $colheita = $this->colheitaDAO->exibir($id);
    session_start();
    $_SESSION['POST'] = $colheita;
    header('location: ./Views/colheitas/exibir.php');
  }

  public function create() {
    header('location: ./Views/colheitas/inserir.php');
  }

  public function store() {
    $this->colheita->setFlorada($_POST['florada']);
    $this->colheita->setQuadros($_POST['quadros']);
    $this->colheita->setColmeia($_POST['colmeia']);

    $this->colheitaDAO->inserir($this->colheita);
    header('Location: ./index.php?classe=Colheita&metodo=index');
  }

  public function edit($id) {
    $colheita = $this->colheitaDAO->exibir($id);
    session_start();
    $_SESSION['POST'] = $colheita;
    header('location: ./Views/colheitas/editar.php');
  }

  public function update() {
    $this->colheita->setId_colheita($_POST['id_colheita']);
    $this->colheita->setFlorada($_POST['florada']);
    $this->colheita->setQuadros($_POST['quadros']);
    $this->colheita->setColmeia($_POST['colmeia']);

    $this->colheitaDAO->editar($this->colheita);
    header('Location: ./index.php?classe=Colheita&metodo=index');
  }

  public function delete($id) {
    $this->colheitaDAO->excluir($id);
    header('location: ./index.php?classe=Colheita&metodo=index');
  }
}

?>
