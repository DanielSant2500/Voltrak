<?php include("db.php"); ?>


<?php require_once "vistas/parte_superior.php" ?>

<!---Inicio del contenido principal--->
<div class="container p-3 mb-2 bg-white text-dark">
<h1>Agregar Usuario Administrador</h1>
</br></br>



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



	
	<!-- Formulario -->
	<div id="general">
	<div id="formulario">
	<div class="card card-body">
        <form action="usuario-save.php" method="POST">
          <div class="form-group">
            <input type="text" name="Nombre" class="form-control" placeholder="Nombre completo" autofocus>
          </div>
		  <div class="form-group">
            <input type="text" name="Cargo" class="form-control" placeholder="Cargo" autofocus>
          </div>
		  <div class="form-group">
		    <input type="text" name="correo" class="form-control" placeholder="Correo o Usuario" autofocus>
          </div>
	   <div class="form-group">
      <input name="password" type="password" class="form-control"  placeholder="Ingrese su contraseña">
	   </div>

          <input type="submit" name="save_usuario" class="btn btn-success btn-block" value="Guardar">
		  
        </form>
    </div>
	</br></br></br>
	 </div>
	
	
	
	<!-- Mostrar Tabla -->

 <div class="table ">
	  <table class="table table-bordered table-hover table-sm">
        <thead class="thead-dark">
          <tr class="text-center">
            <th>Nombre Usuario</th>
            <th>Cargo</th>
			<th>Correo</th>
			<th>Contraseña</th>
          </tr>
        </thead>
        <tbody>
	 </div>
 </div>
</html>

<?php
          $query = "SELECT * FROM gerente";
          $result_gerente = mysqli_query($conn, $query);    

          while($row = mysqli_fetch_assoc($result_gerente)) { ?>
		 <tr>
            <td><?php echo $row['Nombre']; ?></td>
            <td><?php echo $row['Cargo']; ?></td>
			<td><?php echo $row['correo']; ?></td>
			<td><?php echo $row['password']; ?></td>
            <td>
            
<!-- Boton Edit -->
			<a href="usuario-edit.php?id_gerente=<?php echo $row['id_gerente']?>" class="btn btn-secondary">
                <i class="fas fa-marker"></i>
              </a>
<!-- Boton Delete -->
              <a href="usuario-delete.php?id_gerente=<?php echo $row['id_gerente']?>" class="btn btn-danger">
                <i class="far fa-trash-alt"></i>
              </a>
            </td>
          </tr>
          <?php } ?>
		   </tbody>
      </table>


  



 </div>
   </div>


</main>	
	
</div>
<!---Fin del contenido principal---->  
 
 <?php require_once "vistas/parte_inferior.php" ?>