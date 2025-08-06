<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuariosModel;
use App\Models\ReportesModel;
use App\Models\InventarioModel;
use CodeIgniter\HTTP\ResponseInterface;
use SebastianBergmann\CodeCoverage\Driver\Selector;

class Inventario extends BaseController
{
    public function index(){

        $reportes = new ReportesModel();
        
        $data['reportes'] = $reportes->where('numeroControlUsuario',$this->session->get('numeroControlUsuario'))->findAll();

        $database = \Config\Database::connect();
        $tabla = $database->table('productos p');
        $tabla->select('p.nombre_producto, p.Marca, p.Modelo, c.nombre_categoria, e.nombre_estado'); // si también quieres estado
        $tabla->join('categorias c', 'p.id_categoria = c.id_categoria');
        $tabla->join('estados e', 'p.id_estado = e.id_estado'); // si tienes otra tabla para los estados
        $data['productos'] = $tabla->get()->getResultArray();

        if (session()->get('logged_in')){
            //print_r( $this->session->get('id'));
            return view("usuario/inventario", $data);
           // print_r( $this->session->get('id'));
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
                'error', '1Los datos ingresados son erroneos o estan incompletos 1');
        }

        if (!$this->validate($reglas)){
            //return redirect()->back()->withInput()->with('error', 'Los datos ingresados son erroneos o estan incompletos');
            return redirect()->to('Restricted/userRegis')->with('error', 'Los datos ingresados son erroneos o estan incompletos');
        }
        try{
        unset($reglas["formNum"]);
        $detalles = '';

        // Recorremos todos los campos válidos (usando las claves de las reglas)
        foreach (array_keys($reglas) as $campo) {
            if (!isset($post[$campo])) continue; // ignorar si no se envió
            //poner los detalles de la ubicacion y motivo
            if ($campo!='input_ubicacion'){
                $detalles .= str_replace('input_', '', $campo) . ": " . $post[$campo] . ", " . "\n";
            }
        }

        // logica para base de datos

            $reportes = new ReportesModel();
            //cambiar la tabla de reportes a reportes!
            $reportes->insert([
                'numeroControlUsuario' => $this->session->get('numeroControlUsuario'), 
                'id_ubicacion' => $post['input_ubicacion'],
                'detalles' => trim($detalles)
            ]);

        }catch(\Exception $e){
            //return view('home_page', $error);
            return redirect()->to('usuario/Reportes')->with('error', 'Algo fallo de el Registro: ' . $e->getMessage());
        }
        return redirect()->to('usuario/Reportes')->with('success', 'Reporte enviado');
    }

    public function showReportes(){

    }
}
