
<?php echo $this->extend('Templates/base_page'); ?>

<?php echo $this->section('contenido'); ?>


<?php 
$pc = [];
for($i=0; $i <= 25; $i++){
  $pc[$i] = 'PC-'. $i .'_Soporte';
}
for($i=0; $i <= 25; $i++){
  $pc[$i+26] = 'PC-'. $i .'_Desarrollo';
}
?>

<!-- body -->
<?php echo view('usuario/navBar'); ?>

<div class="row min-hv-100 justify-content-center align-content-center m-0 p-0 px-4 pb-5">

  <div class="col col-0 col-lg-5 align-content-center text-center p-0 m-0 py-2 my-5 m-lg-0">
      <img class=" logo mx-0 px-0 object-fit-cover " width="100%" src="<?php echo base_url(); ?>images/logotechLab.png">
  </div>
  <div class="col col-12 col-lg-6 ps-lg-5 py-2 mt-4">
    <div class="fit-content col-12 p-0 mb-3">
      <h2 >Registro de Usuario</h2>
    </div>  
    <form class="row g-3" id="formularioUs" action="<?php echo base_url('registrarUsuario'); ?>" method="POST">
      <div class="col-md-8">
        <label for="nombre" class="form-label">Name</label>
        <input type="text" class="form-control" id="nombre" name="nombreCompleto" placeholder="Nombre Completo" required>
      </div>
      <div class="col-6 col-md-4">
        <!-- añadir funcion asignacion js -->
        <label for="inputNivel" class="form-label">Tipo de usuario</label>
        <select id="inputNivel" class="form-select" name="id_tipousuario" required>
          <option selected>Alumno</option>
          <option>Maestro</option>
          <option>Administrador</option>
        </select>
      </div>
      <div class="col-md-6">
        <label for="correo" class="form-label">Email</label>
        <input type="email" class="form-control" id="correo" name="correo" placeholder="Correo" required>
      </div>
      <div class="col-md-6">
        <label for="inputPassword4" class="form-label">Password</label>
        <input type="password" class="form-control" id="inputPassword4" name="contrasena" placeholder="Contraseña" required>
      </div>
      <div class="col-6 col-md-6">
        <label for="ncontrol" class="form-label ">N. de Control</label>
        <input type="text" class="form-control" id="ncontrol" name="numeroControlUsuario" placeholder="Numero de Control" maxlength="10" required>
      </div>
      <div class="col-6 col-md-6 d-none" id="divntrabajador">
        <label for="n_trabajador" class="form-label">N. de Trabajador</label>
        <input type="text" class="form-control" id="inputntrabajador" name="numeroDeTrabajador" placeholder="Numero de Trabajador" maxlength="4">
      </div>
      <div class="col-4 col-md-6" id="divGrupo">
        <label for="grupo" class="form-label">Grupo</label>
        <input type="text" class="form-control" id="inputGrupo" name="nombreGrupo" placeholder="Grupo" required>
      </div>
      <div class="col-6 col-md-6">
        <label for="numeroTelefono" class="form-label">Telefono</label>
        <input type="text" class ="form-control" id="numeroTelefono" name="telefono" placeholder="Numero de Telefono"
        maxlength="10">
      </div>      

      <div class="col-6 col-md-6 inputAsig d-none" id="divAsig">
        <label for="someinput" class="form-label">Asignatura</label>
        <input type="text" class="form-control" id="inputAsig" name="materia" placeholder="Asignatura">
      </div>
      <div class="col-6 col-md-6" id="divEquipo">
        <label for="inputEquipo" class="form-label">Equipo</label>
        <select id="inputEquipo" class="form-select" name="id_equipo" required>
          <option selected>Ninguno</option>
          <?php foreach($pc as $key => $elem): ?>
          <option><?= $elem ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <!--boton escondido y mensajes -->
      <div class="d-none">
        <button type="submit" id="btnsubmit"> </button>
      </div>
      <?php if (session()->has('error')): ?>
        <div class="col-12 alert alert-danger"> <?= session('error') ?> </div>
      <?php elseif(session()->has('success')): ?>
        <div class="col-12 success alert-success"> <?= session('success') ?> </div>
      <?php endif; ?>

    </form>

    <div class="col-12 text-center mt-4">
      <button data-bs-toggle="modal" data-bs-target="#modalseguridad" id="btnform" class="btn btn-primary px-4 py-2">Registrar</button>
    </div>

    <?php echo view('Templates/modal1'); ?>

  </div>
</div>

<div class="container px-3">

<table class="table table-hover table-bordered border-dark border-opacity-50 tabla-inv d-block d-lg-table overflow-x-scroll">
  <thead>
    <!--Titulo y boton -->
    <tr colspan="12">
      <th class="px-3" colspan="12">
        <div class="row align-content-center align-items-center">
          <div class="col-9">Tabla Producto</div>
          <div class="col-2"><button class="btn btn-success d-none enviar-data1 py-1">subir</button></div>
          <div class="col-1 text-end ps-1"> <i class="bi bi-info-circle"></i> </div>
        </div>
      </th>
    </tr>
  </thead>
  <tbody >
    <!--Fila del orden de la tabla -->
    <tr class="f-prod-orden">
      <td class="px-3" colspan="12">
        <strong>Orden:</strong>
        <?php if(!empty($productosC) && isset($productosC)){
          foreach($productosC as $elem){
          if($elem != "fecha_registro" && $elem != "id_producto"){
            echo $elem . ' |  ';
          }
          }; 
        }?>
        
      </td>
    </tr>
    <!-- Fila para poner el archivo y boton -->
    <tr>
      <td colspan="12">
        <div class="row">
          <div class="col-5">
            <input type="file" class="form-control input-file-jx">
          </div>
          <div class="col-3">
            <button class="btn btn-success d-none enviar-data2">subir</button>
          </div>
        </div>
      </td>
    </tr>
    <!--agregar boton ara reiniciar la tabla (eliminar lo subido) -->

  </tbody>

  <form id="form-productos" action="<?= base_url('subir_productos')?>" method="post" class="d-none"></form>
</table>

</div>
<style>
  body {
    font-family: 'Inter', sans-serif;
    background-image: linear-gradient(to left,rgb(101, 160, 121),rgb(0, 88, 40));
    width: 100% !important;
  }
</style>

<!-- body end -->
<?php echo $this->endSection(); ?>

<?php echo $this->section('scripts'); ?>

	<script src="<?php echo base_url(); ?>js/modal-seguridad.js"></script>
	<script src="<?php echo base_url(); ?>js/userRegis.js"></script>
  <script src="<?php echo base_url(); ?>css/bootstrap-5.3.7-dist/js/bootstrap.min.js"></script>
	<script src="<?php echo base_url(); ?>css/bootstrap-5.3.7-dist/js/bootstrap.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
	<script src="<?php echo base_url(); ?>js/globalfunc.js"></script>
	<script src="<?php echo base_url(); ?>js/upload-data.js"></script>
  
<?php echo $this->endSection(); ?>
