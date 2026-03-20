<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Night Lights Coffee Shop</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free Website Template" name="keywords">
    <meta content="Free Website Template" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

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
    <link href="css/estiloLi.css" rel="stylesheet">
    <link href="css/menu.css" rel="stylesheet">
    <script src="js/app.js"></script>

    <script>
        function filterProducts() {
            var category = document.getElementById("category").value;
            var products = document.getElementsByClassName("items");

            for (var i = 0; i < products.length; i++) {
                var product = products[i];
                var productCategory = product.classList[1]; // Suponiendo que la segunda clase es la categoría

                if (category === "all" || productCategory === category) {
                    product.style.display = "inline-block";
                } else {
                    product.style.display = "none";
                }
            }
        }
    </script>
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

    <!-- Page Header Start -->
    <div class="container-fluid page-header mb-5 position-relative overlay-bottom">
        <div class="d-flex flex-column align-items-center justify-content-center pt-0 pt-lg-5" style="min-height: 400px">
            <h1 class="display-4 mb-3 mt-0 mt-lg-5 text-white text-uppercase">Menu</h1>
            <div class="d-inline-flex mb-lg-5">
                <p class="m-0 text-white"><a class="text-white" href="">Home</a></p>
                <p class="m-0 text-white px-2">/</p>
                <p class="m-0 text-white">Menu</p>
            </div>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Menu Start -->
    <center>
        <label for="category">Filtrar por categoría:</label>
        <select id="category" onchange="filterProducts()">
            <option value="all">Todos</option>
            <option value="cafe">Cafés</option>
            <option value="frape">Frapés</option>
            <option value="postre">Postres</option>
        </select>
    </center>
    


    <section class="contenedor">
        <div class="contenedor-items">
        <div class="items cafe">
                <span class="titulo-items">Black Coffee</span>
                <a href="violeta.html"><img class="ima-items" src="img/cafe1.jpeg" alt=" imagen " width="350" height="450"></a>
                <span class="precio">$35</span><br>
                <center><span class="descrip">"Sumérgete en la intensidad pura del café negro."</span></center>
                <button class="boton-item" data-id="1">Añadir a carrito</button>
            </div>
            <div class="items cafe">
                <span class="titulo-items">Chocolate Coffee</span>
                <a href="nosotros.html"><img class="ima-items" src="img/cafe2.jpg" alt=" imagen " width="350" height="450"></a>
                <span class="precio">$50 </span><br>
                <center><span class="descrip">"Chocolate y café: un abrazo indulgente en cada sorbo."</span></center>
                <button class="boton-item" data-id="2">Añadir a carrito</button>
            </div>
            <div class="items cafe">
                <span class="titulo-items">Coffee With Milk</span>
                <a href="romper.html"><img class="ima-items" src="img/cafe3.jpg" alt=" imagen " width="350" height="450"></a>
                <span class="precio">$40</span><br>
                <center><span class="descrip">"Equilibrio perfecto y una experiencia suave e intensa."</span></center>
                <button class="boton-item" data-id="3">Añadir a carrito</button>
            </div>
            <div class="items frape">
                <span class="titulo-items">Frappe de moka</span>
                <a href="jardin.html"><img class="ima-items" src="img/cafe4.jpg" alt=" imagen " width="350" height="450"></a>
                <span class="precio">$85</span><br>
                <center><span class="descrip">"El placer helado del café y el chocolate."</span></center>
                <button class="boton-item" data-id="4">Añadir a carrito</button>
            </div>
            <div class="items frape">
                <span class="titulo-items">Frappe de oreo</span>
                <a href="flores.html"><img class="ima-items" src="img/cafe5.jpg" alt=" imagen " width="350" height="450"></a>
                <span class="precio">$90</span><br>
                <center><span class="descrip">"La fusión perfecta de café y indulgencia cookie."</span></center>
                <button class="boton-item" data-id="5">Añadir a carrito</button>
            </div>
            <div class="items postre">
                <span class="titulo-items">Cupcake</span>
                <a href="cancion.html"><img class="ima-items" src="img/pos1.jpg" alt=" imagen " width="350" height="450"></a>
                <span class="precio">$35</span><br>
                <center><span class="descrip">"Sabores irresistibles en cada mordisco del cupcake."</span></center>
                <button class="boton-item" data-id="6">Añadir a carrito</button>
            </div>
            <div class="items postre">
                <span class="titulo-items">Cheesecake</span>
                <a href="romper.html"><img class="ima-items" src="img/pos2.jpg" alt=" imagen " width="350" height="450"></a>
                <span class="precio">$75</span><br>
                <center><span class="descrip">"El equilibrio perfecto entre suavidad y sabor sublime."</span></center>
                <button class="boton-item" data-id="3">Añadir a carrito</button>
            </div>
            <div class="items postre">
                <span class="titulo-items">Tiramisu</span>
                <a href="jardin.html"><img class="ima-items" src="img/pos3.jpg" alt=" imagen " width="350" height="450"></a>
                <span class="precio">$80</span><br>
                <center><span class="descrip">"Viaje de sabores auténticos en cada cucharada."</span></center>
                <button class="boton-item" data-id="4">Añadir a carrito</button>
            </div>
            <div class="items postre">
                <span class="titulo-items">Mousse de chocolate</span>
                <a href="flores.html"><img class="ima-items" src="img/pos5.jpg" alt=" imagen " width="350" height="450"></a>
                <span class="precio">$100</span><br>
                <center><span class="descrip">"Disfruta del lujo indulgente de nuestro Mousse."</span></center>
                <button class="boton-item" data-id="5">Añadir a carrito</button>
            </div>
        </div>
    </section>
