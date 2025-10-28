<?php     
session_start();

// Redirige solo a administradores al dashboard
if(isset($_SESSION['user_sesion'])){
    $cargo_user = $_SESSION['user_sesion']['cargo']; 
    $nombre_user = $_SESSION['user_sesion']['nombre'];

    if($cargo_user === "administrador"){
        header('Location: dashboard_lanaderia.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="author" content="">
    <meta name="keywords" content="Lavandería, Lava-Espuma, Ucayali, Perú, lavado, ropa, seco, Promociones, Tips, Delivery, gratis, Lavado, agua, Renovadora, vestidos, novia, edredones, recojo, ropa" />
    <meta name="description" content="Lavanderia Lava Espuma es la lavandería con más de " />
    <title>Aromas express</title>

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style2.css">
    <link rel="stylesheet" href="assets/css/cards_prudctos.css">
    <link rel="icon" type="image/png" href="assets/img/icon/washing-machine-icon.png">
    <link rel="stylesheet" href="https://getbootstrap.com/docs/4.1/examples/carousel/carousel.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top navbar-w">
    <div class="container">
        <a class="navbar-brand" href="#">Aromas Express</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive"
            aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item active"><a class="nav-link" href="#">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="#Servicios">Servicios</a></li>
                <li class="nav-item"><a class="nav-link" href="#Contactanos">Contactanos</a></li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <?php if(isset($_SESSION['nombre'])): ?>
                    <li class="nav-item"><a class="nav-link" href="#">Hola, <?php echo $_SESSION['nombre']; ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="php/cerrar_sesion.php">Cerrar sesión</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="#" data-toggle="modal" data-target="#loginModal">Iniciar sesión</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" data-toggle="modal" data-target="#registerModal">Registrar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Carousel -->
<main class="main">
<div id="myCarousel" class="carousel slide" data-ride="carousel">
    <ol class="carousel-indicators">
        <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
        <li data-target="#myCarousel" data-slide-to="1"></li>
        <li data-target="#myCarousel" data-slide-to="2"></li>
    </ol>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img class="d-block w-100" src="assets/img/carousel/paralax_planchado.png" alt="First slide" style="opacity:0.5;">
            <div class="carousel-caption text-left">
                <h1>Te damos la bienvenida!</h1>
                <p>Es todo un gusto atenderle.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img class="d-block w-100" src="assets/img/carousel/ropa-doblada.jpg" alt="Second slide" style="opacity:0.5;">
            <div class="carousel-caption">
                <h1>Nuestro Equipo</h1>
                <p>Especializados en darle el mejor trato a tus prendas.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img class="d-block w-100" src="assets/img/carousel/toallas.jpg" alt="Third slide" style="opacity:0.5;">
            <div class="carousel-caption text-left">
                <h1>Servicios a tu medida</h1>
                <p>El mejor lavado al mejor precio.</p>
            </div>
        </div>
    </div>
    <a class="carousel-control-prev" href="#myCarousel" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Anterior</span>
    </a>
    <a class="carousel-control-next" href="#myCarousel" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Siguiente</span>
    </a>
</div>

<!-- Sección de Servicios -->
<section id="Servicios" class="container my-5 text-center">
    <h2 class="text-uppercase mb-4">Nuestros Servicios</h2>
    <p class="mb-5">Explora nuestros servicios disponibles.</p>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card card-product shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Lavado Completo</h5>
                    <p class="card-text">Lavado profundo para todo tipo de prendas.</p>
                    <p class="font-weight-bold">S/. 15.00</p>
                    <a href="#" class="btn btn-primary mt-auto btn-block pedir-btn" data-nombre="Lavado Completo" data-precio="15.00">Pedir Servicio</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card card-product shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Planchado Profesional</h5>
                    <p class="card-text">Planchado cuidadoso para mantener tus prendas como nuevas.</p>
                    <p class="font-weight-bold">S/. 10.00</p>
                    <a href="#" class="btn btn-primary mt-auto btn-block pedir-btn" data-nombre="Planchado Profesional" data-precio="10.00">Pedir Servicio</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card card-product shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Tratamiento Especial</h5>
                    <p class="card-text">Cuidado especial para prendas delicadas y manchas difíciles.</p>
                    <p class="font-weight-bold">S/. 20.00</p>
                    <a href="#" class="btn btn-primary mt-auto btn-block pedir-btn" data-nombre="Tratamiento Especial" data-precio="20.00">Pedir Servicio</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sección de Productos -->
<section id="Productos" class="container my-5 text-center">
    <h2 class="text-uppercase mb-4">Nuestros Productos</h2>
    <p class="mb-5">Explora nuestros productos disponibles para tu ropa y lavandería.</p>
    <div class="row">
        <!-- Card productos -->
        <div class="col-md-4 mb-4">
            <div class="card card-product shadow-sm h-100">
                <img class="card-img-top" src="https://plazavea.vteximg.com.br/arquivos/ids/30603327-380-380/20423854.jpg" alt="Detergente">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Bolivar</h5>
                    <p class="card-text">Detergente en Polvo BOLIVAR Cuidado Total Bolsa 730g</p>
                    <a href="#" class="btn btn-primary mt-auto btn-block pedir-btn" data-nombre="Bolivar" data-precio="15.00">Pedir Producto</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card card-product shadow-sm h-100">
                <img class="card-img-top" src="https://plazavea.vteximg.com.br/arquivos/ids/31124526-465-465/pack-detergente-liquido-ariel-concentrado-galonera-3000ml-suavizante-downy-amanecer-botella-2600ml.jpg" alt="Detergente">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Pack Detergente líquido ARIEL</h5>
                    <p class="card-text">Detergente líquido ARIEL Galón 3L + Suavizante Downy 2.6L</p>
                    <a href="#" class="btn btn-primary mt-auto btn-block pedir-btn" data-nombre="Pack Detergente líquido ARIEL" data-precio="30.00">Pedir Producto</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card card-product shadow-sm h-100">
                <img class="card-img-top" src="https://plazavea.vteximg.com.br/arquivos/ids/30603422-1000-1000/20464701.jpg?v=638826862182170000" alt="Detergente">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">Opal</h5>
                    <p class="card-text">Detergente en Polvo OPAL Cuidado Total Bolsa 2kg</p>
                    <a href="#" class="btn btn-primary mt-auto btn-block pedir-btn" data-nombre="Opal" data-precio="20.00">Pedir Producto</a>
                </div>
            </div>
        </div>

        <!-- Agrega los demás productos de la misma forma -->
    </div>
</section>


<!-- Contacto -->
<section id="Contactanos" class="container my-5 text-center">
    <h2 class="mb-4">Contáctanos</h2>
    <iframe width="100%" height="350" frameborder="0" scrolling="no"
        src="https://www.google.com/maps/embed?pb=!1m12!1m8!1m3!1d7894.387125702138!2d-74.53946080055441!3d-8.382613351766762!3m2!1i1024!2i768!4f13.1!2m1!1slavanderia+lavaespuma!5e0!3m2!1ses-419!2spe!4v1544321467808"
        style="border:0;" allowfullscreen></iframe>
</section>

<!-- WhatsApp fijo -->
<a href="https://api.whatsapp.com/send?phone=916270770&text=Hola%2C%20quiero%20información%20sobre%20sus%20servicios"
    target="_blank" class="whatsapp-btn">
    <img src="https://cdn-icons-png.flaticon.com/128/15707/15707820.png" alt="WhatsApp">
</a>

<!-- Footer -->
<footer class="font-small footer mt-5">
    <div class="container text-center text-md-left">
        <div class="row text-center text-md-left ">
            <div class="col-md-3 col-lg-3 col-12 mx-auto mt-3">
                <img src="" height="70" alt="">
                <p class="pt-2 resumen">Ofrecemos el servicio de lavado, secado, planchado o tratamiento de sus prendas, ropas, sábanas, cortinas, edredones y demás.</p>
            </div>
            <div class="col-md-2 col-lg-2 col-12 mx-auto mt-3">
                <h6 class="text-uppercase mb-4 titule_footer">Términos legales</h6>
                <p><a href="#" class="btn disabled">Términos y condiciones</a></p>
            </div>
            <div class="col-md-3 col-lg-2 col-12 mx-auto mt-3">
                <h6 class="text-uppercase mb-4 titule_footer">Opciones</h6>
                <p><a href="#!" class="btn disabled">Acerca de</a></p>
                <p><a href="#!" class="btn disabled">Misión y visión</a></p>
                <p><a href="#!" class="btn disabled">Inicia sesión</a></p>
                <p><a href="#!" class="btn disabled">Ayuda</a></p>
            </div>
            <div class="col-md-4 col-lg-3 mx-auto mt-3">
                <h6 class="text-uppercase mb-4 titule_footer">Contactos</h6>
                <p><i class="fas fa-map-marker-alt mr-3"></i>Jr. Elmer Faucett N°229 <br> A la altura del Colegio Comercio</p>
                <p><i class="fas fa-map-marker-alt mr-3"></i>Jr. Vargas Guerra N° 353 <br> A la Altura de Universidad Privada de Pucallpa, frente al canal 21</p>
                <p><i class="fas fa-map-marker-alt mr-3"></i>Jr. Huascar N°188 <br> Al costado del Colegio Ricardo Palma y el Market "Libertad</p>
                <p><i class="fas fa-mobile-alt mr-3"></i> Teléfono y Whatsapp: <br> +51 959 684 416</p>
            </div>
        </div>
        <hr>
        <div class="row d-flex align-items-center">
            <div class="col-md-7 col-lg-8">
                <p class="text-center text-md-left">© 2018 Copyright: <strong>LavaESPUMA S.R.L</strong> | Todos los derechos reservados</p>
            </div>
            <div class="col-md-5 col-lg-4 ml-lg-0">
                <div class="text-center text-md-right">
                    <ul class="list-unstyled list-inline">
                        <li class="list-inline-item"><a href="#" class="btn-floating btn-sm rgba-white-slight mx-1"><i class="fab fa-facebook"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="btn-floating btn-sm rgba-white-slight mx-1"><i class="fab fa-youtube"></i></a></li>
                        <li class="list-inline-item"><a href="#" class="btn-floating btn-sm rgba-white-slight mx-1"><i class="fab fa-instagram"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="assets/jquery/jquery.min.js"></script>
<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Modals -->
<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content p-4">
            <div class="modal-header border-0">
                <h5 class="modal-title">Iniciar sesión</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="php/iniciar_sesion.php" method="POST">
                    <div class="form-group">
                        <label>Correo electrónico</label>
                        <input type="email" class="form-control" name="correo" placeholder="Ingresa tu correo" required>
                    </div>
                    <div class="form-group">
                        <label>Contraseña</label>
                        <input type="password" class="form-control" name="contra" placeholder="Ingresa tu contraseña">
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Entrar</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content p-4">
            <div class="modal-header border-0">
                <h5 class="modal-title">Registrar usuario</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="php/registrar.php" method="POST">
                    <div class="form-group">
                        <label>Nombre completo</label>
                        <input type="text" class="form-control" name="nombre" placeholder="Ingresa tu nombre">
                    </div>
                    <div class="form-group">
                        <label>Correo electrónico</label>
                        <input type="email" class="form-control" name="correo" placeholder="Ingresa tu correo">
                    </div>
                    <div class="form-group">
                        <label>Telefono</label>
                        <input type="text" class="form-control" name="cel" placeholder="Ingresa numero de telefono">
                    </div>
                    <div class="form-group">
                        <label>Contraseña</label>
                        <input type="password" class="form-control" name="contra" placeholder="Crea una contraseña">
                    </div>
                    <button type="submit" class="btn btn-success btn-block">Registrar</button>
                </form>
            </div>
        </div>
    </div>
</div>





<!-- SweetAlert para pedir producto -->
<script>
    $(document).ready(function(){
        $('.pedir-btn').click(function(e){
            e.preventDefault();
            let nombre = $(this).data('nombre');
            let precio = $(this).data('precio');

            Swal.fire({
                title: `¿Deseas pagar ${nombre}?`,
                text: `El precio es S/. ${precio}`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, pagar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if(result.isConfirmed){
                    // Aquí podrías enviar a tu PHP para registrar el pedido
                    Swal.fire('¡Listo!', `Has pedido ${nombre} por S/. ${precio}`, 'success');
                }
            });
        });
    });
</script>

<!-- Alertas SweetAlert -->
<?php 
if(isset($_GET['msj'])){
    if($_GET['msj'] == "ok"){ ?>
        <script>Swal.fire({icon:"success",title:"Registrado",text:"¡Usted está registrado en el sistema!"});</script>
<?php } else { ?>
        <script>Swal.fire({icon:"error",title:"Oops!",text:"¡Usted no está registrado en el sistema!"});</script>
<?php }
}

if(isset($_GET['error'])){
    if($_GET['error'] == "user"){ ?>
        <script>Swal.fire({icon:"error",title:"Oops!",text:"¡Contraseña o Correo incorrectos!"});</script>
<?php }
}
?>

</body>
</html>
