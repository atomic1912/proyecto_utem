  
  <?php $session = session(); ?>

  <!-- eliminado fixed-top -->


<nav class="navbar navbar-expand-lg navbar-dark bg-dark ">
  <div class="container-fluid">
    
  <!-- Logo y enlace a la página de inicio -->
    <a class="navbar-brand col-1 object-fit-cover" href="<?php echo base_url(); ?>" >
      <img class="logo mx-0 px-0" width="45" src="<?php echo base_url(); ?>images/LogotechLab1.png">
    </a>
    
    <!-- Botón de hamburguesa para dispositivos móviles -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Elementos del Navbar -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <!-- Elemento central del Navbar -->
        <li class="nav-item m-0 p-0">
        	<h4 class="navbar-brand text-white m-0 p-0">UTeMTechLab Control</h4>
        </li>
      </ul>

      <!-- Elementos del Navbar a la derecha -->
       <ul class="navbar-nav">

       <?php if (!session()->get('logged_in')): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo base_url('vwlogin/login'); ?>">Inicio de sesión</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo base_url('')?>">Acerca de</a></li>
          <li class="nav-item"> <a class="nav-link" href="#">Contacto</a> </li>
        <?php else: ?>
          <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('')?>">Inicio</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('')?>">Horarios</a></li>
          <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('usuario/inventario')?>">Inventario</a></li>
            <!-- Apartados de Maestro -->
          <?php if ($session->id_tipousuario == 2): ?>
            <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('')?>">Asignaciones</a></li>
          <?php endif; ?>
            <!-- Apartados de Admin -->
          <?php if ($session->id_tipousuario == 3): ?>
            <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('usuario/Historial')?>">Historial</a></li>
            <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('Restricted/userRegis')?>">Registro</a></li>
          <?php endif; ?>
          <li class="nav-item"> <a class="nav-link" href="<?php echo base_url('usuario/perfil')?>">Perfil</a></li>    
          <li class="nav-item"><a class="nav-link" href="<?php echo base_url('logout')?>">Acerca de</a></li>

        <?php endif; ?>
      

      </ul>
    </div>
  </div>
</nav>