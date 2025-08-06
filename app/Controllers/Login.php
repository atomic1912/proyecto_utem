<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuariosModel;

class Login extends BaseController
{

    public function index()
    {
        
        //$this->session->set('usuario_id', 'undefined'); // $_SESSION['usuario_id'] = 'undefined';
        
        //print_r($session);
        return view('vwlogin/login');
    }

    public function loginFunc()
    {
        $reglas = [
            //'correo' => 'required|valid_email',
            'correo' => 'required',
            'contrasena' => 'required|min_length[3]'
        ];

        if (!$this->validate($reglas)){
            return redirect()->back()->withInput()->with('errors', 'El Usuario o la contraseña son incorrectos');
        }

        $gmail = $_POST['correo'];
        $password =  $_POST['contrasena'];

        $usuariosmodel = new UsuariosModel();
        $usuarios = $usuariosmodel->findAll();
        // usuarios es un array de arrays, cada uno con los datos de un usuario
        // Ejemplo: $usuarios = [['userName' => 'usuario1', 'contrasena' => 'contrasena1'],

        $error = 'Usuario o contraseña incorrectos, intente nuevamente.';

        $pos = array_search($gmail, array_column($usuarios, 'correo')); 
        // busca el correo en el array de usuarios y devuelve la posición del mismo, si no lo encuentra devuelve false
        //print_r($usuarios);
        //print_r(" ---> ".$pos. " <--- ");

        if ($pos === false){ // si no se encuentra el correo en el array de usuarios
            session()->setFlashdata('emailsaved', $gmail);
            return redirect()->back()->with('error',$error);
        }

        if ($password == $usuarios[$pos]['contrasena']) { // con hash(encryptacion) ->password_verify($password, $usuarios[$gmail]['contrasena'])
            $user = $usuarios[$pos];
            $this->setSession($user);
            return redirect()->to(base_url());
        }else{
            session()->setFlashdata('emailsaved', $gmail);
            return redirect()->back()->with('error', $error);
        }
    }

    public function setSession($udata)
    {
        $data = ['logged_in' => true];
        foreach ($udata as $key=>$elem){
            $data[$key]= $elem ;
        }

        $this->session->set($data);
        //$this->session->remove('telefono');
    }

    public function logout(){
        if($this->session->get('logged_in')){
            $this->session->destroy();
        }
        return redirect()->to(base_url());
    }
}
