<?php


require_once 'console/Console.php';
require_once 'servicos/ServicoRelatorios.php';
require_once 'menus/MenuFrota.php';
require_once 'menus/MenuPedidos.php';
require_once 'modelos/Auxiliar.php'; 

class MenuRelatorios {

    //repete o menu ate o operador escolher voltar
    public function executar($base) {
        $continuar = true;
        while ($continuar) {
            Console::titulo('RELATÓRIOS');
            Console::escrever('1 - Relatório da frota (disponíveis x em rota)');
            Console::escrever('2 - Relatório de um pedido por código');
            Console::escrever('3 - Consolidação do dia');
            Console::escrever('0 - Voltar ao menu principal');

            switch (Console::lerOpcao('Escolha: ')) {
                case 1:(new MenuFrota())->listar($base, 'RELATÓRIO DA FROTA');
                break;
                case 2:(new MenuPedidos())->consultar($base);
                break;
                case 3:$this->consolidacao($base);
                break;
                case 0:$continuar = false;
                break;
                default: Console::escrever('Opção inválida.');
            }
        }
    }

    //Relatorio3 percorre o vetor de pedidos
    private function consolidacao($base) {
        Console::titulo('CONSOLIDAÇÃO DO DIA');
        $r = (new ServicoRelatorios())->consolidarDia($base->getPedidos());

        Console::escrever('Pedidos alocados/precificados: ' . $r['quantidade'] . ' | Aguardando veículo: ' . $r['aguardando']);
        Console::escrever('Faturamento bruto:   ' . Auxiliar::moeda($r['faturamentoBruto']));
        Console::escrever('Total em seguros:    ' . Auxiliar::moeda($r['totalSeguros']));
        Console::escrever('Peso movimentado:    ' . Auxiliar::kg($r['pesoMovimentado']));
        if ($r['maiorPedido'] == null) {
            Console::escrever('Pedido de maior valor: nenhum ainda.');
        } else {
            Console::escrever('Pedido de maior valor: ' . $r['maiorPedido']->getCodigoRastreamento() . ' - ' . Auxiliar::moeda($r['maiorPedido']->getValorTotal()));
        }
    }
}
