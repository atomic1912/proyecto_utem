
<?php echo $this->extend('Templates/base_page'); ?>

<?php echo $this->section('contenido'); ?>
<!-- body -->
<?php echo view('usuario/navBar'); ?>

<?php $session = session(); ?>

<div class="container min-hv-100">

  <div class="row flex-lg-nowrap mt-4">
    <div class="col-lg-2 mb-3">
      <div class="card p-3">
        <?php if ($session->n_user == 3):?>
          <button id="btnglobal" class="btn btn-close-white text-start mb-2">Global</button>
        <?php endif;?>   
        <button id="btnreportes" class="btn btn-close-white text-start mb-2">Reportes</button>
        <button id="btnhistorial" class="btn btn-close-white text-start mb-2">Historial</button>
        <button id="btnobservaciones" class="btn btn-close-white text-start mb-2">Observaciones</button>
        <button id="btnfechas" class="btn btn-close-white text-start mb-2">Fechas</button>
        <hr class="py-0 my-2">
        <button id="btncrear" class="btn btn-close-white text-start mb-2">Crear Reporte</button>
      </div>
    </div>

    <div class="col-lg-10">
      <div class="row">
        <div class="col mb-3">
          <div class="card">
            <!-- interfaz de creacion de reportes -->
            <?php if (session()->has('error')): ?>
               <div id="errorDiv" class="col-12 alert alert-danger"> <?= session('error') ?> </div>
            <?php endif; ?>
            <div id="wcrear" class="card-body p-4 px-5 d-none">
              <div id="seleccion-reporte" class="row justify-content-center mb-3">
                <div class="col-12 text-center "><h2 class="p-0 my-3">Selecciona el Tipo de Reporte</h2></div>
                <button id="btn1di" class="btn btn-v1 col-5 p-4 me-lg-1">
                    <div class="pCentre my-2">
                      <div class="addedImgCont largeType">
                        <img class="w-50" src="<?= base_url() ?>images/cpu1.png" >
                      </div>
                      Reporte de Dispositivo
                    </div>
                </button>
                <button id="btn2da" class="btn btn-v1 col-5 p-4 py-5 ms-lg-1">
                    <div class="pCentre my-2">
                      <div class="addedImgCont largeType">
                        <img class="w-50" src="<?= base_url() ?>images/daños1.png" >
                      </div>
                      Reporte General de Daños
                    </div>
                </button>
              </div>

              <div id="rDispositivos" class="justify-content-center p4 d-none">
                <div class="row co mb-3 d-flex flex-wrap align-items-center justify-content-center justify-content-md-between border-bottom">
                  <div class="col-3"><button id="btn1regresar" class="btn py-0"><i class="bi bi-arrow-left fs-2"></i></button></div>
                  <div class="col-6 text-center"><h2 class="p-0 my-3">Reporte de Dispositivo</h2></div>
                  <div class="col-3"></div>
                </div>
                <form class="row g-3" id="formDisp" name="formDisp" action="<?php echo base_url('enviarReporte'); ?>" method="POST">
                  <div class="col-md-6">
                    <label for="input_numserie" class="form-label">Numero de Serie</label>
                    <input type="text" class="form-control" id="input_numserie" name="input_numserie" placeholder="Añade algo..." required>
                  </div>
                  <div class="col-6 col-md-6">
                    <label for="input_numinventario" class="form-label ">Numero de Inventario</label>
                    <input type="text" class="form-control" id="input_numinventario" name="input_numinventario" placeholder="Añade algo..." required>
                  </div>  
                  <div class="col-6 col-md-12">
                    <!-- añadir funcion asignacion js -->
                    <label for="input_ubicacion" class="form-label">Ubicacion</label>
                    <select id="input_ubicacion" class="form-select" name="input_ubicacion" required>
                      <option selected>Laboratorio de Soporte</option>
                      <option>Laboratorio de Desarrollo</option>
                      <option>Laboratorio de IOT</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                      <label for="input_nummesa" class="form-label">Numero de Mesa</label>
                      <input type="text" class="form-control" id="input_nummesa" name="input_nummesa" placeholder="Añade algo..." required>
                  </div>
                  <div class="col-md-6">
                    <label for="input_mesa" class="form-label">Sección de mesa</label>
                      <select id="input_mesa" class="form-select" name="input_mesa" required>
                        <option selected>Izquierda</option>
                        <option>En medio</option>
                        <option>Derecha</option>
                      </select>
                  </div>
                  <div class="col-6 col-md-12">
                    <label for="input_desc" class="form-label ">Razón del Reporte</label>
                    <textarea class="form-control" id="input_desc" name="input_desc" rows="3" cols="40" 
                      placeholder="Descripción" required></textarea>
                  </div>
                

                  <!--boton escondido y mensajes -->

                  <div class="d-none">
                    <button id="btnsubmit1"> Registrar</button>
                  </div>
                  <?php if (session()->has('error')): ?>
                    <div class="col-12 alert alert-danger"> <?= session('error') ?> </div>
                  <?php endif; ?>

                  <input type="hidden" name="formNum" value="1">
                </form>
                
                <div class="col-12 text-center mt-4">
                  <button data-bs-toggle="modal" data-bs-target="#modalseguridad" id="btn1vw" class="btn btn-primary px-4 py-2">Enviar</button>
                </div>
              </div>

              <div id="rDanos" class="justify-content-center p4 d-none">
                <div class="row co mb-3 d-flex flex-wrap align-items-center justify-content-center justify-content-md-between border-bottom">
                  <div class="col-3"><button id="btn2regresar" class="btn py-0"><i class="bi bi-arrow-left fs-2"></i></button></div>
                  <div class="col-6 text-center"><h2 class="p-0 my-3">Reporte de Daños</h2></div>
                  <div class="col-3"></div>
                </div>

                <form class="row g-3" id="formularioUs" action="<?php echo base_url('enviarReporte'); ?>" method="POST">
                  <div class="col-md-12">
                    <label for="input_tipo" class="form-label">Tipo</label>
                    <input type="text" class="form-control" id="input_tipo" name="input_tipo" placeholder="Objeto Dañado" required>
                  </div>
                  <div class="col-6 col-md-12">
                    <!-- añadir funcion asignacion js -->
                    <label for="input_ubicacion" class="form-label">Ubicacion</label>
                    <select id="input_ubicacion" class="form-select" name="input_ubicacion" required>
                      <option selected>Laboratorio de Soporte</option>
                      <option>Laboratorio de Desarrollo</option>
                      <option>Laboratorio de IOT</option>
                    </select>
                  </div>
                  <div class="col-md-12">
                      <label for="input_ubicacionex" class="form-label">Especificacion de ubicacion</label>
                      <input type="text" class="form-control" id="input_ubicacionex" name="input_ubicacionex" placeholder="Añade la ubicacion exacta" required>
                  </div>
                  <div class="col-6 col-md-12">
                    <label for="input_desc" class="form-label ">Descripcion del Reporte</label>
                    <input type="text" class="form-control" id="input_desc" name="input_desc" placeholder="Razon del Reporte" required>
                  </div>
                  

                  <!--boton escondido y mensajes -->
                  <div class="d-none">
                    <button id="btnsubmit2"> Registrar</button>
                  </div>
                  <?php if (session()->has('error')): ?>
                    <div class="col-12 alert alert-danger"> <?= session('error') ?> </div>
                  <?php endif; ?>

                  <!--valor del formulario -->
                  <input type="hidden" name="formNum" value="2">
                </form>
                
                <div class="col-12 text-center mt-4">
                  <button data-bs-toggle="modal" data-bs-target="#modalseguridad" id="btn2vw" class="btn btn-primary px-4 py-2">Enviar</button>
                </div>
              </div>


            </div>
            <!-- todos los reportes del usuario -->
            <div id="whistorial" class="card-body p-4 px-5 d-none">

            </div>

            <!--reportes del usuario-->
            <div id="wreportes" class="card-body p-4 px-5 d-none">
                <!--titulo de la ventana reportes-->
                <h2 class="mt-3 mb-2">Reportes Generados</h2>

                <!--barra de busqueda-->
                <div class="input-group rounded mb-3">
                  <input id="search-input" type="search" class="form-control rounded" placeholder="Search" aria-label="Search" aria-describedby="search-addon" />
                  <span class="input-group-text border-0" id="search-addon">
                    <i class="bi bi-search"></i>
                  </span>
                </div>
                
                <!--ventana reportes-->
                <div class="justify-content-center">
                  <table class="table table-hover table-bordered">
                    <thead class="table-success">
                      <tr>
                        <th scope="col">Detalles</th>
                        <th scope="col">Creacion</th>
                        <th scope="col">Comentarios</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                      </tr>
                      <tbody>
                        <?php foreach($reportes as $reporte): ?>
                          <tr>
                            <td><?= $reporte['detalles'] . ', ' . $reporte['ubicacion'];?></td>
                            <td><?= $reporte['creacion'];?></td>
                            <td><?= ucfirst($reporte['observaciones']);?></td>
                            <td><?= ucfirst($reporte['estado']);?></td>
                            <td>
                                <a href="#" class="btn btn-warning btn-sm me-2">Editar</a>

                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#" data-bs-id="1">Eliminar</button>
                            </td>
                          </tr>
                        <?php endforeach ;?>
                      </tbody>
                    </thead>
                  </table>
                </div>
            </div>

            <!-- todas las observaciones de los reportes que tengan observaciones hechas por el docente -->
            <div id="wobservaciones" class="card-body p-4 px-5 d-none">

            </div>
            <div id="wfechas" class="card-body p-4 px-5 d-none">
              
            </div>
            <!-- fechas de los reportes -->
            <?php if ($session->n_user == 3):?>
              <div id="wglobal" class="card-body p-4 px-5 d-none">
                <h2 class="mt-3 mb-2">Todos los Reportes</h2>
                <div class="justify-content-center">
                  <table class="table table-hover table-bordered">
                    <thead class="table-success">
                      <tr>
                        <th scope="col">Remitente</th>
                        <th scope="col">Detalles</th>
                        <th scope="col">Creacion</th>
                        <th scope="col">Comentarios</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acciones</th>
                      </tr>
                      <tbody>
                        <?php foreach($Allreportes as $reporte): ?>
                          <tr>
                            <td><?= $uinfo[ array_search($reporte['id_remitente'], array_column($uinfo, 'id_usuario')) ]['nombre']; ?></td>
                            <td><?= $reporte['detalles'];?></td>
                            <td><?= $reporte['creacion'];?></td>
                            <td><?= ucfirst($reporte['observaciones']);?></td>
                            <td><?= ucfirst($reporte['estado']);?></td>
                            <td>
                                <a href="#" class="btn btn-success btn-sm me-2">Resuelto</a>
                                <a href="#" class="btn btn-warning btn-sm me-2">Comentar</a>
                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#" data-bs-id="1">Eliminar</button>
                            </td>
                          </tr>
                        <?php endforeach ;?>
                      </tbody>
                    </thead>
                  </table>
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
      }else if(session()->get('n_user') == 3){
        $param = 2;
      }else{
        $param = '';
      }
    ?>
    let param = "<?= $param ?>";
  </script>
  <script src="<?php echo base_url(); ?>css/bootstrap-5.3.7-dist/js/bootstrap.min.js"></script>
	<script src="<?php echo base_url(); ?>css/bootstrap-5.3.7-dist/js/bootstrap.js"></script>
	<script src="<?php echo base_url(); ?>js/modal-seguridad.js"></script>
	<script src="<?php echo base_url(); ?>js/reporteform.js"></script>
	<script src="<?php echo base_url(); ?>js/search-reportes.js"></script>


<?php echo $this->endSection(); ?>