  
<?php

include('db.php');

if (isset($_POST['save_usuario'])) {
  $Nombre = $_POST['Nombre'];
  $Cargo = $_POST['Cargo'];
  $correo = $_POST['correo'];
  $password = password_hash($_POST['password'],PASSWORD_BCRYPT);
  $query = "INSERT INTO gerente(Nombre, Cargo, correo, password) VALUES ('$Nombre', '$Cargo', '$correo', '$password')";
  $result = mysqli_query($conn, $query);
  if(!$result) {
    die("Consulta fallida.");
  }

  $_SESSION['message'] = 'Usuario guardado correctamente.';
  $_SESSION['message_type'] = 'success';

  header('Location: Usuario-Agregar.php');

}

?>