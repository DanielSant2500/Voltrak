<?php
  require 'database.php';
?>



<html>
  <head>
  

<title>Iniciar Sesión</title>

<link rel="stylesheet" type="text/css" href="assets/CSS/estilos.css">
<link rel="stylesheet" type="text/css" href="assets/CSS/login.css">	
  <link rel="shortcut icon" type="image/x-icon" href="img/favicon1.png">

  </head>
  <body>
    <?php require 'partials/header.php' ?>

    <?php if(!empty($message)): ?>
      <p> <?= $message ?></p>
    <?php endif; ?>
	
</br></br></br>
<div id="Registro">
</br></br></br>
<img src="img/favicon1.png" align="center" style="margin:0px"  width="150" height=""/>
    <h1>Empleado</h1>
    <span>o <a href="login2.php">Proveedor</a></span>

    <form action="index1.php" method="POST">
      <input name="correo" type="text" placeholder="Ingrese su correo/usuario"">
      <input name="password" type="password" placeholder="Ingrese su contraseña">
      <input type="submit" value="Enviar">
    </form>
    </div> </br></br></br></br></br></br></body>
  
 
</html>
