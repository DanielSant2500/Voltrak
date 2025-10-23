<?php include("db.php"); 

?>


<?php require_once "vistas/parte_superior2.php" ?>

<!---Inicio del contenido principal--->
<div class="container p-3 mb-2 bg-white text-dark">
<h1>Paso 2: Subir archivos de facturas</h1>
</br></br>

<main class="container">
  <div class="row">
    <div class="col-md-4">




<html>
<head>
		<meta charset="utf-8">
		<link rel="stylesheet" type="text/css" href="CSS/crud-div-1.css">	
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>	
		
			
</head>
<body>

		
	<form class="form-inline" name="xmlForm" id="xmlForm" action="paso2-save-dos.php" method="POST" enctype="multipart/form-data">
	  <div class="col-xs-6 col-xs-offset-4">
	  <div class="form-group">
	  <h3>Archivo PDF :</h3>
	  <input type="file" class="form-control" id="archivo" name="archivo" required>
</div>
<br><br><br>
<div class="form-group">
        <h3>Archivo XML:</h3>
		<input type="file" class="form-control" id="archivo2" name="archivo2" required>
</div>
		<br><br><br><br>
		<input type="submit" onclick="location.href='paso2-save-dos.php'" class="btn btn-primary" value="Subir Archivos">
		
		</div>
	  </div>
	</form>
</body>
</html>

  </div>
   </div>

   

</main>	
	
</div>
<!---Fin del contenido principal---->  
 
 <?php require_once "vistas/parte_inferior2.php" ?>
