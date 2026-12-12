<?php

require_once 'modelos/Auxiliar.php';
require_once 'frota/Veiculo.php';
require_once 'pedidos/Volume.php';

class UtilitarioUrbano extends Veiculo {

    private $volumeM3;
    private $eixoReforcado;

  
    public function __construct($placa, $modelo, $ano, $capacidadeMaximaKg, $volumeM3, $eixoReforcado, $status = 'DISPONIVEL') {
        parent::__construct($placa, $modelo, $ano, $capacidadeMaximaKg, $status);
        $this->volumeM3 = $volumeM3;
        $this->eixoReforcado = $eixoReforcado;
    }

    //filha responde o seu codigo de categoria
    public function getTipo()     { return 'UTILITARIO'; }
    //filha responde o seu nome para mostrar
    public function getNomeTipo() { return 'Utilitário Urbano (VUC)'; }

    //quanto maior o volume, e se tem eixo reforcado, maior o custo por km
    public function calcularCustoPorKm() {
        $custo = 2.40 + ($this->volumeM3 * 0.10);
        if ($this->eixoReforcado == 1) {
            $custo = $custo + 0.40;
        }
        return Auxiliar::arredondar($custo);
    }

    //taxa por quilo cobrada por esta categoria R$/kg
    public function getTaxaPorKg() {
        return 0.45;
    }

    //texto com os dados tecnicos desta categoria
    public function getEspecificidades() {
        $eixo = 'Não';
        if ($this->eixoReforcado == 1) {
            $eixo = 'Sim';
        }
        return Auxiliar::formatar($this->volumeM3) . ' m³ | Eixo reforçado: ' . $eixo;
    }

    //regra do VUC - nao leva carga refrigerada
    protected function verificarRegrasEspecificas($pedido) {
        if ($pedido->temVolumeDaClassificacao(Volume::REFRIGERADA)) {
            return 'Carga refrigerada só pode ir em Caminhão Refrigerado.';
        }
        return '';
    }

    //valida os dados comuns na mae e depois o volume interno do VUC
    public function validar() {
        $erro = parent::validar();
        if ($erro != '') {
            return $erro;
        }
        if ($this->volumeM3 <= 0) {
            return 'O volume interno deve ser maior que zero.';
        }
        return '';
    }

    //devolve volume m3
    public function getVolumeM3()      { return $this->volumeM3; }
    //devolve eixo reforcado
    public function getEixoReforcado() { return $this->eixoReforcado; }
}
