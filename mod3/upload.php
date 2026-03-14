<?php
//Conf. de la bd
$servername = "localhost";
$username = "root";
$password="";
$dbname = "datoscsv";

//Con. a la bd
$conn = new mysqli($servername,$username,$password,$dbname);

//Verifica si la conexión es exitosa
if ($conn->connect_error) {
	die("Conexión fallida: " . $conn->connect_error);
}

//Verifica si el formulario fue enviado
if (isset($_POST['submit'])) {
	//Verifica si el archivo fue subido sin errores
	if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
		//Libreria PHPExcel para leer el archivo Excel
		require_once 'Classes/PHPExcel.php';

		//Se obtienen los datos del archivo subido
		$file = $_FILES['file']['tmp_name'];
		//Se crea el lector de excel
		$excelReader = PHPExcel_IOFactory::createReaderForFile($file);
		//Se carga el archivo de excel
		$excelObj = $excelReader->load($file);
		//Se obtiene la primera hoja del archivo excel
		$sheet = $excelObj->getSheet(0);
		//Se obtiene el numero de filas y columnas en la hoja
		$highestRow = $sheet->getHighestRow();
		$highestColumn = $sheet->getHighestColumn();

		//Se inicializan los contadores para registros insertados y duplicados
		$insertedCount = 0;
		$duplicatedCount = 0;

		//Se recorre cada fila del archivo Excel
		for ($row=2; $row <= $highestRow ; $row++) { 
			//Se obtienen los valores de las celdas en la fila actual
			$nombre = $sheet->getCell('A' . $row)->getValue();
			$email = $sheet->getCell('B' . $row)->getValue();
			$telefono = $sheet->getCell('C' . $row)->getValue();

			//Verifica si el registro ya existe en la bd
			$checkQuery = "SELECT * FROM alumnos WHERE email = '$email'";
			$result = $conn->query($checkQuery);

			//Si el registro no existe, inserta los datos en la bd
			if ($result->num_rows == 0) {
				$insertQuery = "INSERT INTO alumnos (nombre, email, telefono) VALUES ('$nombre', '$email', '$telefono')";
				if ($conn->query($insertQuery) === TRUE) {
					$insertedCount++;
				}
			} else {
				//Si el registro ya existe, incrementa el contador de duplicados
				$duplicatedCount++;
			}
		}

		//Mensaje alert js
		echo "<script>
			alert('Registros insertados: $insertedCount.Registros duplicados: $duplicatedCount. ');
			window.location.href = 'index.html';
			</script>";
	} else {
		//Mensaje de error si hubo un problema al subir el archivo 
		echo "Error al subir el archivo";
	}
}

//Cierra la conexión a la bd
$conn->close();
?>