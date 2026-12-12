<?php

require_once 'modelos/Auxiliar.php';
require_once 'pedidos/Cliente.php';

class ClienteCorporativo extends Cliente {

    const DESCONTO = 0.08;
    const DISTANCIA_MINIMA_KM = 50;

    //a filha troca o comportamento da superclasse
    public function getTipo()     { return 'CORPORATIVO'; }
    //a filha responde Corporativo
    public function getNomeTipo() { return 'Corporativo'; }

    //o corporativo tem 8% de desconto
    public function getPercentualDesconto($distanciaKm) {
        if ($distanciaKm > self::DISTANCIA_MINIMA_KM) {
            return self::DESCONTO;
        }
        return 0;
    }



    //cliente corporativo e empresa precisa de cnpj
    public function validar() {
        $erro = parent::validar();
        if ($erro != '') {
            return $erro;
        }
        if (Auxiliar::tamanho($this->getDocumento()) != 14) {
            return 'Cliente corporativo precisa ter CNPJ (14 dígitos).';
        }
        return '';
    }
}
