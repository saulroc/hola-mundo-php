<?php
require "calculadora.php";

class CalculadoraCientifica extends Calculadora {
    
    public function potencia (int $base, int $exponente): int {
        return pow($base, $exponente);
    }

    public function raizCuadrada (int $numero): float {
        
        if ($numero < 0)
            throw new Exception("No se puede calcular la raíz cuadrada de un número negativo");
        
        return sqrt($numero);
    }
}