<?php 

include_once __DIR__ . '/../Colheita.php';
include_once "./Core/Conexao.php";

class ColheitaDAO {
  private $colheita;
  private $conexao;

  public function __construct() {
    $this->colheita = new Colheita();
    $this->conexao = Conexao::conectar();
  }

  public function listarTudo() {  
    $sql = "SELECT * FROM colheitas";
    $resp = $this->conexao->query($sql);
    $dados = $resp->fetchAll(PDO::FETCH_ASSOC);

    for ($i = 0; $i < $resp->rowCount(); $i++) {
      $colheitas[$i] = new Colheita();
      $colheitas[$i]->setFlorada($dados[$i]['florada']);
      $colheitas[$i]->setQuadros($dados[$i]['quadros']);
      $colheitas[$i]->setColmeia($dados[$i]['colmeia']);
    }
    
    return $colheitas; // retorna array vazio se não houver registros
  }

  public function exibir($id) {
    $sql = "SELECT * FROM colheitas WHERE id_colheita = ?";
    $stmt = $this->conexao->prepare($sql);
    $stmt->execute([$id]);
    $stmt->setFetchMode(PDO::FETCH_CLASS, 'Colheita');
    return $stmt->fetch();
  }

  public function inserir($colheita) {  
    $sql = "INSERT INTO colheitas (florada, quadros, colmeia) 
            VALUES (:florada, :quadros, :colmeia)";

    $stmt = $this->conexao->prepare($sql);
    $stmt->bindValue(':florada', $colheita->getFlorada());
    $stmt->bindValue(':quadros', $colheita->getQuadros());
    $stmt->bindValue(':colmeia', $colheita->getColmeia());

    $stmt->execute();
  }

  public function editar($colheita) {
    $sql = "UPDATE colheitas 
            SET florada = :florada, quadros = :quadros, colmeia = :colmeia 
            WHERE id_colheita = :id";

    $stmt = $this->conexao->prepare($sql);
    $stmt->bindValue(':florada', $colheita->getFlorada());
    $stmt->bindValue(':quadros', $colheita->getQuadros());
    $stmt->bindValue(':colmeia', $colheita->getColmeia());
    $stmt->bindValue(':id', $colheita->getId_colheita());

    $stmt->execute(); 
  }

 public function excluir($id) {
    $sql = "DELETE FROM colheitas WHERE id_colheita = :id";
    $stmt = $this->conexao->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
  }
}
?>
