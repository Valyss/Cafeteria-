<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="style20.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Registro</title>
</head>
<body>
    <form action="Registrar.php" method="POST">
        <h1>REGISTRO</h1>
        <Hr>
        <?php
            if (isset($_GET['error'])) {?>
            <p class="error"><?php echo $_GET['error'] ?></p>
        <?php } ?>
        <?php
            if (isset($_GET['success'])) {?>
            <p class="success"><?php echo $_GET['success'] ?></p>
        <?php } ?>
        <hr>
        <i class="fa-solid fa-user"></i>
        <label>Usuario</label>
        <input type="text" name="Usuario" placeholder="Usuario">
        <i class="fa-solid fa-user"></i>
        <label>Nombre Completo</label>
        <input type="text" name="Nombre_Completo" placeholder="Nombre completo">
        <i class="fa-solid fa-lock"></i>
        <label>Contraseña</label>
        <input type="password" name="Clave" placeholder="Contraseña">
        <i class="fa-solid fa-unlock"></i>
        <label>Confirmar Contraseña</label>
        <input type="password" name="RClave" placeholder="Confirmar Contraseña">
        <button type="submit" name="submit">Registrar</button>
        <a href="index.html">INICIO</a>
    </form>
</body>
</html>