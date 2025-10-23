
<?php
include("db.php");
?>
<!---Codigo de Actualizacion--->
<?php
if  (isset($_GET['id_reporte'])) {
  $id_reporte = $_GET['id_reporte'];
  $query = "SELECT * FROM reporte_factura WHERE id_reporte = $id_reporte";
  $result = mysqli_query($conn, $query);
  if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $fecha = $row['fecha'];
	$formaDePago = $row['formaDePago'];
    $subtotal = $row['subtotal'];
	$total = $row['total'];
	$metodoDePago = $row['metodoDePago'];
	$rfc_emisor = $row['rfc_emisor'];
	$rfc_receptor = $row['rfc_receptor'];
	$uuid = $row['uuid'];
  }
}
 if (isset($_POST['update'])) {
  $id_reporte = $_GET['id_reporte'];
  $fecha= $_POST['fecha'];
  $formaDePago = $_POST['formaDePago'];
  $subtotal= $_POST['subtotal'];
  $total = $_POST['total'];
  $metodoDePago = $_POST['metodoDePago'];
  $rfc_emisor= $_POST['rfc_emisor'];
  $rfc_receptor = $_POST['rfc_receptor'];
  $uuid = $_POST['uuid'];
  
   $query = "UPDATE reporte_factura set fecha = '$fecha', formaDePago = '$formaDePago', subtotal = '$subtotal', total = '$total', metodoDePago = '$metodoDePago', rfc_emisor = '$rfc_emisor', rfc_receptor = '$rfc_receptor', uuid = '$uuid' WHERE id_reporte=$id_reporte";
  mysqli_query($conn, $query);
  $_SESSION['message'] = 'Datos actualizados';
  $_SESSION['message_type'] = 'warning';
  header('Location: Facturas-Observar.php');
 }

?>



<?php require_once "vistas/parte_superior.php" ?>

<!---Inicio del contenido principal--->
<div class="container">
<h1>Edita Reporte de Factura</h1>



<?php include('reg/partials/header2.php'); ?>
<div class="container p-4">
  <div class="row">
    <div class="col-md-4 mx-auto">
      <div class="card card-body">
      <form action="factura-edit.php?id_reporte=<?php echo $_GET['id_reporte']; ?>" method="POST">
	  <div class="form-group">
	  <input type="text" name="fecha" value="<?php echo $fecha; ?>" 
	  class="form-control" placeholder="Actualiza la fecha">
	  <textarea name="formaDePago" rows="2" class="form-control" placeholder="Actualiza forma de pago">
	  <?php echo $formaDePago; ?></textarea>
	  <input type="text" name="subtotal" value="<?php echo $subtotal; ?>" 
	  class="form-control" placeholder="Actualiza el subtotal">
	  <input type="text" name="total" value="<?php echo $total; ?>" 
	  class="form-control" placeholder="Actualiza el total">
	  <input type="text" name="metodoDePago" value="<?php echo $metodoDePago; ?>" 
	  class="form-control" placeholder="Actualiza el metodo de pago">
	  <input type="text" name="rfc_emisor" value="<?php echo $rfc_emisor; ?>" 
	  class="form-control" placeholder="Actualiza el rfc emisor">
	  <input type="text" name="rfc_receptor" value="<?php echo $rfc_receptor; ?>" 
	  class="form-control" placeholder="Actualiza el rfc receptor">
	  <input type="text" name="uuid" value="<?php echo $uuid; ?>" 
	  class="form-control" placeholder="Actualiza el uuid">

	  </div>
	  <button class="btn btn-success" name="update">
	  Actualizar
	  </form>
	  </div>
	  </div>
	  </div>
	  </div>


<!---Fin del contenido principal---->  
 </div>
 
 <?php require_once "vistas/parte_inferior.php" ?>