<?php
// VeloCargo Logística & Distribuição
// Autores: Raisson Lúcio da Silva e Bryan Silva de Sales
require_once 'servicos/BaseEmMemoria.php';
require_once 'dadosIniciais/CargaInicial.php';
require_once 'console/Console.php';
require_once 'menus/MenuPrincipal.php';



$base = new BaseEmMemoria();        
CargaInicial::executar($base);


$menu = new MenuPrincipal();
$menu->executar($base);
