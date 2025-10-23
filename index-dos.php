
<?php

$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "voltrak";

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
if (!$conn) 
{
	die("No hay conexión: ".mysqli_connect_error());
}


?>


<?php require_once "vistas/parte_superior2.php" ?>

<!---Inicio del contenido principal--->
<div class="container p-3 mb-2 bg-white text-dark">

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
	<h1>
<?php
$nombre = $_POST["correo"];
$pass = $_POST["password"];

$query = mysqli_query($conn,"SELECT * FROM proveedores WHERE correo = '".$nombre."' and password = '".$pass."'");
$nr = mysqli_num_rows($query);

if($nr == 1)
{
	//header("Location: pagina.html")
	echo "Bienvenido: " .$nombre;
}
else if ($nr == 0) 
{
	//header("Location: login.php");
	//echo "No ingreso"; 
	echo "<script> alert('Error');window.location= 'login.php' </script>";
}
?>	

 </h1>  


</br></br></br></br></br></br></br></br></br>
</br></br></br></br></br></br></br></br></br>
 
</body>
</html>





 </div>
   </div>


</main>	
	
</div>
<!---Fin del contenido principal---->  
 
 <?php require_once "vistas/parte_inferior2.php" ?>