<?php
	//Configuración de la conexión a la bd
	$servername = "localhost";
	$username = "root";
	$password = "";
	$database = "datoscsv";

	//Creamos la conexion
	$conn = new mysqli($servername,$username,$password,$database);

	//Verificar la conexión
	if ($conn->connect_error){
		die("Error en la conexion: " . $conn->connect_error);
	} 

	//Nombre de la tabla en la que se importarán los datos crudos
	$tableName = "alumnos";

	//Obtener el archivo csv subido
	$csvFile = $_FILES['archivo']['tmp_name'];

	//Verificar si se seleccionó un archivo
	if (!empty($csvFile)) {
		//Abrir el archivo en csv en modo lectura
		$file = fopen($csvFile, 'r');

		//Saltar la primer line (encabezado)
		fgetcsv($file);

		//Iterar sobre las filas del archivo CSV
		while(($row = fgetcsv($file)) !== false){
			//Obtener los valores de cada columna en la fila actual
			$nombre = $row[0];
			$email = $row[1];
			$telefono = $row[2];

			//Escapar los valores para prevenir una inyección SQL
			$nombre = $conn->real_escape_string($nombre);
			$email = $conn->real_escape_string($email);
			$telefono = $conn->real_escape_string($telefono);

			//Crear la consulta de inserción
			$query = "INSERT INTO $tableName (nombre, email, telefono) VALUES ('$nombre', '$email', '$telefono')";

			//Ejecutar la consulta
			if ($conn->query($query) !== true){
				echo "Error en la inserción de datos: " . $conn->error;
			}
		}

		//Cerrar el archivo csv
		fclose($file);

		//mostrar mensaje y redirigir al index.html
    
    echo "<script>alert('Datos cargados correctamente.');window.location.href ='index.html';</script>";

    }else{
        echo "No se ha seleccionado ningun archivo.";
    }
    //cerrar la conexion
    $conn->close();
?>