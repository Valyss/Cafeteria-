<?php
        
    $usuario = "root";
    $contrasena = "";

    $db = new PDO('mysql:host=localhost;dbname=gestion_cafeteria', $usuario, $contrasena);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
    <title>KOPPEE - Coffee Shop HTML Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free Website Template" name="keywords">
    <meta content="Free Website Template" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@200;400&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.min.css" rel="stylesheet">
    <link href="css/formulario.css" rel="stylesheet">
  
</head>
<body>
  <!-- Navbar Start -->
  <div class="container-fluid p-0 nav-bar">
        <nav class="navbar navbar-expand-lg bg-none navbar-dark py-3">
            <a href="index.html" class="navbar-brand px-lg-4 m-0">
                <h1 class="m-0 display-4 text-uppercase text-white">Night Lights</h1>
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav ml-auto p-4">
                    <a href="index.html" class="nav-item nav-link">Inicio</a>
                    <a href="menu.php" class="nav-item nav-link active">Menu</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Otros</a>
                        <div class="dropdown-menu text-capitalize">
                            <a href="CrearCuenta.php" class="dropdown-item">Sesion</a>
                            <a href="reser.php" class="dropdown-item">Admin</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->

    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div id="blog-carousel" class="carousel slide overlay-bottom" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/carousel-1.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <h2 class="text-primary font-weight-medium m-0">Ofrecemos el mejor servicio</h2>
                        <h1 class="display-1 text-white m-0">CAFETERIA</h1>
                        <h2 class="text-white m-0">* DESDE 1950 *</h2>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/carousel-2.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <h2 class="text-primary font-weight-medium m-0">Ofrecemos el mejor servicio</h2>
                        <h1 class="display-1 text-white m-0">CAFETERIA</h1>
                        <h2 class="text-white m-0">* DESDE 1950 *</h2>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#blog-carousel" data-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </a>
            <a class="carousel-control-next" href="#blog-carousel" data-slide="next">
                <span class="carousel-control-next-icon"></span>
            </a>
        </div>
    </div>
    <!-- Carousel End -->

    <br><br><br><br><br><br><br><br>
    <!--inicio de formulario de consulta-->
    <form method="GET">
  <div class="form-row">
    <div class="col-auto">
      <label class="sr-only" for="cursos_select">Productos</label>
      <select name="cursos_select" id="cursos_select">
        <option>Elige el producto</option>
        <?php
         $query = $db->prepare("SELECT * FROM tabla1");
         $query->execute();
         $data = $query->fetchAll();
         foreach($data as $valores) :
             echo '<option value="'. $valores['Id_producto'] . '">'. $valores["nombre"] . '</option>';
         endforeach;
         ?>
      </select>
      <button type="submit" class="btn btn-primary mb-2 ml-2">Buscar</button>
    </div>

    <div class="col-auto ml-auto"> <!-- Barra de búsqueda y botón al lado -->
      <input name="cursos_text" type="text" class="form-control mb-2" id="cursos_text" placeholder="Ingrese curso">
      <button type="submit" class="btn btn-primary mb-2">Buscar</button>
      <input name="buscar" type="hidden" class="form-control mb-2" id="buscar" value="v">
    </div>
  </div>
</form>

<?php
include('Conexion.php');
$conn = new mysqli($host, $User, $pass, $db);
if ($conn->connect_error) {
    die("La conexión ha fallado: " . $conn->connect_error);
}

// Verificar si se envió el formulario y al menos un campo tiene datos
if(isset($_GET["buscar"]) && (!empty($_GET["cursos_select"]) || !empty($_GET["cursos_text"]))) {
    // Capturar los valores de los campos
    $pbu_select = $_GET["cursos_select"];
    $pbu_text = $_GET["cursos_text"];
    
    // Utilizar consultas preparadas para evitar la inyección de SQL
    $stmt = $conn->prepare("SELECT t2.Id_Pago, t2.monto, t2.fecha,t2.cantidad,  t1.nombre, t1.codigo_producto, t1.descripcion FROM tabla1 t1 INNER JOIN  tabla2 t2 ON t2.Id_producto=t1.Id_producto WHERE t1.Id_producto LIKE ? OR t1.nombre LIKE ? ORDER BY t2.monto DESC");

    // Enlazar parámetros
    $stmt->bind_param("ss", $pbu_select, $pbu_text);
    
    // Ejecutar la consulta
    $stmt->execute();

    // Obtener resultados
    $result = $stmt->get_result();

    // Verificar si hay resultados antes de mostrar la tabla
    if($result->num_rows > 0) {
?>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Producto</th>
                    <th scope="col">Codigo</th>
                    <th scope="col">Monto</th>
                    <th scope="col">Cantidad</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Descripcion</th>
                </tr>
            </thead>
            <?php
            $n = 0;
            while ($dato = $result->fetch_assoc()) {
                $n++;
                echo "<tbody>";
                echo "<tr>";
                echo "<th scope='row'>" . $n . "</th>";
                echo "<td>" . $dato['nombre'] . "</td>";
                echo "<td>" . $dato['codigo_producto'] . "</td>";
                echo "<td>" . $dato['monto'] . "</td>";
                echo "<td>" . $dato['cantidad'] . "</td>";
                echo "<td>" . $dato['fecha'] . "</td>";
                echo "<td>" . $dato['descripcion'] . "</td>";
                echo "</tr>";
                echo "  </tbody>";
            }
            ?>
        </table>
<?php
    } else {
        echo "No se encontraron resultados.";
    }

    // Cerrar la consulta y la conexión
    $stmt->close();
    $conn->close();
}
?>
</table> 
<!--fin de la consulta-->
<br><br><br><br><br><br>
<div class="container-fluid footer text-white mt-5 pt-5 px-0 position-relative overlay-top">
        <div class="row mx-0 pt-5 px-sm-3 px-lg-5 mt-4">
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="text-white text-uppercase mb-4" style="letter-spacing: 3px;">Contactos</h4>
                <p><i class="fa fa-map-marker-alt mr-2"></i>Tankah 69 Mza, Supermanzana 24 1 Lote, 77509 Cancún, Q.R.</p>
                <p><i class="fa fa-phone-alt mr-2"></i>998 884 9850</p>
                <p class="m-0"><i class="fa fa-envelope mr-2"></i>info@example.com</p>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="text-white text-uppercase mb-4" style="letter-spacing: 3px;">Siguenos</h4>
                <p>Para saber más acerca de nosotros</p>
                <div class="d-flex justify-content-start">
                    <a class="btn btn-lg btn-outline-light btn-lg-square mr-2" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-lg btn-outline-light btn-lg-square mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-lg btn-outline-light btn-lg-square mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-lg btn-outline-light btn-lg-square" href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h4 class="text-white text-uppercase mb-4" style="letter-spacing: 3px;">Nuestros horarios</h4>
                <div>
                    <h6 class="text-white text-uppercase">Monday - Friday</h6>
                    <p>8.00 AM - 8.00 PM</p>
                    <h6 class="text-white text-uppercase">Saturday - Sunday</h6>
                    <p>2.00 PM - 8.00 PM</p>
                </div>
            </div>
            
        <div class="container-fluid text-center text-white border-top mt-4 py-4 px-sm-3 px-md-5" style="border-color: rgba(256, 256, 256, .1) !important;">
            
            <p class="m-0 text-white">Hecho por Alison Happy, happy, happy :)</a></p>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <!--<script src="js/main.js"></script>-->
</body>
</html>