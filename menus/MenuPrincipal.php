<?php

require_once 'menus/MenuClientes.php';
require_once 'menus/MenuFrota.php';
require_once 'menus/MenuPedidos.php';
require_once 'menus/MenuRelatorios.php';
require_once 'console/Console.php';

class MenuPrincipal {

    //mostra as opcoes e chama o submenu escolhido
    public function executar($base) {
        $continuar = true;
        while ($continuar) {
            Console::titulo('VELOCARGO LOGÍSTICA & DISTRIBUIÇÃO');
            Console::escrever('1 - Clientes');
            Console::escrever('2 - Frota de veículos');
            Console::escrever('3 - Pedidos de frete');
            Console::escrever('4 - Relatórios');
            Console::escrever('0 - Encerrar expediente');

            switch (Console::lerOpcao('Escolha: ')) {
                case 1:(new MenuClientes())->executar($base);
                break;
                case 2:(new MenuFrota())->executar($base);
                break;
                case 3:(new MenuPedidos())->executar($base);
                break;
                case 4:(new MenuRelatorios())->executar($base);
                break;
                case 0:$continuar = false;
                break;
                default:Console::escrever('Opção inválida.');
            }
        }
        Console::escrever('Expediente encerrado. Até logo!');
    }
}
