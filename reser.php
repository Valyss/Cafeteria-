<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style20.css">
    <link rel="stylesheet" href="css/style.css">
    <link href="css/style.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Inicio de sesion</title>
</head>

    <!-- Navbar End -->

    <form action="IniciarSesion.php" method="POST">
        <H1>INICIAR SESIÓN</H1>
        <hr>
        <?php
            if (isset($_GET['error'])) {
                ?>
                <p class="error">
                    <?php
                    echo $_GET['error']
                    ?>
                </p>
        <?php
            }
        ?>
        <hr>
        <i class="fa-solid fa-user"></i>
        <label>Usuario</label>
        <input type="text" name="Usuario"placeholder="Nombre de Usuario">
        <i class="fa-solid fa-unlock"></i>
        <label>contraseña</label>
        <input type="password" name="Clave"placeholder="Contraseña">
        <hr>
        <button type="sumit">Iniciar sesión</button>
        <a href="index.html">Regresar al Inicio</a>
    </form>

    
</body>
</html>