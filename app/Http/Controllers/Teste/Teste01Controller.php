<?php

namespace App\Http\Controllers\Teste;

use App\Http\Controllers\Controller;

class Teste01Controller extends Controller
{
    public function Facerca()
    {
        return view('acercade');
    }

    public function Fcontactos()
    {
        return view('contactos');
    }

    public function Fservicos()
    {
        $servicos = ['Importação', 'Exportação', 'Encomendas'];

        return view('servicos', compact('servicos'));
    }
}
