 
<?php

include('db.php');

if (isset($_POST['save_factura'])) {
  $fecha = $_POST['fecha'];
  $formaDePago = $_POST['formaDePago'];
  $subtotal = $_POST['subtotal'];
  $total = $_POST['total'];
  $metodoDePago = $_POST['metodoDePago'];
  $rfc_emisor = $_POST['rfc_emisor'];
  $rfc_receptor = $_POST['rfc_receptor'];
  $uuid = $_POST['uuid'];
	
  $RFC = $_POST['RFC'];
  $query = "INSERT INTO reporte_factura(fecha, formaDePago, subtotal, total, metodoDePago, rfc_emisor, rfc_receptor, uuid) VALUES ('$fecha', '$formaDePago', '$subtotal', '$total', '$metodoDePago', '$rfc_emisor', '$rfc_receptor', '$uuid')";
  $result = mysqli_query($conn, $query);
  if(!$result) {
    die("Consulta fallida.");
  }

  $_SESSION['message'] = 'Datos de Factura guardados';
  $_SESSION['message_type'] = 'success';

  header('Location: Paso1-FM-dos.php');

}

?>