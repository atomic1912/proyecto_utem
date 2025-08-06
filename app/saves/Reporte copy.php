<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuariosModel;
use CodeIgniter\HTTP\ResponseInterface;

class Reporte extends BaseController
{
    public function index(){

        if (session()->get('logged_in')){
            return view("usuario/Reportes");
        }else if (!session()->get('logged_in')){
            return view("vwlogin/login");
        }else{
            return view('errors/html/error_404');
        }
    }


    public function enviarReporte(){
        $reglas = [
            'input_ubicacion' => 'required',
            'input_desc' => 'required|min_length[4]',
            'formNum' => 'required'
        ];

        $post = $this->request->getPost();
    
        if (isset($post['formNum'])){
            switch($post['formNum']){
                case '1': 
                    $reglas["input_numserie"] = 'required';
                    $reglas["input_numinventario"] = 'required';
                    $reglas["input_nummesa"] = 'required';
                    $reglas["input_mesa"] = 'required';   
                    break;               
                case '2': 
                    $reglas["input_ubicacionex"] = 'required|min_length[4]';
                    $reglas["input_tipo"] = 'required';
                    break;
                default: break;
            }
        }else{
            return redirect()->to('Restricted/userRegis')->with(
                'error', 'Los datos ingresados son erroneos o estan incompletos');
        }

        if (!$this->validate($reglas)){
            //return redirect()->back()->withInput()->with('error', 'Los datos ingresados son erroneos o estan incompletos');
            return redirect()->to('Restricted/userRegis')->with('error', 'Los datos ingresados son erroneos o estan incompletos');
        }


        $ubicacionKeys = ['input_ubicacion', 'input_mesa', 'input_nummesa', 'input_ubicacionex'];

        $ubicacion = '';
        $detalles = '';

        // Recorremos todos los campos válidos (usando las claves de las reglas)
        foreach (array_keys($reglas) as $campo) {
            if (!isset($post[$campo])) continue; // ignorar si no se envió

            if (in_array($campo, $ubicacionKeys)) {
                // Agregar al string de ubicación
                $ubicacion .= ucfirst(str_replace('input_', '', $campo)) . ": " . $post[$campo] . "\n";
            } else {
                // Agregar al string de detalles
                $detalles .= ucfirst(str_replace('input_', '', $campo)) . ": " . $post[$campo] . "\n";
            }
        }

        // logica para base de datos
        try{
            $usuarios = new UsuariosModel();
            //cambiar la tabla de usuarios a reportes!
            $usuarios->insert([
                'id_remitente' => $this->session->get('id_usuario'), 
                'ubicacion' => trim($ubicacion),
                'descripcion' => trim($detalles)
            ]);

        }catch(\Exception $e){
            //return view('home_page', $error);
            return redirect()->to('usuario/Reportes')->with('error', 'Algo fallo de el Regsitro: ' . $e->getMessage());
        }
        

    }

}
