<?php
require ('db1.php');

$id_proveedor = $_POST['cbx_producto'];
$descripcion_compra = $_POST['descripcion_compra'];
$unidades = $_POST['unidades'];
$sql = "INSERT INTO compras (orden_compra_proveedor, descripcion_compra, unidades) VALUES('$id_proveedor', '$descripcion_compra', '$unidades')";
$resultado = $mysqli->query($sql);



if($resultado){
	
	
	
 echo "<script>
                alert('Orden de compra guardada');
                window.location= 'Compras-Agregar.php'
    </script>";

}
?>
