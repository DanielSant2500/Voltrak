<?php
  require 'database.php';
?>

<!DOCTYPE html>
<html>
  <head>
<meta charset="UTF-8">
<title>VOLTRAK</title>
<link rel="stylesheet" type="text/css" href="assets/CSS/index.css">	
  <link rel="shortcut icon" type="image/x-icon" href="img/favicon1.png">
	
  </head>
  <body>
  <?php require 'partials/header.php' ?>

    <?php if(!empty($user)): ?>
      <br> Bienvenido. <?= $user['email']; ?>
      <br>Ha iniciado sesión correctamente
      <a href="logout.php">
        Cerrar sesión
      </a>
    <?php else: ?>
	</br></br>
	<div id="Registro">
	
   <h1>Inicio de Sesión</h1>
   	</br></br>
<img src="img/favicon1.png" align="center" style="margin:20px"  width="200" height=""/>
<a href="login.php">Empleado</a> o
<a href="login2.php">Proveedor</a>
  <?php endif; ?>
	</div>
  </body>
</html>