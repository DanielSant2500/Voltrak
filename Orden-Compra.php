<?php include("db.php"); 

?>

<?php require_once "vistas/parte_superior.php" ?>

<!---Inicio del contenido principal--->
<div class="container p-3 mb-2 bg-white text-dark">
<h1>Orden de compra</h1>
</br></br></br></br>
<?php include('reg/partials/header2.php'); ?>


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
			<link rel="stylesheet" type="text/css" href="CSS/inv.css">
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>	

		
	</head>
	<body>
		<div id="general">	
	

	

<!-- Mostrar Tabla -->
	<div id="registros">
	 <div class="col-md-8">
	  <table class="table table-bordered">
        <thead class="thead-dark">
          <tr>
            <th>orden_compra</th>
            <th>Proveedor</th>
            <th>descripcion_compra</th>
            <th>Unidades compradas</th>
			<th>Fecha de orden</th>
          </tr>
        </thead>
        <tbody>
		</div> 
	 </div>
		
	 </div>
	
</html>
	
<?php
          $query = "SELECT `compras`.`orden_compra`, `proveedores`.`Nombre`, `compras`.`descripcion_compra`,`compras`.`unidades`, `compras`.`fecha_compra`
          FROM `compras` 
	      LEFT JOIN `proveedores` ON `compras`.`orden_compra_proveedor` = `proveedores`.`id_proveedor`";
          
          $result_query = mysqli_query($conn, $query);    

          while($row = mysqli_fetch_assoc($result_query)) { ?>
		 <tr>
            <td><?php echo $row['orden_compra']; ?></td>
            <td><?php echo $row['Nombre']; ?></td>
            <td><?php echo $row['descripcion_compra']; ?></td>
			<td><?php echo $row['unidades']; ?></td>
			<td><?php echo $row['fecha_compra']; ?></td>      
          </tr>
          <?php } ?>
		   </tbody>
      </table>


        
</body>
 </div>
</html>





 </div>
   </div>


</main>	
	

<!---Fin del contenido principal---->  
 
 <?php require_once "vistas/parte_inferior.php" ?>