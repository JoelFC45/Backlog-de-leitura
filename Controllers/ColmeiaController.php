<?php
include_once "./Models/Colmeia.php";
include_once "./Models/DAO/ColmeiaDAO.php";

class ColmeiaController {
  private $colmeia;
  private $colmeiaDAO;

  public function __construct() {
    $this->colmeia = new Colmeia();
    $this->colmeiaDAO = new ColmeiaDAO();
  }

  public function index() {
    $colmeias = $this->colmeiaDAO->listarTudo();
    session_start();
    $_SESSION['POST'] = $colmeias;
    header('location: ./Views/colmeias/listar.php');
  }

  public function show($id) {
    $colmeia = $this->colmeiaDAO->exibir($id);
    session_start();
    $_SESSION['POST'] = $colmeia;
    header('location: ./Views/colmeias/exibir.php');
  }

  public function create() {
    // Apenas redireciona para tela de inserir, sem dados de apiario
    header('Location: ./Views/colmeias/inserir.php');
  }

  public function store() {
    // Supondo que apiario_id ainda vem do form e faz parte da colheita
    if (empty($_POST['apiario_id'])) {
        die("Erro: apiario_id está vazio.");
    }

    $this->colmeia->setNumero($_POST['numero']);
    $this->colmeia->setEspecie($_POST['especie']);
    $this->colmeia->setApiario_id($_POST['apiario_id']); 

    $this->colmeiaDAO->inserir($this->colmeia);

    header('Location: ./index.php?classe=Colmeia&metodo=index');
  }

  public function edit($id) {
    $colmeia = $this->colmeiaDAO->exibir($id);
    session_start();
    $_SESSION['POST'] = $colmeia;
    header('Location: ./Views/colmeias/editar.php');
  }

  public function update() {
    $this->colmeia->setId($_POST['id']);
    $this->colmeia->setApiario_id($_POST['apiario_id']);
    // Se quiser atualizar outros campos, inclua aqui:
    // $this->colmeia->setNumero($_POST['numero']);
    // $this->colmeia->setEspecie($_POST['especie']);

    $this->colmeiaDAO->editar($this->colmeia);

    header('Location: ./index.php?classe=Colmeia&metodo=index');
  }

  public function delete($id) {
    $this->colmeiaDAO->excluir($id);
    header('Location: ./index.php?classe=Colmeia&metodo=index');
  }
}
?>
