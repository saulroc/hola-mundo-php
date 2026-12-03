<?php
class Calculadora {
    
    public function suma (int $primerOperando, int $segundoOperando): int {
        return $primerOperando + $segundoOperando;
    }

    public function resta (int $primerOperando, int $segundoOperando): int {
        return $primerOperando - $segundoOperando;
    }

    public function multiplicacion (int $primerOperando, int $segundoOperando): int {
        return $primerOperando * $segundoOperando;
    }

    public function division (int $primerOperando, int $segundoOperando): int {
        if ($segundoOperando == 0)
            throw new Exception("No se puede dividir por cero");
        
        return $primerOperando / $segundoOperando;
    }
}