<?php

class EventoHistorico {

    private $ordem;
    private $descricao;

   
    public function __construct($ordem, $descricao) {
        $this->ordem = $ordem;
        $this->descricao = $descricao;
    }

    //devolve a ordem do evento
    public function getOrdem(){ return $this->ordem; }

    //devolve a descricao do evento
    public function getDescricao() { return $this->descricao; }
}
