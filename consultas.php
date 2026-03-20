<?php
        
    $usuario = "root";
    $contrasena = "";

    $db = new PDO('mysql:host=localhost;dbname=gestion_pedidos', $usuario, $contrasena);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cafetería Consultas</title>
</head>
<body>
    <header>
        <h1>Cafetería</h1>
    </header>
    <center>
       <img src="ima/coffee.jpg" alt="" height="400px" width="1000px"> 
    </center>
    
    <section id="consultas">
        <h2>Consulta</h2>
        <form action="submit_form.php" method="post">
            <label for="nombre">TABLA 1</label>
            <select>
                <option value="0">Elige</option>
                <?php
                $query = $db->prepare("SELECT * FROM pedidos");
                $query ->execute();
                $data = $query->fetchALL();
                foreach($data as $valores) :
                    echo '<option value="'. $valores['pedidos_id'] . '">'. $valores["fecha_pedido"] . '</option>';
                endforeach;
                ?>
            </select>

            <label for="email">TABLA 2</label>
            <select>
                <option value="0">Elige</option>
                <?php
                $query = $db->prepare("SELECT * FROM clientes");
                $query ->execute();
                $data = $query->fetchALL();
                foreach($data as $valores) :
                    echo '<option value="'. $valores['pedidos_id'] . '">'. $valores["nombre"] . '</option>';
                endforeach;
                ?>
            </select><br><br><br>

            <button type="submit">Enviar Consulta</button><br><br>
        </form>
    </section>
    <br><br><br><br><br>
    <footer>
        <center>
           <img src="ima/cafe.jpg" alt="" height="300px" width="1500px">  
        </center>
        
        <p>&copy; 2023 Cafetería</p>
    </footer>
</body>
</html>