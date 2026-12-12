<?php


require_once 'console/Console.php';
require_once 'servicos/BaseEmMemoria.php';
require_once 'servicos/ServicoDespacho.php';
require_once 'pedidos/PedidoFrete.php';
require_once 'pedidos/Volume.php';
require_once 'modelos/Auxiliar.php';


class MenuPedidos {

    //repete o menu ate o operador escolher voltar
    public function executar($base) {
        $continuar = true;
        while ($continuar) {
            Console::titulo('PEDIDOS DE FRETE');
            Console::escrever('1 - Novo pedido');
            Console::escrever('2 - Incluir volume em um pedido');
            Console::escrever('3 - Remover volume de um pedido');
            Console::escrever('4 - Alocar veículo');
            Console::escrever('5 - Iniciar trânsito');
            Console::escrever('6 - Registrar ocorrência');
            Console::escrever('7 - Concluir entrega');
            Console::escrever('8 - Consultar pedido (detalhes e histórico)');
            Console::escrever('9 - Listar pedidos');
            Console::escrever('0 - Voltar ao menu principal');

            switch (Console::lerOpcao('Escolha: ')) {
                case 1:$this->novoPedido($base);
                break;
                case 2:$this->incluirVolume($base);
                break;
                case 3:$this->removerVolume($base);
                break;
                case 4:$this->alocar($base);
                break;
                case 5:$this->iniciarTransito($base);
                break;
                case 6:$this->ocorrencia($base);
                break;
                case 7:$this->entregar($base);
                break;
                case 8:$this->consultar($base);
                break;
                case 9:$this->listar($base);
                break;
                case 0:$continuar = false;
                break;
                default: Console::escrever('Opção inválida.');
            }
        }
    }

    //pede o codigo e devolve o pedido ou nada com mensagem de erro
    private function pedirPedido($base) {
        $codigo = Console::lerTexto('Código do pedido (ex.: VC-1001): ');
        $pedido = $base->buscarPedido($codigo);
        if ($pedido == null) {
            Console::escrever('ERRO: pedido "' . $codigo . '" não encontrado (digite em maiúsculas).');
        }
        return $pedido;
    }


    //cria o pedido, valida com PedidoFrete::validarDados antes de usar o construtor
    private function novoPedido($base) {
        Console::titulo('NOVO PEDIDO');
        $clientes = $base->getClientes();
        if (count($clientes) == 0) {
            Console::escrever('ERRO: cadastre um cliente primeiro.');
            return;
        }
        for ($i = 0; $i < count($clientes); $i++) {
            Console::escrever(($i + 1) . ') ' . $clientes[$i]->getNome() . ' [' . $clientes[$i]->getNomeTipo() . ']');
        }
        $cliente = $base->getCliente(Console::lerOpcao('Número do cliente remetente: '));
        $nome = Console::lerTexto('Nome do destinatário: ');
        $endereco = Console::lerTexto('Endereço de entrega: ');
        $distancia = Console::lerNumero('Distância (km): ');

        $erro = PedidoFrete::validarDados($cliente, $nome, $endereco, $distancia);
        if ($erro != '') {
            Console::escrever('ERRO: ' . $erro);
            return;
        }

        $pedido = new PedidoFrete($cliente, $nome, $endereco, $distancia);
        $base->adicionarPedido($pedido);
        Console::escrever('Pedido ' . $pedido->getCodigoRastreamento() . ' registrado. Agora inclua os volumes (opção 2).');
    }

