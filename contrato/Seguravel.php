<?php

interface Seguravel {

    //se precisa obrigatoriamente de seguro
    public function exigeSeguro();

    //calcula valor do premio do seguro
    public function calcularPremio();

    //emite a apolice e devolve o numero
    public function emitirApolice();

    //devolve o numero da apolice ja emitida
    public function getNumeroApolice();
}
