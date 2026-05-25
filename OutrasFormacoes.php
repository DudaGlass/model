<?php

class OutrasFormacoes {

    private $idoutrasformacoes;
    private $idusuario;
    private $inicio;
    private $fim;
    private $descricao;

    // GET ID OUTRAS FORMACOES
    public function getIdOutrasFormacoes() {
        return $this->idoutrasformacoes;
    }

    // SET ID OUTRAS FORMACOES
    public function setIdOutrasFormacoes($idoutrasformacoes) {
        $this->idoutrasformacoes = $idoutrasformacoes;
    }

    // GET ID USUARIO
    public function getIdUsuario() {
        return $this->idusuario;
    }

    // SET ID USUARIO
    public function setIdUsuario($idusuario) {
        $this->idusuario = $idusuario;
    }

    // GET INICIO
    public function getInicio() {
        return $this->inicio;
    }

    // SET INICIO
    public function setInicio($inicio) {
        $this->inicio = $inicio;
    }

    // GET FIM
    public function getFim() {
        return $this->fim;
    }

    // SET FIM
    public function setFim($fim) {
        $this->fim = $fim;
    }

    // GET DESCRICAO
    public function getDescricao() {
        return $this->descricao;
    }

    // SET DESCRICAO
    public function setDescricao($descricao) {
        $this->descricao = $descricao;
    }

}

?>