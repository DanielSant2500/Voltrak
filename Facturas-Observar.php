<?php include("db.php"); 

?>

<?php require_once "vistas/parte_superior.php" ?>

<!---Inicio del contenido principal--->
<div class="container p-3 mb-2 bg-white text-dark">
<h1>Reporte de Facturas</h1>
</br></br>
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
		<link rel="stylesheet" type="text/css" href="CSS/crud-div-1.css">	
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>	

		
	</head>
	<body>

	<!-- Mostrar Tabla -->

	 <div class="col-md-8">
	  <table class="table table-bordered">
        <thead class="thead-dark">
          <tr>
            <th>Fecha</th>
            <th>Forma De Pago</th>
            <th>Subtotal</th>
            <th>Total</th>
			<th>Metodo de Pago</th>
			<th>RFC Emisor</th>
			<th>RFC Receptor</th>
			<th>UUID</th>
          </tr>
        </thead>
        <tbody>
	 </div>
	
	
</html>
	
<?php
          $query = "SELECT * FROM reporte_factura";
          $result_factura = mysqli_query($conn, $query);    

          while($row = mysqli_fetch_assoc($result_factura)) { ?>
		 <tr>
            <td><?php echo $row['fecha']; ?></td>
            <td><?php echo $row['formaDePago']; ?></td>
            <td><?php echo $row['subtotal']; ?></td>
			<td><?php echo $row['total']; ?></td>
			<td><?php echo $row['metodoDePago']; ?></td>
			<td><?php echo $row['rfc_emisor']; ?></td>
			<td><?php echo $row['rfc_receptor']; ?></td>
			<td><?php echo $row['uuid']; ?></td>
            <td>
            
<!-- Boton Edit -->
			<a href="factura-edit.php?id_reporte=<?php echo $row['id_reporte']?>" class="btn btn-secondary">
                <i class="fas fa-marker"></i>
              </a>
<!-- Boton Delete -->
              <a href="factura-delete.php?id_reporte=<?php echo $row['id_reporte']?>" class="btn btn-danger">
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