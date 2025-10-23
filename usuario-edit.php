
<?php
include("db.php");
?>
<!---Codigo de Actualizacion--->
<?php
if  (isset($_GET['id_gerente'])) {
  $id_gerente = $_GET['id_gerente'];
  $query = "SELECT * FROM gerente WHERE id_gerente = $id_gerente";
  $result = mysqli_query($conn, $query);
  if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $Nombre = $row['Nombre'];
	$Cargo = $row['Cargo'];
	$correo = $row['correo'];
	$password = password_hash($row['password'],PASSWORD_BCRYPT);
  }
}
 if (isset($_POST['update'])) {
  $id_gerente = $_GET['id_gerente'];
  $Nombre= $_POST['Nombre'];
  $Cargo = $_POST['Cargo'];
  $correo= $_POST['correo'];
  $password = $_POST['password'];
  
   $query = "UPDATE gerente set Nombre = '$Nombre', Cargo = '$Cargo', correo = '$correo', password = '$password' WHERE id_gerente=$id_gerente";
  mysqli_query($conn, $query);
  $_SESSION['message'] = 'Usuario actualizado';
  $_SESSION['message_type'] = 'warning';
  header('Location: Usuario-Agregar.php');
 }

?>



<?php require_once "vistas/parte_superior.php" ?>

<!---Inicio del contenido principal--->
<div class="container">
<h1>Edita Usuario</h1>



<?php include('reg/partials/header2.php'); ?>
<div class="container p-4">
  <div class="row">
    <div class="col-md-4 mx-auto">
      <div class="card card-body">
      <form action="usuario-edit.php?id_gerente=<?php echo $_GET['id_gerente']; ?>" method="POST">
	  <div class="form-group">
	  <input type="text" name="Nombre" value="<?php echo $Nombre; ?>" 
	  class="form-control" placeholder="Actualiza el nombre">
      <input type="text" name="Cargo" value="<?php echo $Cargo; ?>" 
	  class="form-control" placeholder="Actualiza el Cargo">
	  <input type="text" name="correo" value="<?php echo $correo; ?>" 
	  class="form-control" placeholder="Actualiza el correo">
	  <input type="password" name="password" value="<?php echo $password; ?>" 
	  class="form-control" placeholder="Actualiza la contraseña">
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