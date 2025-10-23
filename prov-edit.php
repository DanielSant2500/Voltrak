
<?php
include("db.php");
?>
<!---Codigo de Actualizacion--->
<?php
if  (isset($_GET['id_proveedor'])) {
  $id_proveedor = $_GET['id_proveedor'];
  $query = "SELECT * FROM proveedores WHERE id_proveedor = $id_proveedor";
  $result = mysqli_query($conn, $query);
  if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $Nombre = $row['Nombre'];
	$Direccion = $row['Direccion'];
    $Pais = $row['Pais'];
	$Telefono = $row['Telefono'];
	$RFC = $row['RFC'];
	$correo = $row['correo'];
	$password = $row['password'];
  }
}
 if (isset($_POST['update'])) {
  $id_proveedor = $_GET['id_proveedor'];
  $Nombre= $_POST['Nombre'];
  $Direccion = $_POST['Direccion'];
  $Pais= $_POST['Pais'];
  $Telefono = $_POST['Telefono'];
  $RFC = $_POST['RFC'];
  $correo= $_POST['correo'];
  $password = $_POST['password'];
  
   $query = "UPDATE proveedores set Nombre = '$Nombre', Direccion = '$Direccion', Pais = '$Pais', Telefono = '$Telefono', RFC = '$RFC', correo = '$correo', password = '$password' WHERE id_proveedor=$id_proveedor";
  mysqli_query($conn, $query);
  $_SESSION['message'] = 'Proveedor actualizado';
  $_SESSION['message_type'] = 'warning';
  header('Location: Proveedores-Disponibles.php');
 }

?>



<?php require_once "vistas/parte_superior.php" ?>

<!---Inicio del contenido principal--->
<div class="container">
<h1>Edita Proveedor</h1>



<?php include('reg/partials/header2.php'); ?>
<div class="container p-4">
  <div class="row">
    <div class="col-md-4 mx-auto">
      <div class="card card-body">
      <form action="prov-edit.php?id_proveedor=<?php echo $_GET['id_proveedor']; ?>" method="POST">
	  <div class="form-group">
	  <input type="text" name="Nombre" value="<?php echo $Nombre; ?>" 
	  class="form-control" placeholder="Actualiza el nombre">
	  <textarea name="Direccion" rows="2" class="form-control" placeholder="Actualiza direccion">
	  <?php echo $Direccion; ?></textarea>
	  <input type="text" name="Pais" value="<?php echo $Pais; ?>" 
	  class="form-control" placeholder="Actualiza el país">
	  <input type="text" name="Telefono" value="<?php echo $Telefono; ?>" 
	  class="form-control" placeholder="Actualiza el teléfono">
	  <input type="text" name="RFC" value="<?php echo $RFC; ?>" 
	  class="form-control" placeholder="Actualiza el RFC">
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