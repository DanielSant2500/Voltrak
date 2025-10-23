<?php include("db.php"); 

?>

<?php require_once "vistas/parte_superior.php" ?>

<!---Inicio del contenido principal--->
<div class="container p-3 mb-2 bg-white text-dark">
<h1>Proveedores Disponibles</h1>
</br></br>
<?php include('reg/partials/header2.php'); ?>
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
	<!-- Mostrar Tabla -->

	 <div class="col-md-8">
	  <table class="table table-bordered">
        <thead class="thead-dark">
          <tr>
            <th>Nombre Proveedor</th>
            <th>Dirreción</th>
            <th>País</th>
            <th>Telefono</th>
			<th>RFC</th>
			<th>Correo</th>
			<th>Contraseña</th>
          </tr>
        </thead>
        <tbody>
	 </div>
	
	
</html>
	
<?php
          $query = "SELECT * FROM proveedores";
          $result_proveedor = mysqli_query($conn, $query);    

          while($row = mysqli_fetch_assoc($result_proveedor)) { ?>
		 <tr>
            <td><?php echo $row['Nombre']; ?></td>
            <td><?php echo $row['Direccion']; ?></td>
            <td><?php echo $row['Pais']; ?></td>
			<td><?php echo $row['Telefono']; ?></td>
			<td><?php echo $row['RFC']; ?></td>
			<td><?php echo $row['correo']; ?></td>
			<td><?php echo $row['password']; ?></td>
            <td>
            
<!-- Boton Edit -->
			<a href="prov-edit.php?id_proveedor=<?php echo $row['id_proveedor']?>" class="btn btn-secondary">
                <i class="fas fa-marker"></i>
              </a>
<!-- Boton Delete -->
              <a href="prov-delete.php?id_proveedor=<?php echo $row['id_proveedor']?>" class="btn btn-danger">
                <i class="far fa-trash-alt"></i>
              </a>
            </td>
          </tr>
          <?php } ?>
		   </tbody>
      </table>


        
</body>
</html>





 </div>
   </div>


</main>	
	
</div>
<!---Fin del contenido principal---->  
 
 <?php require_once "vistas/parte_inferior.php" ?>