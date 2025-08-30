<?php
    session_start();

    $usuario = $_SESSION['User'];
    $nombre = $_SESSION['Nombre'];

    if(!isset($_SESSION['User'])){
        header('Location: ../login.php');
        exit();
    }

    if(isset($_GET['valor'])){
        session_unset();
        session_destroy();
        header('Location: ../login.php');
        exit();
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="../js/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="//cdn.datatables.net/2.3.3/css/dataTables.dataTables.min.css">
    <script src="//cdn.datatables.net/2.3.3/js/dataTables.min.js"></script>
    <link rel="stylesheet" href="../css/estilo-lista-usuarios.css">
    <script src="../fontawesome/js/all.min.js"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <script>
        window.history.forward();
        function noBack() {
            window.history.forward();
        }
    </script>
</head>
<body onload="noBack();" onpageshow="if (event.persisted) noBack();" onunload="">


    <nav class="navbar navbar-expand-lg bg-body-tertiary">      
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <a class="navbar-brand" href="#">
                    <img src="./imagenes/logo.jpg" alt="Bootstrap" width="30" height="24">
                </a>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="menu.php">
                       <img src="./imagenes/home.png" alt="home">Home</a>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="./imagenes/user.png" alt="user"> Usuarios
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="listar_usuarios.php">
                        <img src="./imagenes/user-list.png" alt="user-list">  Listar usuarios</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="agregar_usuarios.php">
                        <img src="./imagenes/user-plus.png" alt="user-plus"> Agregar usuarios</a></li>
                </ul>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="./imagenes/products.png" alt="products">  Productos
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="listar_productos.php">
                        <img src="./imagenes/products-list.png" alt="products-list">  Listar productos</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="agregar_productos.php">
                        <img src="./imagenes/add-product.png" alt="add-product"> Agregar productos</a></li>
                </ul>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="./imagenes/students.png" alt="students">  Alumnos
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="listar_alumnos.php">
                        <img src="./imagenes/student-list.png" alt="student-list">  Listar alumnos</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="agregar_alumnos.php">
                        <img src="./imagenes/add.png" alt="student-add"> Agregar alumnos</a></li>
                </ul>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <img src="./imagenes/loan.png" alt="loan">  Prestamos
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="listar_prestamos.php">
                        <img src="./imagenes/loan-list.png" alt="loan-list">  Listar prestamos</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="agregar_prestamos.php">
                        <img src="./imagenes/loan-add.png" alt="loan-add"> Agregar prestamos</a></li>
                </ul>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <img src="./imagenes/report.png" alt="report">  Informes
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="informe_productos.php" target="_blank">
                        <img src="./imagenes/informe-productos.png" alt="informe-productos">  Informe de productos</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="informe_prestamos.php" target="_blank">
                        <img src="./imagenes/informe-prestamos.png" alt="informe-prestamos"> Informe de prestamos</a></li>
                </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="menu.php?valor=<?php echo $usuario?>"
                       onclick="return confirm('¿Desea salir del sistema?');">
                       <img src="./imagenes/exit.png" alt="exit">Salir</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>
    <div class="alert alert-success" role="alert">
        <h4 class="alert-heading">Bienvenido/a!</h4>
        <p>Sistema de inventario escolar.</p>
        <hr>
        <p class="mb-0">Manejo de Stock y prestamo/devolución.</p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>