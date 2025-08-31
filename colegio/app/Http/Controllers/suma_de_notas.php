<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class suma_de_notas extends Controller
{
    
    
    public function formulario(){
        return view('formulario');



    }

    public function respuesta( Request $request){
        $n1 = $_REQUEST['n1'];
        $n2 = $_REQUEST['n2'];
        $n3 = $_REQUEST['n3'];

        $suma = $n1 + $n2 + $n3;
        $promedio = $suma / 3;



        return view('resultado', compact('suma', 'promedio'));

    }





}
