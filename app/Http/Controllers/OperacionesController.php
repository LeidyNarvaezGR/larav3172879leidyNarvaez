<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\add;
use App\Models\Restar;
use App\Models\Division;
use App\Models\Multiply;
use App\Models\quadratic;
use App\Models\AreaTriangle;
use App\Models\Prime;
use App\Models\AreaCircle;
use App\Models\Factorial;
use App\Models\Friend;


class OperacionesController extends Controller
{



    public function frm_add()
{
    return view('frm_add');
}

public function add(Request $request)
{
    $add = new Add();

    $add->num1 = $request->numero1;
    $add->num2 = $request->numero2;
    $add->result = $add->num1 + $add->num2;

    $add->save();

    return $add;

    }


    public function frm_restar()
    {
        return view('frm_restar');
    }

    public function restar(Request $request)
    {
       $add = new restar();

    $add->num1 = $request->numero1;
    $add->num2 = $request->numero2;

    $add->result = $add->num1 - $add->num2;
    $add->save();

    return $add;
    
    }

    public function frm_multiply()
    {
    return view('frm_multiply');
    }

    public function multiply(Request $request)
    {
    $multiply = new Multiply();

    $multiply->num1 = $request->numero1;
    $multiply->num2 = $request->numero2;
    $multiply->result = $multiply->num1 * $multiply->num2;

    $multiply->save();

    return $multiply;
    }

    public function frm_division()
    {

        return view('frm_division');

    }



    public function division(Request $request)
    {
       $division = new Division();

    $division->num1 = $request->numero1;
    $division->num2 = $request->numero2;

    if ($division->num2 == 0) {
        return 'Cannot divide by zero';
    }

    $division->result = $division->num1 / $division->num2;
    $division->save();

    return $division;
    }

     public function frm_quadratic()
    {

        return view('frm_quadratic');

    }



    public function quadratic(Request $request)
    {
   $quadratic = new Quadratic();
    $a = $request->a;
    $b = $request->b;
    $c = $request->c;

    $resultado = "";

    if ($a == 0) {
        $resultado = " el valor de 'a' no puede ser cero.";
    } else {
        $discriminante = ($b * $b) - (4 * $a * $c);

        if ($discriminante < 0) {
            $resultado = "el discriminante es negativo, no hay soluciones reales.";
        } else {
            $x1 = (-$b + sqrt($discriminante)) / (2 * $a);
            $x2 = (-$b - sqrt($discriminante)) / (2 * $a);

            $resultado = "Las soluciones son: x1 = $x1 y x2 = $x2";
               $quadratic->num1 = $a;
            $quadratic->num2 = $b;
            $quadratic->num3 = $c;
            $quadratic->result1 = $x1;
            $quadratic->result2 = $x2;
            $quadratic->save();

            
            
        }
        $quadratic->save();
    }

    return $resultado;

    }
    

       public function frm_areaTriangle()
    {
    return view('frm_areaTriangle');
    }

    public function areaTriangle(Request $request)
    {
    $areaTriangle = new AreaTriangle();

    $areaTriangle->base = $request->base;
    $areaTriangle->height = $request->height;
    $areaTriangle->result = ($areaTriangle->base * $areaTriangle->height) / 2;

    $areaTriangle->save();

    return $areaTriangle;
    }

    


    public function frm_areaCircle()
    {
    return view('frm_areaCircle');
    }

    public function areaCircle(Request $request)
    {
    $areaCircle = new AreaCircle();

   $areaCircle->radio = $request->radio;
    $areaCircle->result = 3.1416 * ($areaCircle->radio * $areaCircle->radio);
    $areaCircle->save();

    return $areaCircle;
}

     public function frm_factorial()
    {

        return view('frm_factorial');

    }



    public function factorial(Request $request)
    {
     $factorialModel = new Factorial();

    $number = $request->number;
    $result = 1;

    if ($number < 0) {
        return 'No factorial for negative numbers';
    }

    for ($i = 1; $i <= $number; $i++) {
        $result = $result * $i;
    }

    $factorialModel->number = $number;
    $factorialModel->result = $result;

    $factorialModel->save();

    return $factorialModel;
    }

   public function frm_prime()
   {
    return view('frm_prime');
   }

    public function prime(Request $request)
    {
      $prime = new Prime();

    $numero = $request->number;
    $contador = 0;

    for ($i = 1; $i <= $numero; $i++) {
        if ($numero % $i == 0) {
            $contador++;
        }
    }

    $prime->number = $numero;

    if ($contador == 2) {
        $prime->result = 'Prime';
    } else {
        $prime->result = 'Not prime';
    }

    $prime->save();

    return $prime;
}

  public function frm_friend()
{
    return view('frm_friend');
}

public function friend(Request $request)
{
    $friend = new Friend();

   $numero1 = $request->number1;
   $numero2 = $request->number2;

    $suma1 = 0;
    $suma2 = 0;

    for ($i = 1; $i < $numero1; $i++) {
        if ($numero1 % $i == 0) {
            $suma1 = $suma1 + $i;
        }
    }

    for ($i = 1; $i < $numero2; $i++) {
        if ($numero2 % $i == 0) {
            $suma2 = $suma2 + $i;
        }
    }
    $friend->number1 = $numero1;
    $friend->number2 = $numero2;
    $friend->result = 'Friends'; 

    if ($suma1 == $numero2 && $suma2 == $numero1) {
        $friend->result = 'Friends';
    } else {
        $friend->result = 'Not friends';
    }

    $friend->save();

    return $friend;
    }
}