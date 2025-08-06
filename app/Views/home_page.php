
<?php echo $this->extend('Templates/base_page'); ?>

<?php echo $this->section('contenido'); ?>
<!-- body -->

<?php if(0 + 1 == 0): ?>
    <div class= "d-flex justify-content-center align-items-center align-content-center w-100"><div class="w-50 my-2">
        <?php
            $session = session();
            $data = $session->get(); // devuelve un array asociativo con todos los datos de sesión
            $cont = 0;
            foreach ($data as $key => $val) {
                if($cont > 1) {echo $key . ' => ' . $val . ', ';}
                $cont++;
            }    
        ?>
    </div></div>
<?php endif; ?>


<div class="d-flex flex-column">
    <?php echo view('usuario/navBar'); ?>
    
    <!-- Contenedor principal con flexbox -->
    <div class="container-fluid  d-flex flex-grow-1 body ">

        <!-- Menú lateral fijo a la izquierda -->
        <?php echo view('Templates/menu');?>

        <!-- Contenido principal -->
        <?php echo view('Principal/content');?>
        

    </div>
   
    <!-- Latest compiled JavaScript -->

</div>

<!-- body end -->
<?php echo $this->endSection(); ?>
