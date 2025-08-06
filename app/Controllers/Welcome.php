<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Welcome extends BaseController 
{
	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		//$this->load->view('Templates/head');
		//$this->load->view('Principal/body');
		//$this->load->view('Templates/footer');
		//$this->load->view('Modals/modalesIndex');

	}

	public function login(){
		//$this->load->view('Templates/head');
		//$this->load->view('vwlogin/login');
		//$this->load->view('Templates/footer');
	}

	
}
