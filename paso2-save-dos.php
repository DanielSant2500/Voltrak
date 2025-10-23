<?php include("db.php"); 

?>

<?php require_once "vistas/parte_superior2.php" ?>

<!---Inicio del contenido principal--->

<div class="container p-3 mb-2 bg-white text-dark">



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


<?php 

$nombrepdf=$_FILES['archivo']['name'];
$guardado=$_FILES['archivo']['tmp_name'];

if(!file_exists('archivos')){
	mkdir('archivos',0777,true);
	if(file_exists('archivos')){
		if(move_uploaded_file($guardado, 'archivos/'.$nombrepdf)){
			echo "PDF guardado con exito.";
		}else{
			echo "PDF no se pudo guardar.";
		}
	}
}else{
	if(move_uploaded_file($guardado, 'archivos/'.$nombrepdf)){
		echo "PDF guardado con exito.";
	}else{
		echo "PDF no se pudo guardar.";
	}
}
?>

<br><br>
<?php 
$nombrexml=$_FILES['archivo2']['name'];
$guardado1=$_FILES['archivo2']['tmp_name'];

if(!file_exists('archivos')){
	mkdir('archivos',0777,true);
	if(file_exists('archivos')){
		if(move_uploaded_file($guardado1, 'archivos/'.$nombrexml)){
			echo "XML guardado con exito.";
		}else{
			echo "XML no se pudo guardar.";
		}
	}
}else{
	if(move_uploaded_file($guardado1, 'archivos/'.$nombrexml)){
		echo "XML guardado con exito.";
	}else{
		echo "XML no se pudo guardar.";
	}
}

?>

</body>
</html>

 </div>
   </div>


</main>	
	
</div>
<!---Fin del contenido principal---->  
 
 <?php require_once "vistas/parte_inferior2.php" ?>