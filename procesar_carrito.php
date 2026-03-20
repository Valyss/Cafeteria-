<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['productos'])) {
    // Conectar a la base de datos (reemplazar con tus credenciales)
    $conexion = new mysqli('localhost', 'root', '', 'gestion_cafeteria');

    // Verificar la conexión
    if ($conexion->connect_error) {
        die("La conexión a la base de datos ha fallado: " . $conexion->connect_error);
    }

    // Recorrer los productos del carrito y almacenar en la base de datos
    foreach ($_POST['productos'] as $producto) {
        $nombre = $conexion->real_escape_string($producto['nombre']);
        $cantidad = (int) $producto['cantidad'];
        $precio = (float) $producto['precio'];

        // Insertar datos en la base de datos (ajustar según tu estructura de la tabla)
        $sql = "INSERT INTO carrito (nombre, cantidad, precio) VALUES ('$nombre', $cantidad, $precio)";
        if (!$conexion->query($sql)) {
            die("Error al insertar datos en la base de datos: " . $conexion->error);
        }
    }

    // Calcular el total (esto puede variar según tu lógica de negocio)
    $total = calcularTotal($_POST['productos']);

    // Puedes hacer algo con el total, por ejemplo, enviarlo a una pasarela de pago

    // Cerrar la conexión
    $conexion->close();

    // Redireccionar o mostrar un mensaje de éxito
    header("Location: pago_exitoso.php");
    exit();
}

// Función para calcular el total
function calcularTotal($productos) {
    $total = 0;
    foreach ($productos as $producto) {
        $total += (float) $producto['precio'] * (int) $producto['cantidad'];
    }
    return $total;
}
?>