<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "comentarios_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $comentario = $conn->real_escape_string($_POST['comentario']);
    $satisfaccion = $conn->real_escape_string($_POST['satisfaccion']);

    $sql = "INSERT INTO comentarios (nombre, comentario, satisfaccion)
            VALUES ('$nombre', '$comentario', '$satisfaccion')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2>✅ ¡Gracias, $nombre! Tu comentario ha sido guardado.</h2>";
        echo "<p><a href='index.html'>Volver a la página principal</a></p>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