    //pergunta os dados do volume e coloca no vetor do pedido
    private function incluirVolume($base) {
        $pedido = $this->pedirPedido($base);
        if ($pedido == null) {
            return;
        }
        $descricao = Console::lerTexto('Descrição do volume: ');
        $peso = Console::lerNumero('Peso (kg): ');
        Console::escrever('Classificação: 1 - Carga Geral | 2 - Carga Frágil | 3 - Carga Refrigerada');
        $opcao = Console::lerOpcao('Classificação: ');
        if ($opcao == 2) {
            $classe = Volume::FRAGIL;
        } elseif ($opcao == 3) {
            $classe = Volume::REFRIGERADA;
        } elseif ($opcao == 1) {
            $classe = Volume::GERAL;
        } else {
            Console::escrever('ERRO: classificação inválida.');
            return;
        }

        $erro = $pedido->adicionarVolume(new Volume($descricao, $peso, $classe));
        if ($erro != '') {
            Console::escrever('ERRO: ' . $erro);
            return;
        }
        Console::escrever('Volume incluído. Peso total do pedido: ' . Auxiliar::kg($pedido->getPesoTotal()));
    }

    //mostra os volumes numerados e remove o escolhido
    private function removerVolume($base) {
        $pedido = $this->pedirPedido($base);
        if ($pedido == null) {
            return;
        }
        $volumes = $pedido->getVolumes();
        if (count($volumes) == 0) {
            Console::escrever('Este pedido não tem volumes.');
            return;
        }
        for ($i = 0; $i < count($volumes); $i++) {
            Console::escrever(($i + 1) . ') ' . $volumes[$i]->getDescricao() . ' - ' . Auxiliar::kg($volumes[$i]->getPesoKg()));
        }
        $numero = Console::lerOpcao('Número do volume a remover: ');
        $erro = $pedido->removerVolume($numero - 1);
        if ($erro != '') {
            Console::escrever('ERRO: ' . $erro);
            return;
        }
        Console::escrever('Volume removido. Peso total: ' . Auxiliar::kg($pedido->getPesoTotal()));
    }

    //mostra a frota e aloca o veiculo escolhido
    private function alocar($base) {
        $pedido = $this->pedirPedido($base);
        if ($pedido == null) {
            return;
        }
        $servico = new ServicoDespacho();
        $linhas = $servico->avaliarFrota($pedido, $base->getFrota());

        Console::linha();
        for ($i = 0; $i < count($linhas); $i++) {
            $v = $linhas[$i]['veiculo'];
            if ($linhas[$i]['motivo'] == '') {
                $situacao = 'APTO - custo operacional ' . Auxiliar::moeda($v->calcularCustoOperacional($pedido->getDistanciaKm()));
            } else {
                $situacao = 'NÃO APTO - ' . $linhas[$i]['motivo'];
            }
            Console::escrever(($i + 1) . ') ' . $v->getPlaca() . ' ' . $v->getNomeTipo() . ': ' . $situacao);
        }
        Console::linha();

        $veiculo = $base->getVeiculo(Console::lerOpcao('Número do veículo: '));
        $erro = $servico->alocar($pedido, $veiculo);
        if ($erro != '') {
            Console::escrever('ERRO: ' . $erro);
            return;
        }
        Console::escrever('Pedido ' . $pedido->getCodigoRastreamento() . ' alocado. Total: ' . Auxiliar::moeda($pedido->getValorTotal()));
    }


    //ALOCADO - EM TRANSITO
    private function iniciarTransito($base) {
        $pedido = $this->pedirPedido($base);
        if ($pedido == null) {
            return;
        }
        $erro = $pedido->iniciarTransito();
        Console::escrever($erro == '' ? 'Pedido em trânsito.' : 'ERRO: ' . $erro);
    }

    //anota uma ocorrencia no historico
    private function ocorrencia($base) {
        $pedido = $this->pedirPedido($base);
        if ($pedido == null) {
            return;
        }
        $erro = $pedido->registrarOcorrencia(Console::lerTexto('Descrição da ocorrência: '));
        Console::escrever($erro == '' ? 'Ocorrência registrada.' : 'ERRO: ' . $erro);
    }

    //EM TRANSITO -> ENTREGUE, o veiculo volta a ficar disponivel
    private function entregar($base) {
        $pedido = $this->pedirPedido($base);
        if ($pedido == null) {
            return;
        }
        $erro = $pedido->concluirEntrega();
        Console::escrever($erro == '' ? 'Entrega concluída. Veículo liberado.' : 'ERRO: ' . $erro);


    }

