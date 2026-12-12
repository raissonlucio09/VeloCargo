<?php


require_once 'console/Console.php';
require_once 'servicos/BaseEmMemoria.php';
require_once 'pedidos/Cliente.php';
require_once 'pedidos/ClienteCorporativo.php';

class MenuClientes {

    //repete o menu ate o operador escolher 0
    public function executar($base) {
        $continuar = true;
        while ($continuar) {
            Console::titulo('CLIENTES');
            Console::escrever('1 - Cadastrar cliente');
            Console::escrever('2 - Listar clientes');
            Console::escrever('0 - Voltar ao menu principal');

            switch (Console::lerOpcao('Escolha: ')) {
                case 1:  $this->cadastrar($base); break;
                case 2:  $this->listar($base);    break;
                case 0:  $continuar = false;      break;
                default: Console::escrever('Opção inválida.');
            }
        }
    }

    //pergunta os dados, valida e coloca o cliente no vetor
    private function cadastrar($base) {
        Console::titulo('CADASTRAR CLIENTE');
        Console::escrever('Tipo: 1 - Padrão | 2 - Corporativo (8% de desconto acima de 50 km, exige CNPJ)');
        $tipo = Console::lerOpcao('Tipo: ');
        if ($tipo != 1 && $tipo != 2) {
            Console::escrever('ERRO: escolha 1 ou 2.');
            return;
        }

        $nome = Console::lerTexto('Nome / Razão social: ');
        $documento = Console::lerTexto('CPF ou CNPJ: ');
        $endereco = Console::lerTexto('Endereço de coleta: ');

        //cria o objeto da classe certa, a filha ClienteCorporativo herda de Cliente
        if ($tipo == 2) {
            $cliente = new ClienteCorporativo($nome, $documento, $endereco);
        } else {
            $cliente = new Cliente($nome, $documento, $endereco);
        }

        $erro = $cliente->validar();
        if ($erro == '' && $base->existeDocumento($cliente->getDocumento())) {
            $erro = 'Já existe um cliente cadastrado com este CPF/CNPJ.';
        }
        if ($erro != '') {
            Console::escrever('ERRO: ' . $erro);
            return;
        }

        $base->adicionarCliente($cliente);
        Console::escrever('Cliente "' . $cliente->getNome() . '" cadastrado com sucesso.');
    }

    //percorre o vetor de clientes for
    private function listar($base) {
        Console::titulo('CLIENTES CADASTRADOS');
        $clientes = $base->getClientes();

        if (count($clientes) == 0) {
            Console::escrever('Nenhum cliente cadastrado.');
            return;
        }
        for ($i = 0; $i < count($clientes); $i++) {
            $c = $clientes[$i];
            Console::escrever(($i + 1) . ') ' . $c->getNome() . ' [' . $c->getNomeTipo() . ']');
            Console::escrever('   Documento: ' . $c->getDocumento() . ' | Coleta: ' . $c->getEndereco());
        }
    }
}
