<?php
    session_start();
    include './bd/conectar.php';
    

    if(isset($_POST['login'])){
        $usuario = $_POST['usuario'];
        $clave = $_POST['clave'];

        $sql = mysqli_query($conexion, "SELECT * FROM usuarios WHERE usuario='$usuario' AND clave='$clave'");

        $resultado = mysqli_num_rows($sql);

        if($resultado > 0){

            while($datos = mysqli_fetch_array($sql)){
                $nombre = $datos['nombre_completo'];
            }

            $_SESSION['User'] = $usuario;
            $_SESSION['Nombre'] = $nombre;
            header('Location: ./sistema/menu.php');

        }else{ ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Error!</strong> El usuario o contraseña son incorrectas!.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
       <?php } } ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - inventario escolar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="./css/estilo-login.css">
</head>
<body>
    <div class="container-md col-md-6">
        <form action="" method="post">
            <div class="mb-3">
                <h2>Login - inventario</h2>
            </div>
            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input type="text" name="usuario" id="usuario" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="clave" class="form-label">Clave</label>
                <input type="password" name="clave" id="clave" class="form-control" required>
            </div>
            <div class="mb-3 d-grid gap-2">
                <input type="submit" value="Login" name="login" class="form-control btn btn-primary">
                <a href="register.php" class="btn btn-secondary form-control">Sin cuenta? | Registrar</a>
            </div>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>