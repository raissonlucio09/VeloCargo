# 🚚 VeloCargo — Logística & Distribuição

Sistema de console em **PHP** para gerenciar a operação de uma transportadora: clientes, frota de veículos, pedidos de frete, precificação, seguro e relatórios.

Projeto desenvolvido como **atividade final do 2º semestre** de Análise e Desenvolvimento de Sistemas, na disciplina de Análise e Projeto de Sistemas Orientados a Objetos.

## Sobre o projeto

A VeloCargo é uma transportadora regional que controlava despacho, frota e faturamento em planilhas e mensagens, o que gerava veículos incompatíveis com a carga, falta de rastreabilidade e demora no cálculo dos fretes.

Este sistema resolve isso com um menu interativo no terminal, validações nas entradas e regras de negócio aplicadas automaticamente na alocação e na precificação.

## Funcionalidades

- **Clientes** — cadastro e listagem de clientes padrão e corporativos, com validação de CPF/CNPJ e desconto corporativo de 8% em entregas acima de 50 km
- **Frota** — cadastro e listagem de motocicletas de entrega rápida, utilitários urbanos (VUC) e caminhões refrigerados, cada um com custo por km, taxa por kg e regras próprias
- **Pedidos de frete** — cadastro com volumes (carga geral, frágil ou refrigerada), código de rastreamento sequencial e histórico cronológico de eventos e ocorrências
- **Despacho** — alocação de veículo verificando disponibilidade, capacidade de peso e regras específicas de cada categoria
- **Precificação** — custo base (distância × custo/km + peso × taxa/kg), adicional de 12% para carga frágil, 18% para carga refrigerada, desconto corporativo e seguro obrigatório quando exigido
- **Ciclo do pedido** — aguardando alocação → alocado → em trânsito → entregue, com liberação do veículo ao final
- **Relatórios** — frota (disponíveis × em rota), consulta detalhada de um pedido pelo código e consolidação financeira do dia
- **Carga inicial** — o sistema já inicia com 2 clientes, 3 veículos (um de cada categoria) e 2 pedidos de exemplo

## Conceitos de Orientação a Objetos aplicados

- **Encapsulamento** — atributos privados/protegidos com acesso controlado por métodos
- **Herança e polimorfismo** — `Veiculo` é a classe abstrata de `MotocicletaEntregaRapida`, `UtilitarioUrbano` e `CaminhaoRefrigerado`; `ClienteCorporativo` especializa `Cliente`
- **Interface** — `PedidoFrete` implementa o contrato `Seguravel`
- **Composição** — um pedido é composto por cliente, volumes, veículo e histórico de eventos
- **Organização em camadas** — modelos, contrato, serviços, menus, console e dados iniciais separados em pastas

## Estrutura do projeto

```
velocargo/
├── HelloWorld.php            # ponto de entrada do sistema
├── console/
│   └── Console.php           # leitura e escrita no terminal
├── contrato/
│   └── Seguravel.php         # interface de seguro
├── dadosIniciais/
│   └── CargaInicial.php      # clientes, veículos e pedidos de exemplo
├── frota/
│   ├── Veiculo.php
│   ├── MotocicletaEntregaRapida.php
│   ├── UtilitarioUrbano.php
│   └── CaminhaoRefrigerado.php
├── menus/
│   ├── MenuPrincipal.php
│   ├── MenuClientes.php
│   ├── MenuFrota.php
│   ├── MenuPedidos.php
│   └── MenuRelatorios.php
├── modelos/
│   └── Auxiliar.php          # formatação de moeda, peso e arredondamento
├── pedidos/
│   ├── Cliente.php
│   ├── ClienteCorporativo.php
│   ├── PedidoFrete.php
│   ├── Volume.php
│   └── EventoHistorico.php
└── servicos/
    ├── BaseEmMemoria.php     # armazenamento em memória
    ├── MotorPrecificacao.php # cálculo do frete e do seguro
    ├── ServicoDespacho.php   # avaliação e alocação da frota
    └── ServicoRelatorios.php # consolidação do dia
```

## Como executar

Pré-requisito: **PHP 8** instalado.

Clone o repositório e rode o arquivo principal a partir da raiz do projeto:

```bash
git clone <url-do-repositorio>
cd velocargo
php HelloWorld.php
```

O menu principal abre no terminal. É só escolher uma opção digitando o número correspondente:

```
VELOCARGO LOGÍSTICA & DISTRIBUIÇÃO
1 - Clientes
2 - Frota de veiculos
3 - Pedidos de frete
4 - Relatórios
0 - Encerrar expediente
```

> Os dados ficam apenas em memória: ao encerrar o programa, os cadastros feitos durante a execução são perdidos e a carga inicial é restaurada na próxima execução.

## Autores

- Raisson Lúcio da Silva
- Bryan Silva de Sales
