<?php

require_once 'modelos/Auxiliar.php';
require_once 'frota/Veiculo.php';
require_once 'pedidos/Volume.php';

class MotocicletaEntregaRapida extends Veiculo {

    const LIMITE_RIGIDO_KG  = 30;
    const ALCANCE_URBANO_KM = 40;

    private $cilindrada;
    private $bauTermico;


    public function __construct($placa, $modelo, $ano, $capacidadeMaximaKg, $cilindrada, $bauTermico, $status = 'DISPONIVEL') {
        parent::__construct($placa, $modelo, $ano, $capacidadeMaximaKg, $status);
        $this->cilindrada = $cilindrada;
        $this->bauTermico = $bauTermico;
    }

    //metodos abstratos

    //nome interno da categoria metodo abstrato da mae
    public function getTipo() { return 'MOTOCICLETA'; }

    //a filha responde o nome para mostrar
    public function getNomeTipo() { return 'Motocicleta de Entrega Rápida'; }

    //mais cilindrada é mais cara por km e o bau termico acrescenta um valor
    public function calcularCustoPorKm() {
        $custo = 0.80 + ($this->cilindrada * 0.002);
        if ($this->bauTermico == 1) {
            $custo = $custo + 0.25;
        }
        return Auxiliar::arredondar($custo);
    }

    //taxa por quilo cobrada por esta categoria R$/kg
    public function getTaxaPorKg() {
        return 0.80;
    }

    //texto com os dados tecnicos desta categoria
    public function getEspecificidades() {
        $bau = 'Não';
        if ($this->bauTermico == 1) {
            $bau = 'Sim';
        }
        return $this->cilindrada . ' cc | Baú térmico: ' . $bau;
    }

    //regras da moto, so perimetro urbano
    protected function verificarRegrasEspecificas($pedido) {
        if ($pedido->getDistanciaKm() > self::ALCANCE_URBANO_KM) {
            return 'Motocicleta opera só em perímetro urbano (máximo ' . self::ALCANCE_URBANO_KM . ' km).';
        }
        //somente o caminhao refrigerado pode levar carga geladaa
        if ($pedido->temVolumeDaClassificacao(Volume::REFRIGERADA)) {
            return 'Carga refrigerada só pode ir em Caminhão Refrigerado.';
        }
        return '';
    }

    //valida os dados comuns na superclasse e dps os da moto
    public function validar() {
        $erro = parent::validar();
        if ($erro != '') {
            return $erro;
        }
        if ($this->getCapacidadeMaximaKg() > self::LIMITE_RIGIDO_KG) {
            return 'Motocicleta tem limite rígido de ' . self::LIMITE_RIGIDO_KG . ' kg de capacidade.';
        }
        if ($this->cilindrada <= 0) {
            return 'Informe a cilindrada da motocicleta (maior que zero).';
        }
        return '';
    }

    //devolve cilindrada
    public function getCilindrada() { return $this->cilindrada; }
    //devolve bau termico
    public function getBauTermico() { return $this->bauTermico; }
}
