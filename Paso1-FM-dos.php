<?php include("db.php"); 

?>

<?php require_once "vistas/parte_superior2.php" ?>

<!---Inicio del contenido principal--->
<div class="container p-3 mb-2 bg-white text-dark">
<h1>Paso 1: Cargar datos de Factura XML</h1>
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
		<header>

		</header>

<!-- Formulario -->
	<div id="general">
	<div id="formulario">
	<div class="card card-body">
        <form action="paso1-save-dos.php" method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <input type="text" name="fecha" class="form-control" placeholder="Fecha de la facturación" autofocus>
          </div>
		  <div class="form-group">
            <input type="text" name="formaDePago" class="form-control" placeholder="Forma de Pago" autofocus>
          </div>
		  <div class="form-group">
            <input type="text" name="subtotal" class="form-control" placeholder="Sub TOTAL" autofocus>
          </div>
		   <div class="form-group">
		    <input type="text" name="total" class="form-control" placeholder="TOTAL" autofocus>
          </div>
		  <div class="form-group">
		    <input type="text" name="metodoDePago" class="form-control" placeholder="Metodo de Pago" autofocus>
          </div>
		   <div class="form-group">
		    <input type="text" name="rfc_emisor" class="form-control" placeholder="RFC del emisor" autofocus>
          </div>
		   <div class="form-group">
		    <input type="text" name="rfc_receptor" class="form-control" placeholder="RFC del receptor" autofocus>
          </div>
		  <div class="form-group">
		    <input type="text" name="uuid" class="form-control" placeholder="UUID" autofocus>
          </div>
		    <div class="form-group">
          <input type="submit"  name="save_factura" class="btn btn-success btn-block" value="Guardar">
		   </div>
        </form>
    </div>
	 </div>	
	 

 <div class="form-group"> 
 <button type="button" onclick="location.href='Paso2-dos.php'"  class="btn btn-warning btn-lg">Paso 2</button>		
   </div> 
   
   </div>

<br><br><br><br><br><br><br><br>


<div class="container">
    <pre class="col-xs-12 hidden" id="xml_data"></pre>    
</div>

        
</body>
</html>



 </div>
   </div>

   

</main>	
	
</div>
<!---Fin del contenido principal---->  
 
 <?php require_once "vistas/parte_inferior2.php" ?>