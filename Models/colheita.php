<?php
class Colheita {
  private $id_colheita;
  private $florada;
  private $quadros;
  private $colmeia;

  public function __construct($florada = null, $colmeia = null, $quadros = null) {
    $this->florada = $florada;
    $this->colmeia = $colmeia;
    $this->quadros = $quadros;
  }

  public function getId() {
    return $this->id;
  }
  public function setId($id) {
    $this->id = $id;
  }
    public function getFlorada() {
        return $this->florada;
    }
    public function setFlorada($florada) {
        $this->florada = $florada;
    }
    public function getColmeia() {
        return $this->colmeia;
    }
    public function setColmeia($colmeia) {
        $this->colmeia = $colmeia;
    }
    public function getQuadros() {
        return $this->quadros;
    }
    public function setQuadros($quadros) {
        $this->quadros = $quadros;
    }
}
?>