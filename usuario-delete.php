<?php

include("db.php");

if(isset($_GET['id_gerente'])) {
  $id_gerente = $_GET['id_gerente'];
  $query = "DELETE FROM gerente WHERE id_gerente = $id_gerente";
  $result = mysqli_query($conn, $query);
  if(!$result) {
    die("Consulta Fallida.");
  }

  $_SESSION['message'] = 'Usuario eliminado.';
  $_SESSION['message_type'] = 'danger';
  header('Location: Usuario-Agregar.php');
}

?>