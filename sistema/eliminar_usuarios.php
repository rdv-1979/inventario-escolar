<?php
    include '../bd/conectar.php';
    include './menu.php';

    if(isset($_REQUEST['id'])){
        $id = $_REQUEST['id'];

        $sql = mysqli_query($conexion, "SELECT * FROM usuarios WHERE id_usuario='$id'");

        while($datos = mysqli_fetch_array($sql)){
            $usuario = $datos['usuario'];
            $clave = $datos['clave'];
        }

        if(isset($_POST['eliminar'])){
            $id = $_REQUEST['id'];
            $sql_eliminar = mysqli_query($conexion, "DELETE FROM usuarios WHERE id_usuario='$id'");

            if($sql_eliminar){ ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Perfecto!</strong> El usuario fue borrado con éxito.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php }else{ ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Holy guacamole!</strong> Error al borrar el usuario.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php }
        }

    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar - usuario</title>
    <link rel="stylesheet" href="../css/estilo-lista-usuarios.css">
</head>
<body>
    <div class="container-md col-md-6">
        <form action="" method="post">
            <div class="mb-3">
                <h2 class="form-label">Eliminar - usuario</h2>
            </div>
            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input type="text" name="usuario" id="usuario" class="form-control"
                       value="<?php echo $usuario; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="clave" class="form-label">Clave</label>
                <input type="password" name="clave" id="clave" class="form-control"
                       value="<?php echo $clave; ?>" readonly>
            </div>
            <div class="mb-3 d-grid gap-3">
                <input type="submit" value="Eliminar" class="form-control btn btn-primary"
                       name="eliminar" onclick="return confirm('¿Desea eliminar este usuario?');">
                <a href="listar_usuarios.php" class="form-control btn btn-info">Salir</a>
            </div>
        </form>
    </div>
</body>
</html>