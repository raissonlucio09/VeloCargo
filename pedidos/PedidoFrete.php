<?php


require_once 'modelos/Auxiliar.php';
require_once 'contrato/Seguravel.php';
require_once 'servicos/MotorPrecificacao.php';
require_once 'pedidos/Cliente.php';
require_once 'pedidos/Volume.php';
require_once 'pedidos/EventoHistorico.php';


class PedidoFrete implements Seguravel {

    const STATUS_REGISTRADO  = 'REGISTRADO';
    const STATUS_ALOCADO     = 'ALOCADO';
    const STATUS_EM_TRANSITO = 'EM_TRANSITO';
    const STATUS_ENTREGUE    = 'ENTREGUE';

    // membros estaticos
    private static $ultimoSequencial = 1000;
    private static $totalPedidos = 0;
    private $codigoRastreamento;
    private $cliente;
    private $destinatarioNome;
    private $destinatarioEndereco;
    private $distanciaKm;
    private $veiculo = null;
    private $volumes = [];
    private $historico = [];
    private $status;
    private $numeroApolice = null;
    private $motor;

  
    public function __construct($cliente, $destinatarioNome, $destinatarioEndereco, $distanciaKm) {
        $this->cliente = $cliente;
        $this->destinatarioNome = $destinatarioNome;
        $this->destinatarioEndereco = $destinatarioEndereco;
        $this->distanciaKm = $distanciaKm;
        $this->motor = new MotorPrecificacao();

        self::$ultimoSequencial++;
        self::$totalPedidos++;
        $this->codigoRastreamento = 'VC-' . self::$ultimoSequencial;
        $this->status = self::STATUS_REGISTRADO;
        $this->registrarEvento('Pedido Registrado');
    }


    //total de pedidos criados na sessao
    public static function getTotalPedidos() {
        return self::$totalPedidos;
    }


    public static function validarDados($cliente, $destinatarioNome, $destinatarioEndereco, $distanciaKm) {
        if ($cliente == null) {
            return 'Selecione o cliente remetente.';
        }
        if ($destinatarioNome == '') {
            return 'Informe o nome do destinatário.';
        }
        if ($destinatarioEndereco == '') {
            return 'Informe o endereço de entrega.';
        }
        if ($distanciaKm <= 0) {
            return 'A distância deve ser maior que zero (valor negativo não é aceito).';
        }
        return '';
    }
    //volumes, o peso total depende somente deles)


    public function adicionarVolume($volume) {
        if ($this->status != self::STATUS_REGISTRADO) {
            return 'Só é possível alterar volumes enquanto o pedido está apenas registrado.';
        }
        $erro = $volume->validar();
        if ($erro != '') {
            return $erro;
        }
        $this->volumes[] = $volume;
    }

    //remove o volume da posicao $indice do vetor
    public function removerVolume($indice) {
        if ($this->status != self::STATUS_REGISTRADO) {
            return 'Só é possível alterar volumes enquanto o pedido está apenas registrado.';
        }
        if (!isset($this->volumes[$indice])) {
            return 'Volume não encontrado.';
        }


        //monta um vetor novo com todos os volumes, menos o que foi removido
        $novoVetor = [];
        for ($i = 0; $i < count($this->volumes); $i++) {
            if ($i != $indice) {
                $novoVetor[] = $this->volumes[$i];
            }
        }
        $this->volumes = $novoVetor;
        return '';
    }

    //soma o peso de todos os volumes, o laco for percorrendo o vetor
    public function getPesoTotal() {
        $total = 0;
        for ($i = 0; $i < count($this->volumes); $i++) {
            $total = $total + $this->volumes[$i]->getPesoKg();
        }
        return Auxiliar::arredondar($total);
    }


    //ve se existe algum volume com classificacao
    public function temVolumeDaClassificacao($classificacao) {
        foreach ($this->volumes as $volume) {
            if ($volume->getClassificacao() == $classificacao) {
                return true;
            }
        }
        return false;
    }

    
    //aloca o pedido a um veiculo
    public function alocarVeiculo($veiculo) {

        if ($this->status != self::STATUS_REGISTRADO) {
            return 'Este pedido já foi alocado a um veículo.';
        }

        if (count($this->volumes) == 0) {
            return 'Não é possível alocar um pedido sem volumes.';
        }



        //o veiculo responde se esta apto cada categoria aplicar as suas regras
        $motivo = $veiculo->verificarAptidao($this);
        if ($motivo != '') {
            return 'Despacho não autorizado: ' . $motivo;
        }

        $veiculo->despachar();
        $this->veiculo = $veiculo;
        $this->status = self::STATUS_ALOCADO;
        $this->registrarEvento('Alocado ao Veículo ' . $veiculo->getModelo() . ' (' . $veiculo->getPlaca() . ')');

        if ($this->exigeSeguro()) {
            $this->emitirApolice();
        }
        return '';
    }

