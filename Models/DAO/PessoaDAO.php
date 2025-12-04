<?php 

include_once __DIR__ . '/../Pessoa.php';
include_once "./Core/Conexao.php";

class PessoaDAO {
  private $pessoa;
  private $conexao;

  public function __construct() {
    $this->pessoa = new Pessoa ();
    $this->conexao = Conexao::conectar();
  }

  public function listarTudo() {  
    $sql = "SELECT * FROM pessoas";
    $resp = $this->conexao->query($sql);
    $dados = $resp->fetchAll(PDO::FETCH_ASSOC);

    for ($i=0; $i < $resp->rowCount(); $i++) {
      $pessoas[$i] = new Pessoa();
      $pessoas[$i]->setId_pessoa($dados[$i]['id_pessoa']);
      $pessoas[$i]->setNome($dados[$i]['nome']);
      $pessoas[$i]->setSobrenome($dados[$i]['sobrenome']);
      $pessoas[$i]->setCpf($dados[$i]['cpf']);
      $pessoas[$i]->setTipo($dados[$i]['tipo']);
      $pessoas[$i]->setUser_id($dados[$i]['user_id']);
    }
    
    return $pessoas;
  }

public function exibir($id) {
    $sql = "SELECT * FROM pessoas WHERE id_pessoa = ?";
    $stmt = $this->conexao->prepare($sql);
    $stmt->execute([$id]);
    $stmt->setFetchMode(PDO::FETCH_CLASS, 'Pessoa');
    return $stmt->fetch();
}


  public function inserir($pessoa) {  
    $sql = "INSERT INTO pessoas (nome, sobrenome, cpf, tipo) 
    VALUES (:nome, :sobrenome, :cpf, :tipo)";

    $stmt = $this->conexao->prepare($sql);
    $stmt->bindValue(':nome', $pessoa->getNome());
    $stmt->bindValue(':sobrenome', $pessoa->getSobrenome());
    $stmt->bindValue(':cpf', $pessoa->getCpf());
    $stmt->bindValue(':tipo', $pessoa->getTipo());

    $stmt->execute();
  }

  public function editar($pessoa) {
    $sql = "UPDATE pessoas SET nome = :nome, sobrenome = :sobrenome, cpf = :cpf, tipo = :tipo WHERE id_pessoa = :id";

    $stmt = $this->conexao->prepare($sql);
    $stmt->bindValue(':nome', $pessoa->getNome());
    $stmt->bindValue(':sobrenome', $pessoa->getSobrenome());
    $stmt->bindValue(':cpf', $pessoa->getCpf());
    $stmt->bindValue(':tipo', $pessoa->getTipo());
    $stmt->bindValue(':id', $pessoa->getId_pessoa());

    $stmt->execute(); 
  }


  public function buscar($pessoa) {

  }

  public function excluir($id) {
    $sql = "DELETE FROM pessoas WHERE id_pessoa = :id";
    $stmt = $this->conexao->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}
}

?>