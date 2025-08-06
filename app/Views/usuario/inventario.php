
<?php echo $this->extend('Templates/base_page'); ?>

<?php echo $this->section('contenido'); ?>
<!-- body -->
<?php echo view('usuario/navBar'); ?>

<?php $session = session(); 
$dia; $mes; $año; $hr;  
$estadoColr = 1; $fechaColr = 1;
?>

<div class="container min-hv-100">

  <div class="row flex-lg-nowrap mt-2">
    <div class="col-lg-2 mb-3">
      <div class="card p-3">
        <button id="btninventario" class="btn btn-close-white text-start mb-2">Recursos</button>
        <button id="btnreportes" class="btn btn-close-white text-start mb-2">Reportes</button>
        <button id="btnobservaciones" class="btn btn-close-white text-start mb-2">Observaciones</button>
        <button id="btnfechas" class="btn btn-close-white text-start mb-2">Estadisticas</button>
        <hr class="py-0 my-2">
        <button id="btncrear" class="btn btn-close-white text-start mb-2">Crear Reporte</button>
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
            <div id="wcrear" class="card-body p-4 px-5 d-none">
              <div id="seleccion-reporte" class="row justify-content-center mb-3">
                <div class="col-12 text-center "><h2 class="p-0 my-3 mb-5">Selecciona el Tipo de Reporte</h2></div>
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
                    <input type="text" class="form-control" id="input_numinventario" name="input_numinventario" placeholder="Añade algo..." maxlength="8" required>
                  </div>  
                  <div class="col-6 col-md-12">
                    <!-- añadir funcion asignacion js -->
                    <label for="input_ubicacion" class="form-label">Ubicacion</label>
                    <select id="input_ubicacion" class="form-select" name="input_ubicacion" required>
                      <option selected value="1">Laboratorio de Soporte</option>
                      <option value="2">Laboratorio de Desarrollo</option>
                      <option value="3">Oficina / Bodega 1. Laboratorio Soporte</option>
                      <option value="4">Bodega 2. Laboratorio Soporte</option>
                      <option value="5">Laboratorio de IOT</option>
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
                      <option selected value="1">Laboratorio de Soporte</option>
                      <option value="2">Laboratorio de Desarrollo</option>
                      <option value="3">Oficina / Bodega 1. Laboratorio Soporte</option>
                      <option value="4">Bodega 2. Laboratorio Soporte</option>
                      <option value="5">Laboratorio de IOT</option>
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
            <div id="winventario" class="card-body p-4 px-5 d-none">

                <h2 class="mt-3 mb-2">Recursos de Tecnologias de la Informacion</h2>

                <!--barra de busqueda-->
                <div class="input-group rounded mb-3">
                  <input id="search-inv" type="search" class="form-control rounded" placeholder="Search" aria-label="Search" aria-describedby="search-addon" />
                  <span class="input-group-text border-0" id="">
                    <i class="bi bi-search"></i>
                  </span>
                </div>

                <?php if(isset($productos)): ?>
                <?php if(!empty($productos) ): ?>
                <table class="table table-hover table-bordered tabla-inv">
                  <thead class="table-success">
                    <tr>
                      <?php foreach(array_keys($productos[0]) as $colNom): ?>
                        <th scope="col" class=""><?= ucfirst(str_replace('nombre_', '', $colNom)) ?></th>
                      <?php endforeach ?>
                      <th scope="col" class="col-2">Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($productos as $producto): ?>
                      <tr>
                        <?php foreach($producto as $dato): ?>
                          <td><?= $dato ?></td>
                        <?php endforeach ?>
                          <td>
                              <a href="#" class="col-lg-8 btn btn-primary btn-sm me-2">Solicitar</a>

                              <button type="button" class="col-lg-8 btn btn-warning btn-sm" 
                              >Cancelar</button>
                          </td>
                      </tr>
                    <?php endforeach; ?>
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
                <?php endif; ?>

            </div>

            <!--reportes del usuario-->
            <div id="wreportes" class="card-body p-4 px-5 d-none">
                <!--titulo de la ventana reportes-->
                <h2 class="mt-3 mb-2">Mis Reportes</h2>

                <!--barra de busqueda-->
                <div class="input-group rounded mb-3">
                  <input id="search-input" type="search" class="form-control rounded" placeholder="Search" aria-label="Search" aria-describedby="search-addon" />
                  <span class="input-group-text border-0" id="search-addon">
                    <i class="bi bi-search"></i>
                  </span>
                </div>

                <div class="row rounded fs-6 mb-3">
                  <div class="radio-group-1 col-6"> 
                    <input type="radio" name="radios-ur" id="urb-todas" class="col-3" checked="true" value="todos"/>
                    <label for="urb-todas">Todos</label>

                    <input type="radio" name="radios-ur" id="urb-pendientes" class="col-3" value="pendiente"/>
                    <label for="urb-pendientes">Pendientes</label>

                    <input type="radio" name="radios-ur" id="urb-resueltas" class="col-3" value="resuelto"/>
                    <label for="urb-resueltas">Resueltos</label>
                  </div>

                  <select id="ureportes-dropdown" class="col-2 form-select" name="input_ubicacion" required>
                    <option selected>Hasta ahora</option>
                    <option>Este Mes</option>
                    <option>Mes Anterior</option>
                    <option>Hace 2 meses</option>
                    <option>Mas de 2 meses</option>
                  </select>

                </div>

                <!--ventana reportes-->
                <div class="justify-content-center">
                  <?php if(isset($reportes) ): ?>
                    <?php if(!empty($reportes)): ?>
                    <table id="tabla-reports" class="table table-hover table-bordered tabla-reportes">
                      <thead class="table-success">
                        <tr>
                          <th scope="col" class="col-6">Detalles</th>
                          <th scope="col" class="col-1">Comentarios</th>
                          <th scope="col" class="col-1">Estado</th>
                          <th scope="col" class="col-2">Creacion</th>
                          <th scope="col" class="col-1">Acciones</th>  
                        </tr>
                      </thead>
                      <tbody>
                        <?php foreach($reportes as $reporte): ?>
                          <tr>
                            <?php  
                              $dia = substr($reporte['creacion'], 8, 2 );
                              $mes = substr($reporte['creacion'], 5, 2 );
                              $año = substr($reporte['creacion'], 0, 4 );?>
                            <td><?= $reporte['detalles'] . ', ' ?></td>
                            <td><?= ucfirst($reporte['r_observacion']);?></td>
                            <td><?php echo ucfirst($reporte['estadoReporte']); $estadoColr=2; ?></td>
                            <td><?php echo $dia.'-'.$mes.'-'.$año; $fechaColr=3;?> </td>
                            <td>
                                <a href="#" class="col-lg-12 btn btn-warning btn-sm me-2">Editar</a>

                                <button type="button" class="col-lg-12 btn btn-danger btn-sm" 
                                >Eliminar</button>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                        <tr class='noSearch d-none'>
                          <td colspan="5"></td>
                        </tr>
                      </tbody>
                    </table>
                    
                    <?php else: ?>        
                      <?php echo view('templates/nodata') ?>
                    <?php endif; ?>
                  <?php else: ?>        
                    <?php echo view('templates/nodata') ?>
                  <?php endif; ?>

                </div>
            </div>

            <!-- todas las observaciones de los reportes que tengan observaciones hechas por el docente -->
            <div id="wobservaciones" class="card-body p-4 px-5 d-none">

            </div>
            <div id="wfechas" class="card-body p-4 px-5 d-none">
              
            </div>
            <!-- fechas de los reportes -->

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
      }else{
        $param = '';
      }
    ?>
    const param = "<?= $param ?>";
    const estadoColr = <?= $estadoColr ?>;
    const fechaColr = <?= $fechaColr ?>;
  </script>
	<script src="<?php echo base_url(); ?>css/bootstrap-5.3.7-dist/js/bootstrap.js"></script>
	<script src="<?php echo base_url(); ?>js/modal-seguridad.js"></script>
	<script src="<?php echo base_url(); ?>js/searchfunc.js"></script>
	<script src="<?php echo base_url(); ?>js/globalfunc.js"></script>
	<script src="<?php echo base_url(); ?>js/constantes-reportes.js"></script>


<?php echo $this->endSection(); ?>


