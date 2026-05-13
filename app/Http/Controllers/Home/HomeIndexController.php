<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeIndexController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {

        $persons = [
            ['name' => 'Nome Completo', 'losted' => 1],
            ['name' => 'Maria Aparecida Silva', 'losted' => 1],
            ['name' => 'José Pereira Souza', 'losted' => 1],
            ['name' => 'Ana Clara Martins', 'losted' => 1],
        ];

        return view('home.index', compact('persons'));
    }
}
