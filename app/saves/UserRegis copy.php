<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuariosModel;
use App\Models\GrupoModel;
use App\Models\AlumnosModel;
use App\Models\MaestrosModel;
use CodeIgniter\HTTP\ResponseInterface;

class UserRegis extends BaseController
{
    public function index()
    {
        $grupos = new GrupoModel();
        $data = $grupos->select('nombreGrupo')->findAll();
        return view('Restricted/userRegis', $data);
    }

    public function registrarUsuario(){
        $usuarios = new UsuariosModel();
        $grupos = new GrupoModel();
        $alumnos = new AlumnosModel();
        $profes = new MaestrosModel();
        $reglas = [
            'nombreCompleto' => 'required|min_length[3]',
            'correo' => 'required|valid_email',
            'contrasena' => 'required|min_length[3]',
            'numeroControlUsuario' => 'required|min_length[3]',
            'id_tipousuario' => 'required'//|min_length[3],
        ];
        
        $post = $this->request->getPost();
        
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
            //return redirect()->back()->withInput()->with('error', 'Los datos ingresados son erroneos o estan incompletos');
            return redirect()->to('Restricted/userRegis')->with('error', 'Los datos ingresados son erroneos o estan incompletos');
        }

        $arr = [];
        foreach (array_keys($reglas) as $val) {
            $arr[$val] = $post[$val] ?? null;
        }

        //telefono opcional si no esta vacio y guarda id grupo
        
        $post['telefono'] != "" ?  $arr['telefono'] = $post['telefono'] : null;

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

}
