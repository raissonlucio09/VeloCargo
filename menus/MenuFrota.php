<?php

require_once 'console/Console.php';
require_once 'servicos/BaseEmMemoria.php';
require_once 'servicos/ServicoRelatorios.php';
require_once 'frota/MotocicletaEntregaRapida.php';
require_once 'frota/UtilitarioUrbano.php';
require_once 'frota/CaminhaoRefrigerado.php';
require_once 'modelos/Auxiliar.php';

class MenuFrota {

    //repete o menu ate scolher 0
    public function executar($base) {
        $continuar = true;
        while ($continuar) {
            Console::titulo('FROTA DE VEÍCULOS');
            Console::escrever('1 - Cadastrar veículo');
            Console::escrever('2 - Listar frota');
            Console::escrever('0 - Voltar ao menu principal');

            switch (Console::lerOpcao('Escolha: ')) {
                case 1:  $this->cadastrar($base);        break;
                case 2:  $this->listar($base, 'FROTA');  break;
                case 0:  $continuar = false;             break;
                default: Console::escrever('Opção inválida.');
            }
        }
    }

    //pergunta os dados, cria o veiculo da classe filha
    private function cadastrar($base) {
        Console::titulo('CADASTRAR VEÍCULO');
        Console::escrever('Categoria: 1 - Motocicleta de Entrega Rápida | 2 - Utilitário Urbano (VUC) | 3 - Caminhão Refrigerado');
        $categoria = Console::lerOpcao('Categoria: ');
        if ($categoria < 1 || $categoria > 3) {
            Console::escrever('ERRO: escolha 1, 2 ou 3.');
            return;
        }


        //dados comuns a todos, vem da classe mae Veiculo
        $placa = Console::lerTexto('Placa (ex.: ABC1D23, maiúsculas e sem traço): ');
        $modelo = Console::lerTexto('Modelo: ');
        $ano = Console::lerOpcao('Ano de fabricação: ');
        $capacidade = Console::lerNumero('Capacidade máxima (kg): ');


        //dados especificos de cada categoria
        if ($categoria == 1) {
            $cilindrada = Console::lerOpcao('Cilindrada (cc): ');
            $bau = Console::lerOpcao('Baú térmico (1 = sim, 0 = não): ');
            $veiculo = new MotocicletaEntregaRapida($placa, $modelo, $ano, $capacidade, $cilindrada, $bau);
        } elseif ($categoria == 2) {
            $volume = Console::lerNumero('Volume interno (m³): ');
            $eixo = Console::lerOpcao('Eixo reforçado (1 = sim, 0 = não): ');
            $veiculo = new UtilitarioUrbano($placa, $modelo, $ano, $capacidade, $volume, $eixo);
        } else {
            $temperatura = Console::lerNumero('Temperatura mínima suportada (°C, ex.: -18): ');
            $certificado = Console::lerOpcao('Certificado sanitário vigente (1 = sim, 0 = não): ');
            $veiculo = new CaminhaoRefrigerado($placa, $modelo, $ano, $capacidade, $temperatura, $certificado);
        }

        $erro = $veiculo->validar();
        if ($erro == '' && $base->existePlaca($veiculo->getPlaca())) {
            $erro = 'Já existe um veículo cadastrado com a placa ' . $veiculo->getPlaca() . '.';
        }
        if ($erro != '') {
            Console::escrever('ERRO: ' . $erro);
            return;
        }

        $base->adicionarVeiculo($veiculo);
        Console::escrever('Veículo ' . $veiculo->getPlaca() . ' cadastrado com sucesso.');
    }

    //mostra a frota tambem e o relatorio 1 Percorre cm for
    public function listar($base, $titulo) {
        Console::titulo($titulo . ' - DISPONÍVEIS x EM ROTA');
        $frota = $base->getFrota();
        $resumo = (new ServicoRelatorios())->resumirFrota($frota);

        Console::escrever('Total: ' . $resumo['total'] . ' | Disponíveis: ' . $resumo['disponiveis'] . ' | Em rota: ' . $resumo['emRota']);
        Console::linha();

        for ($i = 0; $i < count($frota); $i++) {
            $v = $frota[$i];
            Console::escrever(($i + 1) . ') ' . $v->getPlaca() . ' - ' . $v->getModelo() . ' (' . $v->getAnoFabricacao() . ')');
            Console::escrever('   Categoria: ' . $v->getNomeTipo() . ' | Capacidade: ' . Auxiliar::kg($v->getCapacidadeMaximaKg()));
            
            //polimorfismo
            //cada filha responde o SEU texto tecnico e o SEU custo por km
            Console::escrever('   ' . $v->getEspecificidades());
            Console::escrever('   Custo por km: ' . Auxiliar::moeda($v->calcularCustoPorKm()) . ' | SITUAÇÃO: ' . $v->getStatusTexto());
        }
    }
}
