<?php

require_once 'modelos/Auxiliar.php';


class ServicoRelatorios {

    //relatorio1, quantos veiculos disponiveis e  em rota
    public function resumirFrota($frota) {
        $disponiveis = 0;
        $emRota = 0;

        foreach ($frota as $veiculo) {
            if ($veiculo->estaDisponivel()) {
                $disponiveis++;
            } else {
                $emRota++;
            }
        }
        return ['total' => count($frota), 'disponiveis' => $disponiveis, 'emRota' => $emRota];
    }

    //relatorio3, consolidacao financeira do dia
    public function consolidarDia($pedidos) {

        $faturamentoBruto = 0;
        $totalSeguros = 0;
        $pesoMovimentado = 0;
        $quantidade = 0;
        $aguardando = 0;
        $maiorPedido = null;

        foreach ($pedidos as $pedido) {

            //pedido sem veiculo nao tem valor calculado
            if (!$pedido->temVeiculo()) {
                $aguardando++;
                continue;
            }

            $quantidade++;
            $faturamentoBruto = $faturamentoBruto + $pedido->getValorTotal();
            $totalSeguros = $totalSeguros + $pedido->calcularPremio();
            $pesoMovimentado = $pesoMovimentado + $pedido->getPesoTotal();

            //identifica o pedido de maior valor
            if ($maiorPedido == null || $pedido->getValorTotal() > $maiorPedido->getValorTotal()) {
                $maiorPedido = $pedido;
            }
        }

        return [
            'quantidade' => $quantidade,
            'aguardando'=> $aguardando,
            'faturamentoBruto'=> Auxiliar::arredondar($faturamentoBruto),
            'totalSeguros'=> Auxiliar::arredondar($totalSeguros),
            'pesoMovimentado'=> Auxiliar::arredondar($pesoMovimentado),
            'maiorPedido'=> $maiorPedido
        ];
    }
}
