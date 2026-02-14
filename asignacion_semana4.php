<?php
// Configuración de la conexión a la base de datos
$servidor = "localhost";
$usuario = "admin";
$password = "admin"; 
$base_datos = "Universidad";

$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

if ($conexion->connect_error) {
    die("Fallo en la conexión: " . $conexion->connect_error);
}

$curso = "";
$resultados = null;

// Parte 2: Capturar el parámetro por URL usando el método GET
if (isset($_GET['curso'])) {
    $curso = $_GET['curso'];

    // Parte 2: Consulta con cláusula WHERE para filtrar por curso
    $sql = "SELECT * FROM Estudiantes WHERE curso = ?";
    
    // Uso de sentencias preparadas por seguridad
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $curso);
    $stmt->execute();
    $resultados = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asignación Semana 4</title>
    <style>
        /* Parte 3: Tipografía sans-serif */
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        /* Parte 3: Bordes visibles y colapsados */
        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
        }

        table, th, td {
            border: 2px solid #333;
        }

        /* Parte 3: Padding interno y texto centrado */
        th, td {
            padding: 12px;
            text-align: center;
        }

        /* Parte 3: Encabezado con fondo gris claro */
        th {
            background-color: #e0e0e0;
        }

        /* Parte 3: Colores diferentes para notas */
        .aprobado {
            color: #2e8b57; /* Verde */
            font-weight: bold;
        }

        .reprobado {
            color: #dc143c; /* Rojo */
            font-weight: bold;
        }

        .mensaje {
            text-align: center;
            font-size: 1.2em;
            color: #555;
        }
    </style>
</head>
<body>

    <h2 style="text-align: center;">Consulta de Estudiantes</h2>

    <?php
    if ($resultados) {
        // Mostrar resultados en tabla HTML
        if ($resultados->num_rows > 0) {
            echo "<table>";
            echo "<thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Curso</th>
                        <th>Nota</th>
                    </tr>
                  </thead>";
            echo "<tbody>";
            
            while($fila = $resultados->fetch_assoc()) {
                // Parte 3: Color dependiendo de la nota (>= 65 verde, < 65 rojo)
                $clase_css = ($fila['nota'] >= 65) ? 'aprobado' : 'reprobado';
                
                echo "<tr>";
                echo "<td>" . $fila['id'] . "</td>";
                echo "<td>" . $fila['nombre'] . "</td>";
                echo "<td>" . $fila['curso'] . "</td>";
                echo "<td class='" . $clase_css . "'>" . $fila['nota'] . "</td>";
                echo "</tr>";
            }
            
            echo "</tbody>";
            echo "</table>";
        } else {
            // Parte 2: Mensaje si no hay resultados
            echo "<p class='mensaje'>No se encontraron estudiantes para este curso.</p>";
        }
        $stmt->close();
    } else {
        echo "<p class='mensaje'>Agrega un curso en la URL (Ejemplo: ?curso=Programacion)</p>";
    }
    ?>

</body>
</html>
<?php
$conexion->close();
?>