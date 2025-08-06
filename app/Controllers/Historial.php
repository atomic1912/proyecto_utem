<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Historial extends BaseController {

    public function index() {

        
        $database = \Config\Database::connect();

        $tabla = $database->table('reporte r');
        $tabla->select('r.*, u.nombreCompleto');
        $tabla->join('usuario u', 'u.numeroControlUsuario = r.numeroControlUsuario');
        //$tabla->where('r.numeroControlUsuario', $this->session->get('numeroControlUsuario') );
        
        $data['reportes'] = $tabla->get()->getResultArray();
        //print_r($data['reportes']);
        return view('usuario/Historial', $data);
    }
}
