<?php
session_start();

if (isset($_POST['Usuario']) && isset($_POST['Nombre_Completo']) && isset($_POST['Clave']) && isset($_POST['RClave'])) {
    // Include your database connection file
    require 'Conexion.php';

    function validar($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    $Usuario = validar($_POST['Usuario']);
    $Nombre_Completo = validar($_POST['Nombre_Completo']);
    $Clave = validar($_POST['Clave']);
    $RClave = validar($_POST['RClave']);
    $datosUsuario = 'Usuario=' . $Usuario . '&Nombre_Completo=' . $Nombre_Completo;

    if (empty($Usuario)) {
        header("Location: CrearCuenta.php?error=Todos los campos son requeridos&" . $datosUsuario);
        exit();
    } elseif (empty($Nombre_Completo)) {
        header("Location: CrearCuenta.php?error=Todos los campos son requeridos&" . $datosUsuario);
        exit();
    }elseif (empty($Clave)) {
        header("Location: CrearCuenta.php?error=Todos los campos son requeridos&" . $datosUsuario);
        exit();    }elseif (empty($RClave)) {
    }elseif ($Clave !== $RClave) {
        header("Location: CrearCuenta.php?error=La contraseña y su confirmación no coinciden&" . $datosUsuario);
        exit();
    } else {
        $Clave = md5($Clave);
        $sql = "SELECT * FROM usuarios WHERE Usuario='$Usuario'";
        $query = $conexion->query($sql);

        if ($query && $query->num_rows > 0) {
            header("Location: CrearCuenta.php?error=El usuario ya existe&" . $datosUsuario);
            exit();
        } else {
            $sql2 = "INSERT INTO usuarios (Nombre_Completo, Usuario, Clave) VALUES ('$Nombre_Completo', '$Usuario', '$Clave')";
            $query2 = $conexion->query($sql2);

            if ($query2) {
                header("Location: CrearCuenta.php?success=Usuario creado con éxito&" . $datosUsuario);
                exit();
            } else {
                header("Location: CrearCuenta.php?error=Ocurrió un error al crear el usuario&" . $datosUsuario);
                exit();
            }
        }
    }
} else {
    header("Location: index2.php");
    exit();
}
?>
