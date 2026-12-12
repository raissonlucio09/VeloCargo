<?php


require_once 'modelos/Auxiliar.php';

class Console {

    public static function escrever($texto) {
        echo $texto . "\n";
    }

    public static function linha() {
        echo "------------------------------------------------------------\n";
    }

    public static function titulo($texto) {
        echo "\n----------------------------------------------------------\n";
        echo '  ' . $texto . "\n";
        echo "----------------------------------------------------------\n";
    }

    //faz a pergunta e devolve o texto
    public static function lerTexto($pergunta) {
        echo $pergunta;
        $linha = fgets(STDIN); 
        if ($linha === false) {
            echo "\nEntrada encerrada.\n";
            exit;
        }
        return self::aparar($linha);
    }


    public static function lerNumero($pergunta) {
        while (true) {
            $texto = self::lerTexto($pergunta);
            $convertido = '';
            $digitos = 0;
            $pontos = 0;
            $valido = true;

            for ($i = 0; isset($texto[$i]); $i++) {
                $letra = $texto[$i];
                if ($letra >= '0' && $letra <= '9') {
                    $digitos++;
                    $convertido = $convertido . $letra;
                } elseif (($letra == '.' || $letra == ',') && $pontos == 0) {
                    $pontos++;
                    $convertido = $convertido . '.';
                } elseif ($letra == '-' && $i == 0) {
                    $convertido = $convertido . '-';
                } else {
                    $valido = false;
                }
            }

            if ($valido && $digitos > 0) {
                return (float) $convertido;
            }
            echo "Valor inválido. Digite apenas números (ex.: 12,5).\n";
        }
    }

    //le uma opcao de menu
    public static function lerOpcao($pergunta) {
        $texto = self::lerTexto($pergunta);
        if ($texto == '') {
            return -1;
        }
        for ($i = 0; isset($texto[$i]); $i++) {
            if ($texto[$i] < '0' || $texto[$i] > '9') {
                return -1;
            }
        }
        return (int) $texto;
    }

    //tira espacos,enter do comeco e do fim do texto
    private static function aparar($texto) {
        $tamanho = Auxiliar::tamanho($texto);

        $inicio = 0;
        while ($inicio < $tamanho && self::ehEspaco($texto[$inicio])) {
            $inicio++;
        }
        $fim = $tamanho - 1;
        while ($fim >= $inicio && self::ehEspaco($texto[$fim])) {
            $fim--;
        }

        $resultado = '';
        for ($i = $inicio; $i <= $fim; $i++) {
            $resultado = $resultado . $texto[$i];
        }
        return $resultado;
    }

    
    private static function ehEspaco($letra) {
        return $letra == ' ' || $letra == "\t" || $letra == "\r" || $letra == "\n";
    }
}
