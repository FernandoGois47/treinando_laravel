<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home(){
        
        $mostrarRodape = true;
        $userType = 'admin'; 

        return view('home', [
            'mostrarRodape' => $mostrarRodape,
            'userType' => $userType,
        ]);
    }
    public function servico(){
        $titulo = "Serviços";

        $servico = [
            ['name' => 'Serviço 01', 'description' => 'Descrição do serviço 01'],
            ['name' => 'Serviço 02', 'description' => 'Descrição do serviço 02'],
        ];


        return view('servico', ['servico' => $servico]);
    }
    public function contato(){

        $dataAtual = date('m/Y');
        return view('contato');
    }
        
    
}
