<?php

require_once 'servicos/BaseEmMemoria.php';
require_once 'frota/MotocicletaEntregaRapida.php';
require_once 'frota/UtilitarioUrbano.php';
require_once 'frota/CaminhaoRefrigerado.php';
require_once 'pedidos/ClienteCorporativo.php';
require_once 'pedidos/Cliente.php';
require_once 'pedidos/PedidoFrete.php';
require_once 'pedidos/Volume.php';


class CargaInicial {

    //cadastra tudo dentro da base em memoria
    public static function executar($base) {



        //2clientes
        $corporativo = new ClienteCorporativo('Rede Farma Vida Ltda', '12.345.678/0001-95','Av. Paulista, 1000 - Bela Vista, São Paulo/SP');
        $padrao = new Cliente('Maria Souza', '529.982.247-25','Rua das Flores, 45 - Centro, Osasco/SP');
        $base->adicionarCliente($corporativo);
        $base->adicionarCliente($padrao);


        //3veiculos
        $moto= new MotocicletaEntregaRapida('ABC1D23', 'Honda CG 160 Entrega', 2023, 25, 160, 1);
        $vuc= new UtilitarioUrbano('DEF4G56', 'Renault Master VUC', 2022, 1500, 12.5, 1);
        $caminhao = new CaminhaoRefrigerado('GHI7J89', 'Mercedes Accelo 815 Frigorífico', 2021, 3500, -18, 1);
        $base->adicionarVeiculo($moto);
        $base->adicionarVeiculo($vuc);
        $base->adicionarVeiculo($caminhao);

        //pedido1_alocado ao caminhao e em transito
        $p1 = new PedidoFrete($corporativo, 'Farmácia Saúde Total', 'Rua Augusta, 500 - Centro, Campinas/SP', 95);
        $p1->adicionarVolume(new Volume('Vacinas (caixas térmicas)', 120, Volume::REFRIGERADA));
        $p1->adicionarVolume(new Volume('Insumos hospitalares', 300, Volume::GERAL));
        $p1->alocarVeiculo($caminhao);
        $p1->iniciarTransito();
        $p1->registrarOcorrencia('Chuva intensa na Rodovia Anhanguera');
        $base->adicionarPedido($p1);

        //pedido 2
        $p2 = new PedidoFrete($padrao, 'João Souza', 'Rua B, 120 - Vila Galvão, Guarulhos/SP', 18);
        $p2->adicionarVolume(new Volume('Notebook (caixa original)', 3.5, Volume::FRAGIL));
        $p2->adicionarVolume(new Volume('Livros técnicos', 4, Volume::GERAL));
        $base->adicionarPedido($p2);
    }
}
