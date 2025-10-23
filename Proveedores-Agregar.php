<?php include("db.php"); 

?>

<?php require_once "vistas/parte_superior.php" ?>

<!---Inicio del contenido principal--->
<div class="container p-3 mb-2 bg-white text-dark">
<h1>Agregar Proveedor</h1>
</br></br>

<main class="container">
  <div class="row">
    <div class="col-md-4">

     <!-- Alerta -->
		 
	 <?php if (isset($_SESSION['message'])) { ?>
      <div class="alert alert-<?= $_SESSION['message_type']?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['message']?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <?php session_unset(); } ?>


<html>
	<head> 
		<meta charset="utf-8">
		<link rel="stylesheet" type="text/css" href="CSS/crud-div-1.css">	
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>	

		
	</head>
	<body>
	
	<!-- Formulario -->

	<div id="formulario">
	<div class="card card-body">
        <form action="prov-save.php" method="POST">
          <div class="form-group">
            <input type="text" name="Nombre" class="form-control" placeholder="Nombre del proveedor" autofocus>
          </div>
          <div class="form-group">
            <textarea name="Direccion" rows="2" class="form-control" placeholder="Dirección"></textarea>
          </div>
		  <div class="form-group">
            <input type="text" name="Pais" class="form-control" placeholder="País" autofocus>
          </div>
		  <div class="form-group">
            <input type="text" name="Telefono" class="form-control" placeholder="Telefono" autofocus>
          </div>
		  <div class="form-group">
		    <input type="text" name="correo" class="form-control" placeholder="Correo" autofocus>
          </div>
	   <div class="form-group">
      <input name="password" type="password" class="form-control"  placeholder="Ingrese su contraseña">
	   </div>
	    <div class="form-group">
		    <input type="text" name="RFC" class="form-control" placeholder="RFC" autofocus>
          </div>
	   

          <input type="submit" name="save_proveedor" class="btn btn-success btn-block" value="Guardar">
		  
        </form>
    </div>
	</br></br></br>
	 </div>


        
</body>
</html>





 </div>
   </div>


</main>	
	
</div>
<!---Fin del contenido principal---->  
 
 <?php require_once "vistas/parte_inferior.php" ?>