    //relatorio2, detalhes completos de um pedido
    public function consultar($base) {
        $pedido = $this->pedirPedido($base);
        if ($pedido == null) {
            return;
        }
        Console::titulo('PEDIDO ' . $pedido->getCodigoRastreamento() . ' - ' . $pedido->getStatusTexto());
        $cliente = $pedido->getCliente();
        Console::escrever('Cliente: ' . $cliente->getNome() . ' [' . $cliente->getNomeTipo() . ']');
        Console::escrever('Destinatário: ' . $pedido->getDestinatarioNome() . ' - ' . $pedido->getDestinatarioEndereco());
        Console::escrever('Distância: ' . Auxiliar::formatar($pedido->getDistanciaKm()) . ' km');

        if ($pedido->temVeiculo()) {
            $v = $pedido->getVeiculo();
            Console::escrever('Veículo: ' . $v->getPlaca() . ' - ' . $v->getModelo() . ' (' . $v->getNomeTipo() . ')');
        } else {
            Console::escrever('Veículo: ainda não alocado');
        }

        Console::linha();
        Console::escrever('VOLUMES:');
        $volumes = $pedido->getVolumes();
        for ($i = 0; $i < count($volumes); $i++) {
            Console::escrever('  ' . ($i + 1) . ') ' . $volumes[$i]->getDescricao() . ' - ' . Auxiliar::kg($volumes[$i]->getPesoKg()) . ' - ' . $volumes[$i]->getClassificacaoTexto());
        }
        Console::escrever('  Peso total: ' . Auxiliar::kg($pedido->getPesoTotal()));

        Console::linha();
        if ($pedido->temVeiculo()) {
            $m = $pedido->getMotor();
            Console::escrever('DETALHAMENTO FINANCEIRO:');
            Console::escrever('  Custo base (km x custo/km + kg x taxa/kg): ' . Auxiliar::moeda($m->calcularCustoBase($pedido)));
            Console::escrever('  Adicional frágil (12%):      ' . Auxiliar::moeda($m->calcularAdicionalFragil($pedido)));
            Console::escrever('  Adicional refrigerado (18%): ' . Auxiliar::moeda($m->calcularAdicionalRefrigerado($pedido)));
            Console::escrever('  Subtotal:                    ' . Auxiliar::moeda($m->calcularSubtotal($pedido)));
            Console::escrever('  Desconto corporativo (8%):   - ' . Auxiliar::moeda($m->calcularDesconto($pedido)));
            Console::escrever('  Valor do frete:              ' . Auxiliar::moeda($m->calcularValorFrete($pedido)));
            if ($pedido->exigeSeguro()) {
                Console::escrever('  Seguro (' . $pedido->getNumeroApolice() . '):  ' . Auxiliar::moeda($pedido->calcularPremio()));
            } else {
                Console::escrever('  Seguro: não exigido');
            }
            Console::escrever('  VALOR TOTAL:                 ' . Auxiliar::moeda($pedido->getValorTotal()));
        } else {
            Console::escrever('Financeiro: calculado quando o pedido for alocado a um veículo.');
        }

        Console::linha();
        Console::escrever('HISTÓRICO (ordem cronológica):');
        $historico = $pedido->getHistorico();
        for ($i = 0; $i < count($historico); $i++) {
            Console::escrever('  ' . $historico[$i]->getOrdem() . '. ' . $historico[$i]->getDescricao());
        }
    }

    //Lista resumida de todos os pedidos
    private function listar($base) {
        Console::titulo('PEDIDOS');
        $pedidos = $base->getPedidos();
        if (count($pedidos) == 0) {
            Console::escrever('Nenhum pedido.');
            return;
        }
        for ($i = 0; $i < count($pedidos); $i++) {
            $p = $pedidos[$i];
            Console::escrever($p->getCodigoRastreamento() . ' | ' . $p->getCliente()->getNome() . ' -> ' . $p->getDestinatarioNome() . ' | ' . Auxiliar::kg($p->getPesoTotal()) . ' | ' . $p->getStatusTexto());
        }
    }
}
