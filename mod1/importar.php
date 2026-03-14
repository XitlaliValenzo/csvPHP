<?php
//Configuración de la conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$database = "datoscsv";

//Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

//Verificar la conexión
if ($conn->connect_error){
	die("Error en la conexión: " . $conn->connect_error);
}

//Nombre de la tabla en la que se importarán los datos
$tableName = "alumnos";

//Obtener los datos del textarea
$data = $_POST['datos'];

//Convertir los datos del textarea en un array de filas
$rows = explode("\n", $data);

//Variable para controlar si se insertan los datos correctamente
$success = true;

//Iterar sobre las filas del array
foreach ($rows as $row) {
	//Limpiar espacios en blanco al inicio y al final de la fila
	$row = trim($row);

	//Verificar si la fila no está vacía
	if (!empty($row)){
		//Dividir la fila en columnas utilizando una coma como delimitador
		$columns = explode(",", $row);

		//Escapar los valores de las columnas para prevenir inyección de SQL
		$values = array_map(array($conn, 'real_escape_string'), $columns);

		//Crear la consulta de inserción
		$query = "INSERT INTO $tableName (nombre, email, telefono) VALUES ('$values[0]', '$values[1]', '$values[2]')";

		 //Ejecutar la consulta
		if ($conn->query($query) !== true) {
			$success = false;
			echo "Error en la inserción de datos: " . $conn->error;
			break; //Detener la iteración si hay un error
		}
	}
}
//Cerrar la conexión
$conn->close();

//Mostrar mensaje y redirigir el index.html
if ($success) {
	echo "<script>alert('Datos almacenados correctamente .');
			window.location.href = 'index.html';</script>";
}
?>