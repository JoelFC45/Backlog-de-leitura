<?php

include_once "./Models/Usuario.php";
include_once "./Core/Conexao.php";

class UsuarioDAO {
  private $usuario;
  private $conexao;

  public function __construct() {
    $this->usuario = new Usuario();
    $this->conexao = Conexao::conectar();
  }

  public function listarTudo() {
    $sql = "SELECT * FROM usuarios";
    $resp = $this->conexao->query($sql);
    $dados = $resp->fetchAll(PDO::FETCH_ASSOC);

    for ($i = 0; $i < $resp->rowCount(); $i++) {
      $usuarios[$i] = new Usuario();
      $usuarios[$i]->setId($dados[$i]['id']);       
      $usuarios[$i]->setEmail($dados[$i]['email']);
      $usuarios[$i]->setSenha($dados[$i]['senha']);
    }

    return $usuarios;
  }

  public function exibir($id) {
    $sql = "SELECT * FROM usuarios WHERE id = :id";
    $stmt = $this->conexao->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $dados = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($dados) {
      $usuario = new Usuario();
      $usuario->setId($dados['id']);
      $usuario->setEmail($dados['email']);
      $usuario->setSenha($dados['senha']);
      return $usuario;
    }

    return null;
  }

  public function inserir($usuario) {
    $sql = "INSERT INTO usuarios (email, senha) VALUES (:email, :senha)";
    $stmt = $this->conexao->prepare($sql);
    $stmt->bindValue(':email', $usuario->getEmail());
    $stmt->bindValue(':senha', $usuario->getSenha());

    $stmt->execute();
  }

  public function editar($usuario) {
    $sql = "UPDATE usuarios SET email = :email, senha = :senha WHERE id = :id";
    $stmt = $this->conexao->prepare($sql);
    $stmt->bindParam(':email', $usuario->getEmail());
    $stmt->bindParam(':senha', $usuario->getSenha());
    $stmt->bindParam(':id', $usuario->getId(), PDO::PARAM_INT);
    $stmt->execute();
  }

  public function excluir($id) {
    $sql = "DELETE FROM usuarios WHERE id = :id";
    $stmt = $this->conexao->prepare($sql);
   $stmt->bindParam(':id', $id, PDO::PARAM_INT);
   $stmt->execute();
}

}

?>
