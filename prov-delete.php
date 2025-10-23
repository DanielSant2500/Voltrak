<?php

include("db.php");

if(isset($_GET['id_proveedor'])) {
  $id_proveedor = $_GET['id_proveedor'];
  $query = "DELETE FROM proveedores WHERE id_proveedor = $id_proveedor";
  $result = mysqli_query($conn, $query);
  if(!$result) {
    die("Consulta Fallida.");
  }

  $_SESSION['message'] = 'Proveedor eliminado.';
  $_SESSION['message_type'] = 'danger';
  header('Location: Proveedores-Disponibles.php');
}

?>