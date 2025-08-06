

<?php echo $this->extend('Templates/empty_page'); ?>


<?php echo $this->section('contenido'); ?>
<!-- body -->

<?php if (isset($texto1)): ?>
	<script>
		alert(' <?php echo $texto1; ?> ');
	</script>
<?php endif; ?>



<style>
	.w-80{
		margin-top: 10%;
		margin-left:20%;
	    width: 60%;
	    padding: 10px;
	    height: 40%;
	}

	.bg-lightgreen{
		background-color: #D8EEE0;
	}

</style>

<div class="container d-flex">
	<section class="d-flex flex-column bg-lightgreen w-80 rounded shadow h-auto pb-5">
		<div>
			<h3 class="text-center">Bienvenido! <hr></h3>
		</div>

		<div class="d-flex justify-content-center text-center">
			<div class ="col-10 col-lg-5">
				<form action= "<?php echo base_url('loginFunc') ?>" method="POST" class="form-control">
				  <div class="mb-3 mt-3">
				    <label for="correo" class="form-label">Usuario:</label>

				    <input type="text" class="form-control" id="correo" placeholder="Usuario" name="correo" 
					value="<?php echo isset($correo1) ? $correo1 : '' ; ?>" required>
				  </div>
				  <div class="mb-3">
				    <label for="contrasena" class="form-label">Contraseña:</label>
				    <input type="password" class="form-control" id="contrasena" placeholder="Contraseña" name="contrasena" required>
				  </div>
				  
				  <button type="submit" class="btn btn-success">Entrar</button>
				</form>
			</div>
		</div>
		<p> <?php echo isset($usuarios[0]) ? $usuarios[0] : '' ; ?></p>
	</section>
    <!-- Latest compiled JavaScript -->

</div>



<!-- body end -->
<?php echo $this->endSection(); ?>
