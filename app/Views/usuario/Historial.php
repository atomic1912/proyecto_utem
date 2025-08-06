

<?php

use function PHPUnit\Framework\isEmpty;
use function PHPUnit\Framework\isNan;
use function PHPUnit\Framework\isNull;

 echo $this->extend('Templates/base_page'); ?>

<?php echo $this->section('contenido'); ?>
<!-- body -->
<?php echo view('usuario/navBar'); ?>

<?php $session = session(); 
$dia; $mes; $año; $hr;
?>

<div class="container min-hv-100">

  <div class="row flex-lg-nowrap mt-2">
    <div class="col-lg-2 mb-3">
      <div class="card p-3">
        <?php if ($session->id_tipousuario == 3):?>
          <button id="btnglobal" class="btn btn-close-white text-start mb-2">Reportes</button>
        <?php endif;?>   
        <button id="btnhistorial" class="btn btn-close-white text-start mb-2">Reportes</button>
      </div>
    </div>

    <div class="col-lg-10">
      <div class="row">
        <div class="col mb-3 ">
          <div class="card min-vh">
            <!-- interfaz de creacion de reportes -->
            <?php if (session()->has('error')): ?>
               <div id="errorDiv" class="col-12 alert alert-danger"> <?= session('error') ?> </div>
            <?php endif; ?>

            
            <!-- fechas de los reportes -->
            <?php if ($session->id_tipousuario == 3):?>
              <div id="wglobal" class="card-body p-4 px-5 d-none">
                <h2 class="mt-3 mb-2">Reportes de todos los Usuarios</h2>

                <div class="input-group rounded mb-3">
                  <input id="grsearch-input" type="search" class="form-control rounded" placeholder="Search" aria-label="Search" aria-describedby="search-addon" />
                  <span class="input-group-text border-0" id="search-addon">
                    <i class="bi bi-search"></i>
                  </span>
                </div>

                <div class="row rounded fs-6 mb-3">
                  <div class="radio-group-1 col-6"> 
                    <input type="radio" name="radios-gr" id="grb-todas" class="col-3" checked="true" value="todos"/>
                    <label for="grb-todas">Todos</label>

                    <input type="radio" name="radios-gr" id="grb-pendientes" class="col-3" value="pendiente"/>
                    <label for="grb-pendientes">Pendientes</label>

                    <input type="radio" name="radios-gr" id="grb-resueltas" class="col-3" value="resuelto"/>
                    <label for="grb-resueltas">Resueltos</label>
                  </div>

                  <div class="row col-5">
                    <label for="greportes-mesInput" class="col-4 align-content-center">Buscar Mes:</label>
                    <input id="greportes-mesInput" class=" col-6 form-control" type="text" maxlength="5"  placeholder="mes-año, 12-25" >
                  </div>

                </div>

                <div class="justify-content-center">
                  <?php if(!empty($reportes)): ?>
                  <table class="table table-hover table-bordered tabla-greportes">
                    <thead class="table-success">
                      <tr>
                        <th scope="col">Remitente</th>
                        <th scope="col">Detalles</th>
                        <th scope="col">Creacion</th>
                        <th scope="col">Comentarios</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                      </tr>
                    </thead>
                    <tbody>
                        <?php foreach($reportes as $reporte): ?>
                          <tr>
                            <?php  
                              $dia = substr($reporte['creacion'], 8, 2 );$mes = substr($reporte['creacion'], 5, 2 );
                              $año = substr($reporte['creacion'], 0, 4 );$hr = substr($reporte['creacion'], 11, 8 );?>
                            <td><?= $reporte['nombreCompleto'] ?></td>
                            <td><?= $reporte['detalles'];?></td>
                            <td><?= $dia.'-'.$mes.'-'.$año.' '.$hr?></td>
                            <td><?= ucfirst($reporte['observaciones']);?></td>
                            <td><?= ucfirst($reporte['estadoReporte']);?></td>
                            <td>
                                <a href="#" class="col-lg-12 btn btn-success btn-sm me-2">Resuelto</a>
                                <a href="#" class="col-lg-12 btn btn-warning btn-sm me-2">Comentar</a>
                                <button type="button" class="col-lg-12 btn btn-danger btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#" data-bs-id="1">Eliminar</button>
                            </td>
                          </tr>
                        <?php endforeach ;?>
                    </tbody>
                  </table>

                  <?php else: ?>        
                    <div class="container py-5">
                      <div class="text-center">
                        <div class="mb-4">
                          <i class="bi bi-emoji-grin" style="font-size: 4rem; color: #6c757d;"></i>
                        </div>
                        <h4 class="text-muted">No hay datos disponibles</h4>
                        <p class="text-secondary">Actualmente no se encontraron registros en la tabla.</p>
                      </div>
                    </div>
                  <?php endif; ?>

                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- modal -->
    <?php echo view('templates/modal1') ?>

  </div>
</div>

<!-- segundo view -->
<?php echo $this->endSection(); ?>

<?php echo $this->section('scripts'); ?>

  <script>
    <?php 
      if(session()->has('success')){
        $param = '1';
      }else if(session()->get('id_tipousuario') == 3){
        $param = '2';
      }else{
        $param = '';
      }
    ?>
    let param = "<?= $param ?>";
  </script>
  <script src="<?php echo base_url(); ?>css/bootstrap-5.3.7-dist/js/bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>css/bootstrap-5.3.7-dist/js/bootstrap.js"></script>
    <script src="<?php echo base_url(); ?>js/modal-seguridad.js"></script>
    <script src="<?php echo base_url(); ?>js/searchfunc.js"></script>
    <script src="<?php echo base_url(); ?>js/globalfunc.js"></script>
    <script src="<?php echo base_url(); ?>js/constantes-historial.js"></script>
    <script src="<?php echo base_url(); ?>js/filtro-greportes.js"></script>


<?php echo $this->endSection(); ?>


