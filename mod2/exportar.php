<?php 
	//Configuración de la conexión a la bd
	$servername = "localhost";
	$username = "root";
	$password = "";
	$database = "datoscsv";

	//Creamos la conexion 
	$conn = new mysqli($servername, $username, $password, $database);

	//Verificar la conexion
	if ($conn->connect_error) {
		die("Error en la conexion: " . $conn->connect_error);
	}

	//Nombre de la tabla en la que se importarán los datos crudos
	$tableName = "alumnos";

	//Obtener los datos de la tabla
	$query = "SELECT nombre, email, telefono FROM $tableName";
	$result = $conn->query($query);

	//Verificar resultados
	if($result->num_rows > 0){
		//Nombre del archivo CSV a generar
		$filename = "alumnos.csv";

		//Abrir el archivo CSV en modo escritura
		$file = fopen($filename, 'w');

		//Escribir la linea de encabezado en el archivo CSV
		fputcsv($file, array('Nombre', 'Email', 'Telefono'));

		//Iterar sobre los resultados y escribir cada fila en el archivo CSV
		while ($row = $result->fetch_assoc()) {
			fputcsv($file, $row);
		}

		//Cerrar el archivo CSV
		fclose($file);

		//Descargar el archivo CSV
		header('Content-Type: application/csv');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		readfile($filename);

		//Eliminar el archivo CSV
		unlink($filename);
	} else {
		echo "No hay datos para exportar";
	}

	//Cerrar la conexion
	$conn->close();
?>