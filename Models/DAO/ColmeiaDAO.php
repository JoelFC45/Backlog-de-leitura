<?php

include_once __DIR__ . '/../Colmeia.php';
include_once "./Core/Conexao.php";

class ColmeiaDAO {
  private $colmeia;
  private $conexao;

  public function __construct() {
    $this->colmeia = new Colmeia();
    $this->conexao = Conexao::conectar();
  }

  public function listarTudo() {
    $sql = "SELECT * FROM colmeias";
    $resp = $this->conexao->query($sql);
    $dados = $resp->fetchAll(PDO::FETCH_ASSOC);

    $colmeias = [];

    for ($i = 0; $i < count($dados); $i++) {
      $colmeias[$i] = new Colmeia();
      $colmeias[$i]->setId($dados[$i]['id']);
      $colmeias[$i]->setNumero($dados[$i]['numero']);
      $colmeias[$i]->setEspecie($dados[$i]['especie']);
      $colmeias[$i]->setApiario_id($dados[$i]['apiario_id']); 
    }

    return $colmeias;
  }

  public function exibir($id) {
    $sql = "SELECT * FROM colmeias WHERE id = ?";
    $stmt = $this->conexao->prepare($sql);
    $stmt->execute([$id]);
    $stmt->setFetchMode(PDO::FETCH_CLASS, 'Colmeia');
    return $stmt->fetch();
  }

  public function inserir($colmeia) {
    $sql = "INSERT INTO colmeias (apiario_id, numero, especie)
            VALUES (:apiario_id, :numero, :especie)";

    $stmt = $this->conexao->prepare($sql);
    $stmt->bindValue(':numero', $colmeia->getNumero());
    $stmt->bindValue(':especie', $colmeia->getEspecie());
    $stmt->bindValue(':apiario_id', $colmeia->getApiario_id()); 

    $stmt->execute();
  }

  public function editar($colmeia) {
    $sql = "UPDATE colmeias 
            SET numero = :numero, especie = :especie, apiario_id = :apiario_id 
            WHERE id = :id";

    $stmt = $this->conexao->prepare($sql);
    $stmt->bindValue(':numero', $colmeia->getNumero());
    $stmt->bindValue(':especie', $colmeia->getEspecie());
    $stmt->bindValue(':apiario_id', $colmeia->getApiario_id()); // <-- padrão correto
    $stmt->bindValue(':id', $colmeia->getId());

    $stmt->execute();
  }

  public function buscar($colmeia) {
    // Método vazio no padrão anterior; manter assim.
  }

  public function excluir($id) {
    $sql = "DELETE FROM colmeias WHERE id = :id";
    $stmt = $this->conexao->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
  }
}

?>
