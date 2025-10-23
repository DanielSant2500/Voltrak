<?php 

$server ="localhost:3306";
$username="root";
$password="";
$database="voltrak";

try{
	$conexion=new PDO("mysql:host=$server;dbname=$database;" ,$username, $password);
	
} catch (PDOException $error){
	die('Connected failed:'.$error->getMessage());
	
}
	



?>