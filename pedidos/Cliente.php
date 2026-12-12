<?php

require_once 'modelos/Auxiliar.php';


class Cliente {

    private $nome;
    private $documento;    
    private $endereco;

    //construtor
    public function __construct($nome, $documento, $endereco) {
        $this->nome = $nome;
        
        //guarda so os numeros do documento
        $somenteNumeros = '';
        for ($i = 0; isset($documento[$i]); $i++) {
            $letra = $documento[$i];
            if ($letra >= '0' && $letra <= '9') {
                $somenteNumeros = $somenteNumeros . $letra;
            }
        }
        $this->documento = $somenteNumeros;
        $this->endereco = $endereco;
    }

    //filha pode sobrescrever
    public function getTipo()     { return 'PADRAO'; }
    //nome do tipo de cliente para mostrar no console
    public function getNomeTipo() { return 'Padrão'; }



    // Cliente padrao n tem desconto
    public function getPercentualDesconto($distanciaKm) {
        return 0;
    }


    // Validar os dados
    public function validar() {
        if ($this->nome == '') {
            return 'Informe o nome ou a razão social do cliente.';
        }
        $tamanho = Auxiliar::tamanho($this->documento);
        if ($tamanho != 11 && $tamanho != 14) {
            return 'Documento inválido: informe CPF (11 dígitos) ou CNPJ (14 dígitos).';
        }
        if ($this->endereco == '') {
            return 'Informe o endereço de coleta.';
        }
        return '';
    }


    //documento
    public function getDocumentoFormatado() {
        return $this->documento;
    }

    //devolve nome
    public function getNome(){return$this->nome; }
    //devolve documento
    public function getDocumento(){return$this->documento; }
    //devolve endereco
    public function getEndereco(){return$this->endereco; }


    //altera nome
    public function setNome($nome){$this->nome = $nome; }
    //altera endereco
    public function setEndereco($endereco){$this->endereco = $endereco; }
}

