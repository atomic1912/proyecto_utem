<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Perfil extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')){
            return view('usuario/perfil');
        }else{
            return view('errors/html/error_404');
        }

    }
}
