<?php

include "./Models/Usuario.php";
include "./Models/DAO/UsuarioDAO.php";

class UsuarioController {
  private $usuario;
  private $usuarioDAO;

  public function __construct() {
    $this->usuario = new Usuario();
    $this->usuarioDAO = new UsuarioDAO();
  }

  public function index() {
    $usuarios = $this->usuarioDAO->listarTudo();
    session_start();
    $_SESSION['POST'] = $usuarios;
    header('location: ./Views/usuarios/listar.php');
  }

  public function show($id_user) {
    $usuarios = $this->usuarioDAO->exibir($id_user);
    session_start();
    $_SESSION['POST'] = $usuarios;
    header('location: ./Views/usuarios/exibir.php');

  }

  public function create() {
      header('location: ./Views/usuarios/inserir.php');
  }

  public function store() {
    $this->usuario->setEmail($_POST['email']);
    $this->usuario->setSenha($_POST['senha']);
    $resp = $this->usuarioDAO->inserir($this->usuario);

  }
  public function edit($id) {
    $usuario = $this->usuarioDAO->exibir($id);
    session_start();
    $_SESSION['POST'] = $usuario;
    header('location: ./Views/usuarios/editar.php');
  }

  public function update() {
    $this->usuario->setId($_POST['id']);
    $this->usuario->setEmail($_POST['email']);
    $this->usuario->setSenha($_POST['senha']);
    $this->usuarioDAO->editar($this->usuario);
    header('location: index.php?classe=Usuario&metodo=index');
  }
  public function delete($id) {
  $this->usuarioDAO->excluir($id);
  header('location: ./index.php?classe=Usuario&metodo=index');
}



}

?>