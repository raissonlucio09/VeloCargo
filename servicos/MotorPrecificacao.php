<?php


require_once 'modelos/Auxiliar.php';
require_once 'pedidos/Volume.php';

/**
 *   Custo base = (distancia x custo/km do veiculo) + (peso total x taxa/kg do veiculo)
 *   Adicionais = +12% do custo base se tiver volume FRAGIL
 *                  +18% do custo base se tiver volume refrigerado
 *   Subtotal= custo base + adicionais
 *   Desconto= 8% do subtotal para cliente corporativo acima de 50 km
 *   Valor frete = subtotal - desconto
 *   Seguro= 4% do subtotal, obrigatorio se for frágil, refrigerado ou frete de alto valor
 *   total= valor do frete + premio do seguro
 */
class MotorPrecificacao {

    const ADICIONAL_FRAGIL = 0.12;
    const ADICIONAL_REFRIGERADO = 0.18;
    const TAXA_SEGURO= 0.04;
    const LIMITE_ALTO_VALOR= 1500;




    //custo base
    public function calcularCustoBase($pedido) {
        $veiculo = $pedido->getVeiculo();
        if ($veiculo == null) {
            return 0;
        }
        $deslocamento = $pedido->getDistanciaKm() * $veiculo->calcularCustoPorKm();
        $porPeso      = $pedido->getPesoTotal() * $veiculo->getTaxaPorKg();
        return Auxiliar::arredondar($deslocamento + $porPeso);
    }

    //adicional de 12%
    public function calcularAdicionalFragil($pedido) {
        if ($pedido->temVolumeDaClassificacao(Volume::FRAGIL)) {
            return Auxiliar::arredondar($this->calcularCustoBase($pedido) * self::ADICIONAL_FRAGIL);
        }
        return 0;
    }

    //taxa de controle termico de 18%
    public function calcularAdicionalRefrigerado($pedido) {
        if ($pedido->temVolumeDaClassificacao(Volume::REFRIGERADA)) {
            return Auxiliar::arredondar($this->calcularCustoBase($pedido) * self::ADICIONAL_REFRIGERADO);
        }
        return 0;
    }



    //subtotal
    public function calcularSubtotal($pedido) {
        return Auxiliar::arredondar($this->calcularCustoBase($pedido)
                   + $this->calcularAdicionalFragil($pedido)
                   + $this->calcularAdicionalRefrigerado($pedido));
    }

    //o pedido n sabe se o cliente e corporativo, pergunta ao proprio cliente
    public function calcularDesconto($pedido) {
        $percentual = $pedido->getCliente()->getPercentualDesconto($pedido->getDistanciaKm());
        return Auxiliar::arredondar($this->calcularSubtotal($pedido) * $percentual);
    }




    //valor final do frete
    public function calcularValorFrete($pedido) {
        return Auxiliar::arredondar($this->calcularSubtotal($pedido) - $this->calcularDesconto($pedido));
    }



    //seguro obrigatorio
    public function exigeSeguro($pedido) {
        if ($pedido->temVolumeDaClassificacao(Volume::FRAGIL)) {
            return true;
        }
        if ($pedido->temVolumeDaClassificacao(Volume::REFRIGERADA)) {
            return true;
        }
        return $this->calcularSubtotal($pedido) >= self::LIMITE_ALTO_VALOR;
    }



    //premio do seguro
    public function calcularPremio($pedido) {
        if (!$this->exigeSeguro($pedido)) {
            return 0;
        }
        return Auxiliar::arredondar($this->calcularSubtotal($pedido) * self::TAXA_SEGURO);
    }



    //o que o cliente paga no total
    public function calcularValorTotal($pedido) {
        return Auxiliar::arredondar($this->calcularValorFrete($pedido) + $this->calcularPremio($pedido));
    }
}
