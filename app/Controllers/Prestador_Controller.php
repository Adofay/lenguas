<?php

namespace App\Controllers;

class Prestador_Controller extends BaseController
{
    public function index(): string
    {
        return view('prestador/list');
    }
    public function plantilla()
    {
        return view('plantilla');
    }
}
