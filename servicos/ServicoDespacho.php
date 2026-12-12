<?php


require_once 'frota/Veiculo.php';
require_once 'pedidos/PedidoFrete.php';

class ServicoDespacho {

    public function avaliarFrota($pedido, $frota) {
        $linhas = [];
        foreach ($frota as $veiculo) {
            $linhas[] = ['veiculo' => $veiculo, 'motivo' => $veiculo->verificarAptidao($pedido)];
        }
        return $linhas;
    }

    //vai aloca o pedido ao veiculo escolhido
    public function alocar($pedido, $veiculo) {
        if ($veiculo == null) {
            return 'Veículo não encontrado.';
        }
        return $pedido->alocarVeiculo($veiculo);
    }
}
