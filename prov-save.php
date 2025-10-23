  
<?php

include('db.php');

if (isset($_POST['save_proveedor'])) {
  $Nombre = $_POST['Nombre'];
  $Direccion = $_POST['Direccion'];
  $Pais = $_POST['Pais'];
  $Telefono = $_POST['Telefono'];
  $correo = $_POST['correo'];
  $password = password_hash($_POST['password'],PASSWORD_BCRYPT);
  $RFC = $_POST['RFC'];
  $query = "INSERT INTO proveedores(Nombre, Direccion, Pais, Telefono, correo, password, RFC) VALUES ('$Nombre', '$Direccion', '$Pais', '$Telefono', '$correo', '$password', '$RFC')";
  $result = mysqli_query($conn, $query);
  if(!$result) {
    die("Consulta fallida.");
  }

  $_SESSION['message'] = 'Proveedor guardado correctamente.';
  $_SESSION['message_type'] = 'success';

  header('Location: Proveedores-Agregar.php');

}

?>