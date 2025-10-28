<?php
session_start();

// Si no hay sesión o no es administrador, redirige al index
if(!isset($_SESSION['user_sesion']) || $_SESSION['user_sesion']['cargo'] !== "administrador"){
    header("Location: index.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo</title>
    <link rel="shortcut icon" href="assets/images/logo/logo.ico" type="image/x-icon">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="icon" type="image/png" href="assets/img/icon/washing-machine-icon.png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <!-- MENU LATERAL -->
    <nav class="navbar bg-light fixed-top">
        <div class="container-fluid">
            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDark" aria-controls="offcanvasDark">
                ☰
            </button>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasDark" aria-labelledby="offcanvasDarkLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasDarkLabel">Menú Principal</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
        </div>
        <div class="offcanvas-body">
            <!-- nav-pills para que funcione como tabs -->
            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a class="nav-link text-white active" id="dashboard-tab" data-bs-toggle="tab" href="#dashboard">Menú Principal</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" id="empleados-tab" data-bs-toggle="tab" href="#empleados">Usuarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" id="productos-tab" data-bs-toggle="tab" href="#productos">productos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" id="servicios-tab" data-bs-toggle="tab" href="#servicios">Servicios</a>
                    <a href="php/cerrar_sesion.php" class="btn btn-danger">Cerrar sesión</a>
                    
                
            </ul>
        </div>
    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="content" style="margin-top: 70px;">
        <div class="tab-content">
            <!-- Menú Principal -->
            <div class="tab-pane fade show active" id="dashboard">
                <div class="letra_bien">
                    <h1>Bienvenido al Sistema</h1>
                </div>
                <div id="content-area" class="card p-3">
                    <form action="php/empleado_registro.php" method="POST">
                        <div>
                            <label for="nombre">Nombre </label>
                            <input type="text" id="nombre" name="nom" placeholder="Escribe su nombre aqui">
                        </div>
                        <div>
                            <label for="correo">Correo Electronico </label>
                            <input type="email" name="correo" id="correo" placeholder="Escribe su correo electronico">
                        </div>
                        <div>
                            <label for="pass">Telefono </label>
                            <input type="text" name="numero" id="num" placeholder="Escribe tu telefeno">
                        </div>
                        <div>
                            <label for="pass">Contraseña </label>
                            <input type="password" name="pass" id="pass" placeholder="Escribe su contraseña">
                        </div>
                        <div>
                            <label for="cargo">Cargo </label>
                            <select name="car" id="cargo">
                                <option>Seleccione un cargo</option>
                                <option value="cliente">cliente</option>
                                <option value="administrador">Administrador</option>
                                <option value="operarios">Operarios de lavandería</option>
                            </select>
                        </div>
                        <div> <button type="submit" class="btn btn-success mt-2">Registrar</button> </div>
                    </form>
                </div>
            </div>

            <!-- Empleados -->
           <div class="tab-pane fade" id="empleados">
                <h1>Sección Usuarios</h1>
                <iframe src="usuarios_registros.php" style="width:100%; height:500px; border:none;"></iframe>
            </div>
            <!-- Productos -->
            <div class="tab-pane fade" id="productos">
                <h1>Sección Productos</h1>
                <iframe src="productos_registros.php" style="width:100%; height:500px; border:none;"></iframe>
            </div>


            <!-- Servicios -->
            <div class="tab-pane fade" id="servicios">
                <h1>Sección Servicios</h1>
                <iframe src="servicios_registros.php" style="width:100%; height:500px; border:none;"></iframe>
            </div>

            <div class="tab-pane fade" id="productos">
                <h1>Sección Servicios</h1>
                <p>Aquí puedes ver todos tus servicios.</p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/dashboard/main.js"></script>


    <!-- SWEETALERT2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  <?php
    if(isset($_GET['msj'])){
        if($_GET['msj'] == 'ok'){
            echo "Swal.fire({
                icon: 'success',
                title: 'Empleado registrado',
                text: '¡Se registró correctamente!',
                confirmButtonText: 'Aceptar'
            });";
        } elseif($_GET['msj'] == 'existe'){
            echo "Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: '¡El correo ya está registrado!',
                confirmButtonText: 'Aceptar'
            });";
        } elseif($_GET['msj'] == 'error'){
            echo "Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo registrar el empleado.',
                confirmButtonText: 'Aceptar'
            });";
        }
    }
  ?>
</script>

</body>

</html>
