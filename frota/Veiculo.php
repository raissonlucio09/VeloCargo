<?php

require_once 'modelos/Auxiliar.php';


abstract class Veiculo {

   
    const STATUS_DISPONIVEL = 'DISPONIVEL';
    const STATUS_EM_ROTA= 'EM_ROTA';

    private $placa;
    private $modelo;
    private $anoFabricacao;
    private $capacidadeMaximaKg;
    private $status;

  
    public function __construct($placa, $modelo, $anoFabricacao, $capacidadeMaximaKg, $status = 'DISPONIVEL') {
        $this->placa = $placa;
        $this->modelo = $modelo;
        $this->anoFabricacao = $anoFabricacao;
        $this->capacidadeMaximaKg = $capacidadeMaximaKg;
        $this->status = $status;
    }

    //cada categoria de veiculo e obrigada a implementar

    //codigo da categoria
    abstract public function getTipo();
    //nome para mostrar
    abstract public function getNomeTipo();
    //custo operacional por quilometro rodado R$/km
    abstract public function calcularCustoPorKm();
    //taxa cobrada por quilograma transportado R$/kg conforme categoria
    abstract public function getTaxaPorKg();
    //texto com as especificidades tecnicas
    abstract public function getEspecificidades();
    //regras proprias de cada categoria, devolve o motivo da recusa ou se aceita.
    abstract protected function verificarRegrasEspecificas($pedido);

    
    //metodos comuns


    // Custo operacional total para rodar tantos quilometros
    public function calcularCustoOperacional($distanciaKm) {
        return Auxiliar::arredondar($distanciaKm * $this->calcularCustoPorKm());
    }

    
    public function verificarAptidao($pedido) {

        if ($this->status != self::STATUS_DISPONIVEL) {
            return 'Veículo já está em rota.';
        }

        if ($pedido->getPesoTotal() > $this->capacidadeMaximaKg) {
            return 'Peso do pedido (' . $pedido->getPesoTotal() . ' kg) maior que a capacidade do veículo ('
                 . $this->capacidadeMaximaKg . ' kg).';
        }

        return $this->verificarRegrasEspecificas($pedido);
    }

    //marca o veiculo como em rota
    public function despachar() {
        if ($this->status == self::STATUS_EM_ROTA) {
            return false;
        }
        $this->status = self::STATUS_EM_ROTA;
        return true;
    }

    //devolve o veiculo para a garagem
    public function liberar() {
        $this->status = self::STATUS_DISPONIVEL;
    }

    //prergunta simples, se o veiculo esta disponivel
    public function estaDisponivel() {
        return $this->status == self::STATUS_DISPONIVEL;
    }

    //placa valida, com 7 caracteres, formato antigo ABC1234 ou Mercosul ABC1D23
    // 3 letras, 1 numero, 1 letra OU numero, 2 numeros.
    private function placaValida() {
        $p = $this->placa;
        if (Auxiliar::tamanho($p) != 7) {
            return false;
        }
        for ($i = 0; $i < 3; $i++) {
            if ($p[$i] < 'A' || $p[$i] > 'Z') {
                return false;
            }
        }
        if ($p[3] < '0' || $p[3] > '9') {
            return false;
        }
        $quinta = $p[4];
        $ehLetra = ($quinta >= 'A' && $quinta <= 'Z');
        $ehNumero = ($quinta >= '0' && $quinta <= '9');
        if (!$ehLetra && !$ehNumero) {
            return false;
        }
        for ($i = 5; $i < 7; $i++) {
            if ($p[$i] < '0' || $p[$i] > '9') {
                return false;
            }
        }
        return true;
    }


    public function validar() {
        if (!$this->placaValida()) {
            return 'Placa inválida. Use o formato ABC1234 ou ABC1D23 (maiúsculas, sem traço).';
        }
        if ($this->modelo == '') {
            return 'Informe o modelo do veículo.';
        }
        if ($this->anoFabricacao < 1980 || $this->anoFabricacao > 2100) {
            return 'Ano de fabricação inválido.';
        }
        if ($this->capacidadeMaximaKg <= 0) {
            return 'A capacidade máxima deve ser maior que zero.';
        }
        return '';
    }
  
  

    //devolve placa
    public function getPlaca(){return $this->placa; }
    //devolve modelo
    public function getModelo(){return $this->modelo; }
    //devolve ano fabricacao
    public function getAnoFabricacao() {return $this->anoFabricacao; }
    //devolve capacidade maxima kg
    public function getCapacidadeMaximaKg(){return $this->capacidadeMaximaKg; }
    //devolve status
    public function getStatus(){return $this->status; }



    //o texto bonito do status para mostrar
    public function getStatusTexto() {
        if ($this->status == self::STATUS_DISPONIVEL) {
            return 'Disponível';
        }
        return 'Em rota';
    }



    //altera modelo
    public function setModelo($modelo) {
        $this->modelo = $modelo;
    }
}
