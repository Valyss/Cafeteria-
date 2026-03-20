<?php
// Iniciar la sesión
session_start();

// Verificar si se ha enviado el formulario de pago
if (isset($_POST['pagar'])) {
    // Conexión a la base de datos (reemplaza con tus propias credenciales)
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "gestion_cafeteria";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }

    // Verificar si el carrito está definido y no está vacío
    if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito']) && count($_SESSION['carrito']) > 0) {
        foreach ($_SESSION['carrito'] as $producto) {
            $nombre_producto = $conn->real_escape_string($producto['nombre']);
            $precio_producto = $producto['precio'];
            $cantidad_producto = $producto['cantidad'];
            $total_producto = $producto['pre_total'];

            // Preparar la consulta SQL para insertar datos en la base de datos
            $sql = "INSERT INTO producto (nombre, precio) VALUES ('$nombre_producto', '$precio_producto', '$cantidad_producto','$total_producto')";

            // Ejecutar la consulta SQL
            if ($conn->query($sql) === TRUE) {
                echo "Producto añadido correctamente a la base de datos.";
            } else {
                echo "Error al añadir producto a la base de datos: " . $conn->error;
            }
        }

        // Limpiar el carrito después de realizar la compra
        unset($_SESSION['carrito']);
    } else {
        echo "Error: El carrito está vacío o no está definido.";
    }

    // Cerrar la conexión a la base de datos
    $conn->close();
}
?>