<?php

include_once __DIR__ . '/../Apiario.php';
include_once "./Core/Conexao.php";

class ApiarioDAO {
  private $apiario;
  private $conexao;

  public function __construct() {
    $this->apiario = new Apiario();
    $this->conexao = Conexao::conectar();
  }

  public function listarTudo() {
    $sql = "SELECT * FROM apiarios";
    $resp = $this->conexao->query($sql);
    $dados = $resp->fetchAll(PDO::FETCH_ASSOC);

    $apiarios = [];

    for ($i = 0; $i < count($dados); $i++) {
      $apiarios[$i] = new Apiario();
      $apiarios[$i]->setId($dados[$i]['id']);
      $apiarios[$i]->setNome($dados[$i]['nome']);
      $apiarios[$i]->setLocal($dados[$i]['local']);
      $apiarios[$i]->setQuant_colmeias($dados[$i]['quant_colmeias']);
    }

    return $apiarios;
  }

  public function exibir($id) {
    $sql = "SELECT * FROM apiarios WHERE id = ?";
    $stmt = $this->conexao->prepare($sql);
    $stmt->execute([$id]);
    $stmt->setFetchMode(PDO::FETCH_CLASS, 'Apiario');
    return $stmt->fetch();
  }

  public function inserir($apiario) {
    $sql = "INSERT INTO apiarios (nome, local, quant_colmeias) VALUES (:nome, :local, :quant_colmeias)";
    $stmt = $this->conexao->prepare($sql);
    $stmt->bindValue(':nome', $apiario->getNome());
    $stmt->bindValue(':local', $apiario->getLocal());
    $stmt->bindValue(':quant_colmeias', $apiario->getQuant_colmeias());
    $stmt->execute();
  }

  public function editar($apiario) {
    $sql = "UPDATE apiarios SET nome = :nome, local = :local, quant_colmeias = :quant_colmeias WHERE id = :id";
    $stmt = $this->conexao->prepare($sql);
    $stmt->bindValue(':nome', $apiario->getNome());
    $stmt->bindValue(':local', $apiario->getLocal());
    $stmt->bindValue(':quant_colmeias', $apiario->getQuant_colmeias());
    $stmt->bindValue(':id', $apiario->getId());
    $stmt->execute();
  }

  public function excluir($id) {
    $sql = "DELETE FROM apiarios WHERE id = :id";
    $stmt = $this->conexao->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
  }
}
?>
