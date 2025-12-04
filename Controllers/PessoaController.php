<?php

include "./Models/Pessoa.php";
include "./Models/DAO/PessoaDAO.php";

class PessoaController {
  private $pessoa;
  private $pessoaDAO;

  public function __construct() {
    $this->pessoa = new Pessoa();
    $this->pessoaDAO = new PessoaDAO();
  }

  public function index() {
    $pessoas = $this->pessoaDAO->listarTudo();
    session_start();
    $_SESSION['POST'] = $pessoas;
    header('location: ./Views/pessoas/listar.php');
  }

  public function show($id) {
    $pessoas = $this->pessoaDAO->exibir($id);
    session_start();
    $_SESSION['POST'] = $pessoas;
    header('location: ./Views/pessoas/exibir.php');
  }

  public function create() {
     header('location: ./Views/pessoas/inserir.php');   
  }

  public function store() {
   $this->pessoa->setnome($_POST['nome']);
    $this->pessoa->setSobrenome($_POST['sobrenome']);
    $this->pessoa->setCpf($_POST['cpf']);
    $this->pessoa->setTipo($_POST['tipo']);

    $resp = $this->pessoaDAO->inserir($this->pessoa);
  }
  public function edit($id) {
    $pessoa = $this->pessoaDAO->exibir($id);
    session_start();
    $_SESSION['POST'] = $pessoa;
    header('location: ./Views/pessoas/editar.php');
}
  public function update() {
    $this->pessoa->setId_pessoa($_POST['id_pessoa']);
    $this->pessoa->setNome($_POST['nome']);
    $this->pessoa->setSobrenome($_POST['sobrenome']);
    $this->pessoa->setCpf($_POST['cpf']);
    $this->pessoa->setTipo($_POST['tipo']);

    $this->pessoaDAO->editar($this->pessoa);
    header('Location: ./index.php?classe=Pessoa&metodo=index');
  }

  public function delete($id) {
    $this->pessoaDAO->excluir($id);
    header('location: ./index.php?classe=Pessoa&metodo=index');
  }
}

?>