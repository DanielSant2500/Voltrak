<?php

include("db.php");

if(isset($_GET['id_reporte'])) {
  $id_reporte = $_GET['id_reporte'];
  $query = "DELETE FROM reporte_factura WHERE id_reporte = $id_reporte";
  $result = mysqli_query($conn, $query);
  if(!$result) {
    die("Consulta Fallida.");
  }

  $_SESSION['message'] = 'Datos eliminados.';
  $_SESSION['message_type'] = 'danger';
  header('Location: Facturas-Observar.php');
}

?>