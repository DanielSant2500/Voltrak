<?php include("db1.php"); 

?>

<?php require_once "vistas/parte_superior.php" ?>

<!---Inicio del contenido principal--->
<div class="container p-3 mb-2 bg-white text-dark">
<h1>Compras</h1>



<?php
$query = "SELECT id_proveedor, Nombre FROM proveedores ORDER BY Nombre ASC";
$resultado=$mysqli->query($query);

?>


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
 <form name="cbx_producto" action="compras-save.php" method="POST">
 
 
 </br> </br> 
 <fieldset>
 

<select id="cbx_producto" name="cbx_producto" class="form-control">
<option value="0">Seleccionar proveedor</option>
<?php WHILE($row = $resultado->fetch_assoc()) { ?>
<option value="<?php echo $row['id_proveedor']; ?>"><?php echo $row['Nombre']; ?></option>

<?php } ?>
</select>
</br>

           <textarea name="descripcion_compra" rows="2" class="form-control" placeholder="Descripcion de compra"></textarea>
</br>
 <input type="text" name="unidades" class="form-control" placeholder="Unidades" autofocus>
 </br>
 

<input type="submit" class="btn btn-success btn-block" value="Guardar" />


  </fieldset>
 </form>
  
   </br> </br> </br> </br>
<div class="d-flex justify-content-start">
    <button type="button" onclick="location.href='Orden-Compra.php'" class="btn btn-primary btn-lg">Ordenes de compra</button>	     
</div>
</body>

</html>





 </div>
   </div>


</main>	
	
</div>
<!---Fin del contenido principal---->  
 
 <?php require_once "vistas/parte_inferior.php" ?>