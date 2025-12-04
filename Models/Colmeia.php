<?php
class Colmeia {
    private $id;
    private $numero;
    private $especie;
    private $apiario_id;  

    public function __construct($numero = null, $especie = null, $apiario_id = null) {
        $this->numero = $numero;
        $this->especie = $especie;
        $this->apiario_id = $apiario_id;
    }

    public function getId() {
        return $this->id;
    }
    public function setId($id) {
        $this->id = $id;
    }

    public function getNumero() {
        return $this->numero;
    }
    public function setNumero($numero) {
        $this->numero = $numero;
    }

    public function getEspecie() {
        return $this->especie;
    }
    public function setEspecie($especie) {
        $this->especie = $especie;
    }

    public function getApiario_id() {
        return $this->apiario_id;
    }
    public function setApiario_id($apiario_id) {
        $this->apiario_id = $apiario_id;
    }
}
?>
