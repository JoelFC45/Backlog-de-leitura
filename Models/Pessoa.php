<?php

class Pessoa {
  private $id_pessoa;
  private $nome;
  private $sobrenome;
  private $cpf;
  private $tipo;
  private $user_id;

  public function __construct($nome = null, $sobrenome = null, $cpf = null, $tipo = null, $user_id = null) {
    if (!empty($nome) && !empty($sobrenome) && !empty($cpf) && !empty($tipo) && !empty($user_id)) {
      $this->nome = $nome;
      $this->sobrenome = $sobrenome;
      $this->cpf = $cpf;
      $this->tipo = $tipo;
      $this->user_id = $user_id;
    }
  }

  public function getId_pessoa() {
    return $this->id_pessoa;
  }
  public function setId_pessoa($id_pessoa) {
    $this->id_pessoa = $id_pessoa;
  } 

  public function getNome() {
    return $this->nome;
  }
  public function setNome($nome) {
    $this->nome = $nome;
  } 

  public function getSobrenome() {
    return $this->sobrenome;
  }
  public function setSobrenome($sobrenome) {
    $this->sobrenome = $sobrenome;
  }

  public function getCpf() {
    return $this->cpf;
  }
  public function setCpf($cpf) {
    $this->cpf = $cpf;
  }

  public function getTipo() {
    return $this->tipo;
  }
  public function setTipo($tipo) {
    $this->tipo = $tipo;
  }

  public function getUser_id() {
    return $this->user_id;
  }
  public function setUser_id($user_id) {
    $this->user_id = $user_id;
  }
}

?>