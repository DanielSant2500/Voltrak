<?php include("db.php"); 

?>

<?php require_once "vistas/parte_superior2.php" ?>

<!---Inicio del contenido principal--->
<div class="container p-3 mb-2 bg-white text-dark">
<h1>Paso 1: Cargar datos de Factura XML</h1>
</br></br>

<main class="container">
  <div class="row">
    <div class="col-md-4">



<html>
	<head> 
		<meta charset="utf-8">
		<link rel="stylesheet" type="text/css" href="CSS/crud-div-1.css">	
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>	

		
	</head>
	<body>


<form class="form-inline"  method="post"  name="xmlForm" id="xmlForm" enctype="multipart/form-data" >
    <div class="col-xs-6 col-xs-offset-4">

           <h3>Factura XML :</h3>
            <input type="file" class="form-control" name="input_factura" id="input_factura" required>
</br></br>
         <div class="form-group"> 
            <input type="submit" onclick="activarboton()" class="btn btn-success" value="Guardar">
			<br><br>
            <button type="button" onclick="limpiar()" class="btn btn-info">Limpiar</button>
        </div>
		
	
</form>
<br><br><br><br><br>
 <div class="form-group"> 
 <button type="button" disabled onclick="location.href='Paso2-dos.php'" id="boton2" class="btn btn-warning btn-lg">Paso 2</button>	
 <br><br>
 <button type="button" onclick="location.href='Paso1-FM-dos.php'" class="btn btn-primary btn-lg">Forma Manual</button>	
    </div>
	   </div>

<br><br><br>


<div class="container">
    <pre class="col-xs-12 hidden" id="xml_data"></pre>    
</div>

        
</body>
</html>


<script type="text/javascript">
 
    $('#xmlForm').submit(function(e){

        e.preventDefault();

        var Form = new FormData($('#xmlForm')[0]);
        $.ajax({

            url: "xml2.php",           <!-- Solicitud -->
            type: "post",
            data : Form,
            processData: false,
            contentType: false,
            success: function(data)
            {
                $('#xml_data').removeClass('hidden'); 
                $('#xml_data').append(data); 
            }
        });
    }); 


    function limpiar()
    {
        $('#input_factura').val(null);
        $('#xml_data').empty(); 
        $('#xml_data').addClass('hidden'); 
    }

</script>

<script type="text/javascript">

function activarboton(){
   document.getElementById('boton2').disabled=false
}
function desactivarboton(){
   document.getElementById('boton2').disabled=true
}


</script>

 </div>
   </div>


</main>	
	
</div>
<!---Fin del contenido principal---->  
 
 <?php require_once "vistas/parte_inferior2.php" ?>