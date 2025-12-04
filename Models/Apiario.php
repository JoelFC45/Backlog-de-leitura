<?php
class Apiario {
  private $id;
  private $nome;
  private $local;
  private $quant_colmeias;

  public function __construct($nome = null, $local = null, $quant_colmeias = null) {
    $this->nome = $nome;
    $this->local = $local;
    $this->quant_colmeias = $quant_colmeias;
  }

  public function getId() {
    return $this->id;
  }
  public function setId($id) {
    $this->id = $id;
  }

  public function getNome() {
    return $this->nome;
  }
  public function setNome($nome) {
    $this->nome = $nome;
  }

  public function getLocal() {
    return $this->local;
  }
  public function setLocal($local) {
    $this->local = $local;
  }

  public function getQuant_colmeias() {
    return $this->quant_colmeias;
  }
  public function setQuant_colmeias($quant_colmeias) {
    $this->quant_colmeias = $quant_colmeias;
  }
}
?>