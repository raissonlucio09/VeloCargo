<?php

require_once 'modelos/Auxiliar.php';
require_once 'frota/Veiculo.php';
require_once 'pedidos/Volume.php';


class CaminhaoRefrigerado extends Veiculo {

    private $temperaturaMinima;        
    private $certificadoSanitario;    

   
    public function __construct($placa, $modelo, $ano, $capacidadeMaximaKg, $temperaturaMinima, $certificadoSanitario, $status = 'DISPONIVEL') {
        parent::__construct($placa, $modelo, $ano, $capacidadeMaximaKg, $status);
        $this->temperaturaMinima = $temperaturaMinima;
        $this->certificadoSanitario = $certificadoSanitario;
    }

    public function getTipo(){ return 'CAMINHAO'; }
    public function getNomeTipo() { return 'Caminhão Refrigerado'; }

    // Custo base + adicional quanto mais fria for
    public function calcularCustoPorKm() {
        $custo = 5.00;
        if ($this->temperaturaMinima < 0) {
            $custo = $custo + (-1 * $this->temperaturaMinima * 0.05);   
        }
        return Auxiliar::arredondar($custo);
    }

    //taxa por quilo cobrada por esta categoria- dinheiro/kilo
    public function getTaxaPorKg() {
        return 0.60;
    }

    //texto com os dados tecnicos da categoria
    public function getEspecificidades() {
        $cert = 'Vencido';
        if ($this->certificadoSanitario == 1) {
            $cert = 'Vigente';
        }
        return 'Temp. mínima: ' . $this->temperaturaMinima . ' °C | Certificado sanitário: ' . $cert;
    }

    //para levar carga refrigerada o certificado sanitario precisa estar certo
    protected function verificarRegrasEspecificas($pedido) {
        if ($pedido->temVolumeDaClassificacao(Volume::REFRIGERADA) && $this->certificadoSanitario != 1) {
            return 'Certificado sanitário não está vigente: não pode levar carga refrigerada.';
        }
        return '';
    }

    //devolve temperatura minima
    public function getTemperaturaMinima(){ return $this->temperaturaMinima; }

    //devolve certificado sanitario
    public function getCertificadoSanitario() { return $this->certificadoSanitario; }
}

