<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GrupoController extends Controller
{
    public function index()
    {
        $grupo = "Twice";
        $tema = "Yes or yes";
        $integrantes = ["Sofía", "Camila"];

        return view('grupo', compact('grupo', 'tema', 'integrantes'));
    }
    public function twice()
{
    return view('twice');
}
}