<center>
    <div class="carrito">
            <div class="header-carrito">
                <h1>Tu carrito de compras</h1>
            </div>
            
                <div class="carrito-items">
                        <div class="carrito-item">
                            <img src="img/pos5.jpg" alt=" imagen "  width="75" height="75">
                            <div class="carrito-items-detalles">
                                <span class="carrito-item-titulo" name="nombre">Mousse de chocolate</span>
                                <div class="selector-cantidad" >
                                    <i class="fa-solid fa-minus restar-cantidad"></i>
                                    <input type="text" name ="cantidad" value="1" class="carrito-item-cantidad" disabled></input>
                                    <i class="fa-solid fa-plus sumar-cantidad"></i>
                                </div>
                                <span class="carrito-item-precio" name="precio">$100</span>
                            </div>
                            <span class="btn-eliminar">
                                <i class="fa-solid fa-trash" style="color: #000000;"></i>
                            </span>
                        </div>
                            <div class="carrito-item">
                                <img src="img/pos2.jpg" alt=" imagen "  width="80" height="80">
                                <div class="carrito-items-detalles">
                                    <span class="carrito-item-titulo">Tiramisu</span>
                                    <div class="selector-cantidad">
                                        <i class="fa-solid fa-minus restar-cantidad"></i>
                                        <input type="text" value="3" class="carrito-item-cantidad" disabled></input>
                                        <i class="fa-solid fa-plus sumar-cantidad"></i>
                                    </div>
                                    <span class="carrito-item-precio">$80</span>
                                </div>
                                <span class="btn-eliminar">
                                    <i class="fa-solid fa-trash" style="color: #000000;"></i>
                                </span> 
                            </div>
                            
                    </div>

            <div class=" carrito-total">
            <form action="" method="post">
                <div class="carrito-items">
                    <!-- Contenido del carrito -->
                </div>

                <div class="carrito-total">
                    <div class="fila">
                        <strong>Tu Total</strong>
                        <span class="carrito-precio-total" name="pre_total"> $340.000 </span>
                    </div>
                    <button type="submit" class="btn-pagar">Pagar</button>
                </div>
            </form>
        </div><br><br><br><br>
</center>
    <!-- Menu End -->

    <!-- Footer Start -->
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
    <script src="js/main.js"></script>
</body>

</html>