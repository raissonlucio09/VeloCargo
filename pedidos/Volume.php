<?php

class Volume {

    const GERAL= 'GERAL';
    const FRAGIL= 'FRAGIL';
    const REFRIGERADA = 'REFRIGERADA';

    private $descricao;
    private $pesoKg;
    private $classificacao;

   
    public function __construct($descricao, $pesoKg, $classificacao) {
        $this->descricao = $descricao;
        $this->pesoKg = $pesoKg;
        $this->classificacao = $classificacao;
    }

    //devolve as classificacoes aceitas
    public static function getClassificacoes() {
        return [
            self::GERAL       => 'Carga Geral',
            self::FRAGIL      => 'Carga Frágil',
            self::REFRIGERADA => 'Carga Refrigerada'
        ];
    }

    //devolve se o volume e valido ou a mensagem de deu erro
    public function validar() {
        if ($this->descricao == '') {
            return 'Informe a descrição do volume.';
        }
        if ($this->pesoKg <= 0) {
            return 'O peso do volume deve ser maior que zero (valor negativo não é aceito).';
        }
        if (!isset(self::getClassificacoes()[$this->classificacao])) {
            return 'Classificação de carga inválida.';
        }
        return '';
    }


    //devolve descricao
    public function getDescricao(){return $this->descricao; }
    //devolve peso kg
    public function getPesoKg(){return $this->pesoKg; }
    //devolve classificacao
    public function getClassificacao(){return $this->classificacao; }
    //devolve classificacao texto
    public function getClassificacaoTexto() {
        $lista = self::getClassificacoes();
        return $lista[$this->classificacao];
    }
}