    //ele muda o status de ALOCADO para EM TRANSITO
    public function iniciarTransito() {
        if ($this->status != self::STATUS_ALOCADO) {
            return 'Só é possível iniciar o trânsito de um pedido alocado.';
        }
        $this->status = self::STATUS_EM_TRANSITO;
        $this->registrarEvento('Em Trânsito');
        return '';
    }

    //ocorrencia n muda o status
    public function registrarOcorrencia($descricao) {
        if ($this->status != self::STATUS_ALOCADO && $this->status != self::STATUS_EM_TRANSITO) {
            return 'Ocorrências só podem ser registradas em pedidos alocados ou em trânsito.';
        }
        if ($descricao == '') {
            return 'Descreva a ocorrência.';
        }
        $this->registrarEvento('Ocorrência: ' . $descricao);
        return '';
    }

    //muda de EM TRANSITO para ENTREGUE
    public function concluirEntrega() {
        if ($this->status != self::STATUS_EM_TRANSITO) {
            return 'Só é possível entregar um pedido que está em trânsito.';
        }
        $this->status = self::STATUS_ENTREGUE;
        $this->veiculo->liberar();
        $this->registrarEvento('Entregue');
        return '';
    }


    private function registrarEvento($descricao) {
        $this->historico[] = new EventoHistorico(count($this->historico) + 1, $descricao);
    }



    //contrato Seguravel

    //se o pedido exige seguro
    public function exigeSeguro() {
        return $this->motor->exigeSeguro($this);
    }

    //o valor do seguro vem do motor de precificacao
    public function calcularPremio() {
        return $this->motor->calcularPremio($this);
    }


    //emite a apolice
    public function emitirApolice() {
        if ($this->numeroApolice == null) {
            $this->numeroApolice = 'AP-' . $this->codigoRastreamento;
            $this->registrarEvento('Apólice de seguro emitida: ' . $this->numeroApolice);
        }
        return $this->numeroApolice;
    }

    //devolve o numero
    public function getNumeroApolice() {
        return $this->numeroApolice;
    }

    //valor total que o cliente paga
    public function getValorTotal() {
        return $this->motor->calcularValorTotal($this);
    }
   




    //devolve codigo rastreamento
    public function getCodigoRastreamento(){return $this->codigoRastreamento;}
    //devolve cliente
    public function getCliente(){ return $this->cliente; }
    //devolve destinatario nome
    public function getDestinatarioNome(){return $this->destinatarioNome; }
    //devolve destinatario endereco
    public function getDestinatarioEndereco(){return $this->destinatarioEndereco; }
    //devolve distancia km
    public function getDistanciaKm(){return $this->distanciaKm; }
    //devolve veiculo
    public function getVeiculo(){return $this->veiculo; }
    //devolve status
    public function getStatus(){return $this->status; }
    //devolve volumes
    public function getVolumes(){return $this->volumes; }
    //devolve historico
    public function getHistorico(){return $this->historico; }
    //devolve motor
    public function getMotor(){ return $this->motor; }



    //olha se ja foi alocado a algum veiculo
    public function temVeiculo() {
        return $this->veiculo != null;
    }

    //bonito
    public function getStatusTexto() {
        switch ($this->status) {
            case self::STATUS_REGISTRADO:  return 'Registrado';
            case self::STATUS_ALOCADO:     return 'Alocado';
            case self::STATUS_EM_TRANSITO: return 'Em trânsito';
            case self::STATUS_ENTREGUE:    return 'Entregue';
        }
        return $this->status;
    }


    //ltera destinatario nome
    public function setDestinatarioNome($nome){ $this->destinatarioNome = $nome; }
    //altera destinatario endereco
    public function setDestinatarioEndereco($endereco){ $this->destinatarioEndereco = $endereco; }
}
