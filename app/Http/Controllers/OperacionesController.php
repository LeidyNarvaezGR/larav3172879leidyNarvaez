<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionesController extends Controller
{



    public function Multiplicar($num1, $num2)
    {

        $resultado = $num1 * $num2;

        return "El resultado de la multiplicacion es: " . $resultado;
    }

    public function dividir($num1, $num2)
    {

        $resultado = $num1 / $num2;

        return "El resultado de la division es: " . $resultado;
    }
    public function cuadratica($a, $b, $c)
    {

       $discriminante = ($b * $b) - (4 * $a * $c);

    $x1 = (-$b + sqrt($discriminante)) / (2 * $a);
    $x2 = (-$b - sqrt($discriminante)) / (2 * $a);

    return "Las soluciones son: x1 = $x1 y x2 = $x2";
    }

    public function areaTriangulo($base, $altura)
    {
         $area = ($base * $altura) / 2;
    return "El área del triángulo es: " . $area;
    
    }
    public function areaCirculo($radio)
    {
    $area = pi() * ($radio * $radio);
    return "El área del círculo con radio $radio es: " . $area;
    }

    public function factorial ($num){
        $resultado = 1;
    for ($i = 1; $i <= $num; $i++) {
        $resultado *= $i;
    }

    return "El factorial de $num es: " . $resultado;
    }
    
    public function primo($num)
{
    $contador = 0;

    for ($i = 1; $i <= $num; $i++) {
        $contador += ($num % $i == 0);
    }

    return $contador == 2 
        ? "El número $num es primo." 
        : "El número $num no es primo.";
}
public function amigos($num1, $num2)
{
    $suma1 = 0;
    $suma2 = 0;

    // Suma de divisores propios de num1
    for ($i = 1; $i < $num1; $i++) {
        $suma1 += ($num1 % $i == 0) ? $i : 0;
    }

    // Suma de divisores propios de num2
    for ($j = 1; $j < $num2; $j++) {
        $suma2 += ($num2 % $j == 0) ? $j : 0;
    }

    return ($suma1 == $num2 && $suma2 == $num1)
        ? "Los números $num1 y $num2 son amigos."
        : "Los números $num1 y $num2 no son amigos.";
}

}