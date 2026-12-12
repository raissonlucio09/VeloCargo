<?php

class Auxiliar {

    //arredonda para 2 casas
    public static function arredondar($valor) {
        if ($valor < 0) {
            return -1 * self::arredondar(-1 * $valor);
        }
        $centavos = (int) ($valor * 100 + 0.5);
        return $centavos / 100;
    }

    //texto com 2 casas e virgula
    public static function formatar($valor) {
        $sinal = '';
        if ($valor < 0) {
            $sinal = '-';
            $valor = -1 * $valor;
        }
        $centavos = (int) ($valor * 100 + 0.5);
        $reais = (int) ($centavos / 100);
        $resto = $centavos - ($reais * 100);
        $zero = '';
        if ($resto < 10) {
            $zero = '0';
        }
        return $sinal . $reais . ',' . $zero . $resto;
    }

    //R$
    public static function moeda($valor) {
        return 'R$ ' . self::formatar($valor);
    }

    //kg
    public static function kg($valor) {
        return self::formatar($valor) . ' kg';
    }

    //conta as letras em umtexto
    public static function tamanho($texto) {
        $contador = 0;
        while (isset($texto[$contador])) {
            $contador++;
        }
        return $contador;
    }
}

