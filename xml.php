<?php

include('conexion.php');

$file_factura = $_FILES["input_factura"];

$xml_content = file_get_contents($file_factura["tmp_name"]);

$xml_content = str_replace("<tfd:", "<cfdi:", $xml_content);  
$xml_content = str_replace("<cfdi:", "<", $xml_content);
$xml_content = str_replace("</cfdi:", "</", $xml_content);

$xml_content = str_replace("<nomina12:", "<", $xml_content);
$xml_content = str_replace("</nomina12:", "</", $xml_content);
$xml_content = str_replace("<nomina11:", "<", $xml_content);
$xml_content = str_replace("</nomina11:", "</", $xml_content);

$xml_content = str_replace("<pago10:", "<", $xml_content);
$xml_content = str_replace("</pago10:", "</", $xml_content);

$xml_content = str_replace("@attributes", "attributes", $xml_content);


$xml_content = simplexml_load_string(utf8_encode($xml_content));

$xml_content = (array) $xml_content;

// xml data 8 en total
$xml_data["fecha"]       = $xml_content["@attributes"]["fecha"];
$xml_data["formaDePago"]       = $xml_content["@attributes"]["formaDePago"];
$xml_data["subtotal"]       = $xml_content["@attributes"]["subTotal"];
$xml_data["total"]       = $xml_content["@attributes"]["total"];
$xml_data["metodoDePago"]       = $xml_content["@attributes"]["metodoDePago"] ;

$xml_content["Emisor"] = (array) $xml_content["Emisor"];   // arreglo de tipo objeto
$xml_content["Receptor"] = (array) $xml_content["Receptor"];  // arreglo de tipo objeto
$xml_content["Complemento"] = (array) $xml_content["Complemento"];  // arreglo de tipo objeto
$xml_content["Complemento"]["TimbreFiscalDigital"] = (array) $xml_content["Complemento"]["TimbreFiscalDigital"]; // arreglo de tipo objeto

$xml_data["rfc_emisor"]  = $xml_content["Emisor"]["@attributes"]["rfc"];
$xml_data["rfc_receptor"]  = $xml_content["Receptor"]["@attributes"]["rfc"];
$xml_data["UIDD"]       = $xml_content["Complemento"]["TimbreFiscalDigital"]["@attributes"]["UUID"];

// insertar en base de datos
$sql = "INSERT INTO reporte_factura (fecha, formaDePago, subtotal, total, metodoDePago, rfc_emisor, rfc_receptor, uuid)
		VALUES (:fecha, :formaDePago, :subtotal, :total, :metodoDePago, :rfc_emisor, :rfc_receptor, :UIDD)";
$stm = $conexion->prepare($sql);
$stm->execute($xml_data); 


print_r("Datos de Factura agregados al sistema"); exit; 


?>