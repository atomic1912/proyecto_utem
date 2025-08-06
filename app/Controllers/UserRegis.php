<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuariosModel;
use App\Models\InventarioModel;
use App\Models\GrupoModel;
use App\Models\AlumnosModel;
use App\Models\UbicacionesModel;
use App\Models\MaestrosModel;
use CodeIgniter\HTTP\ResponseInterface;
use PharIo\Manifest\ContainsElement;

class UserRegis extends BaseController
{
    public function index()
    {
        $grupos = new GrupoModel();
        
        $db = \Config\Database::connect();
        $query = $db->query('DESCRIBE productos');
        $productos = $query->getResultArray();
        foreach ($productos as $campo) { $temp[] = $campo['Field']; }
        $data['productosC'] = $temp;
        //$data = [];
        //print_r($data['productosC']);
        return view('Restricted/userRegis', $data);
    }

    public function registrarUsuario(){
        $usuarios = new UsuariosModel();
        $grupos = new GrupoModel();
        $alumnos = new AlumnosModel();
        $profes = new MaestrosModel();
        
        $post = $this->request->getPost();

        //-------- Definicion de reglas 
        $reglas = [
            'nombreCompleto' => 'required|min_length[3]',
            'correo' => 'required|valid_email',
            'contrasena' => 'required|min_length[3]',
            'numeroControlUsuario' => 'required|min_length[3]',
            'id_tipousuario' => 'required'//|min_length[3],
        ];
                
        if(isset($post['id_tipousuario'])){
            switch($post['id_tipousuario']){
                case 'Alumno': 
                    $reglas["nombreGrupo"] = 'required'; 
                    break;       
                default:
                    $reglas["materia"] = 'required'; 
                    $reglas["numeroDeTrabajador"] = 'required'; 
                    break;
            }
        }else{
            return redirect()->to('Restricted/userRegis')->with(
                'error', 'Los datos ingresados son erroneos o estan incompletos');
        }
        
        if (!$this->validate($reglas)){
            return redirect()->to('Restricted/userRegis')->with('error', 'Los datos ingresados son erroneos o estan incompletos');
        }

        //-------- Datos a insertar
        $arr = [];
        foreach (array_keys($reglas) as $val) {
            $arr[$val] = $post[$val] ?? null;
        }
        
        $post['telefono'] != "" ?  $arr['telefono'] = $post['telefono'] : null;

        //--------- Manipulacion de Base de Datos
        try { 
            $temp = $usuarios->where('correo', $post['correo'])->findAll();
            if (!empty($temp)){
                return redirect()->to('Restricted/userRegis')->with('error', 'Ya existe una cuenta con ese correo');
            }

            switch($post['id_tipousuario']){

                case 'Alumno':
                    $arr["id_tipousuario"] = 1;
                    $id_grupo = $grupos->where('nombreGrupo', $post['nombreGrupo'])->first(); // Devuelve solo una fila
                    $alumnos->insert([
                        'numeroControlUsuario' => $post['numeroControlUsuario'],
                        'id_grupo' =>  $id_grupo['id_grupo'],
                    ]);
                    break;
                case 'Maestro':
                    $arr["id_tipousuario"] = 2;
                    $profes->insert([
                        'numeroControlMaestro' => $post['numeroControlUsuario'],
                        'numeroDeTrabajador' => $post['numeroDeTrabajador'],
                        'materia' => $post['materia'],
                    ]);
                    break;
                case 'Administrador':
                    $arr["id_tipousuario"] = 3;
                    $profes->insert([
                        'numeroControlMaestro' => $post['numeroControlUsuario'],
                        'numeroDeTrabajador' => $post['numeroDeTrabajador'],
                        'materia' => $post['materia'],
                    ]);
                default: break;
            }
            $usuarios->insert($arr);

        } catch (\Exception $e) {
            //return view('home_page', $error);
            
            return redirect()->to('Restricted/userRegis')->with('error', 'Algo fallo de el Regsitro: ' . $e->getMessage());
        }

        //'contrasena' => password_hash($post['contrasena'], PASSWORD_DEFAULT), // Encriptar la contraseña
        // Aquí se guardaría el usuario en la base de datos
        // ...            
        return redirect()->to('Restricted/userRegis')->with('success', 'Usuario registrado correctamente');
        //return view ('Restricted/userRegis', $error);
    }

    public function subir_productos()
    {
        $inventario = new InventarioModel();
        $ubicacionesDB = new UbicacionesModel();

        $ubicaciones = $ubicacionesDB->select(['id_ubicacion', 'nombreUbicacion'])->findAll();
        
        $post = json_decode($this->request->getPost('datos_json'), true);
        
        //-------- Datos
        try { 
        
            $etiquetasBD = $this->getcols('productos');

            foreach ($post as $col){
                $arr = [];
                foreach ($etiquetasBD as $etiqueta){
                    if($etiqueta == 'fecha_registro'){
                        continue; // No se necesita este etiqueta
                    }else if($etiqueta == 'id_ubicacion'){
                        foreach ($ubicaciones as $ubicacion){               
                            if($this->isSimilar($ubicacion['nombreUbicacion'], $col['id_ubicacion'])){
                                $arr[$etiqueta] = $ubicacion['id_ubicacion'] ?? null;
                            }
                        }
                    }else {
                        isset($col[$etiqueta]) ? $arr[$etiqueta] = $col[$etiqueta] : null;
                    }
                }
                $inventario->insert($arr);
            }

        //--------- Manipulacion de Base de Datos
        } catch (\Exception $e) {
            return redirect()->to('Restricted/userRegis')->with('error', 'Algo fallo al subir el producto: ' . $e->getMessage());
        }

        return redirect()->to('Restricted/userRegis')->with('success', 'Producto subido correctamente');
    }

    function getcols($tabla) {
        $db = \Config\Database::connect();
        $query = $db->query("DESCRIBE `$tabla`");
        $result = $query->getResultArray();

        $etiquetas = [];
        foreach ($result as $campo) {
            $etiquetas[] = $campo['Field'];
        }

        return $etiquetas;
    }

    function isSimilar($a, $b, $umbral = 78) {
        similar_text(mb_strtolower($a), mb_strtolower($b), $porcentaje);
        return $porcentaje >= $umbral;
    }

}
