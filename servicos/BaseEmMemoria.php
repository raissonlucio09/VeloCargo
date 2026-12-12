<?php

require_once 'frota/MotocicletaEntregaRapida.php';
require_once 'frota/UtilitarioUrbano.php';
require_once 'frota/CaminhaoRefrigerado.php';
require_once 'pedidos/ClienteCorporativo.php';
require_once 'pedidos/Cliente.php';
require_once 'pedidos/PedidoFrete.php';
require_once 'pedidos/Volume.php';

class BaseEmMemoria {

    private $clientes = [];     
    private $frota = [];       
    private $pedidos = [];   



    //clientes

    //coloca um cliente no fim do vetor
    public function adicionarCliente($cliente) {
        $this->clientes[] = $cliente;
    }

    //devolve o vetor inteiro de clientes
    public function getClientes() {
        return $this->clientes;
    }

    //busca pelo numero mostrado no menu que a pessoa usou
    public function getCliente($numero) {
        if ($numero < 1 || $numero > count($this->clientes)) {
            return null;
        }
        return $this->clientes[$numero - 1];
    }

    //caso ja existe cliente com este documento percorre o vetor com foreach
    public function existeDocumento($documento) {
        foreach ($this->clientes as $cliente) {
            if ($cliente->getDocumento() == $documento) {
                return true;
            }
        }
        return false;
    }




    //frota

    //coloca um veiculo no fim do vetor
    public function adicionarVeiculo($veiculo) {
        $this->frota[] = $veiculo;
    }

    //devolve o vetor inteiro da frota
    public function getFrota() {
        return $this->frota;
    }

    //busca pelo numero mostrado no menu
    public function getVeiculo($numero) {
        if ($numero < 1 || $numero > count($this->frota)) {
            return null;
        }
        return $this->frota[$numero - 1];
    }

    //ve existe veiculo com esta placa
    public function existePlaca($placa) {
        foreach ($this->frota as $veiculo) {
            if ($veiculo->getPlaca() == $placa) {
                return true;
            }
        }
        return false;
    }





    //pedidos

    //coloca um pedido no fim do vetor
    public function adicionarPedido($pedido) {
        $this->pedidos[] = $pedido;
    }

    //devolve o vetor inteiro de pedidos
    public function getPedidos() {
        return $this->pedidos;
    }

    //busca pelo codigo de rastreamento
    public function buscarPedido($codigo) {
        foreach ($this->pedidos as $pedido) {
            if ($pedido->getCodigoRastreamento() == $codigo) {
                return $pedido;
            }
        }
        return null;
    }
}
