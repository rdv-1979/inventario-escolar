<?php
    include '../bd/conectar.php';
    include './menu.php';

    if(isset($_REQUEST['id'])){

        $id = $_REQUEST['id'];
        $sql = mysqli_query($conexion, "SELECT * FROM usuarios WHERE id_usuario='$id'");
    
        while($datos = mysqli_fetch_array($sql)){
            $clave = $datos['clave'];
        }
        
        if(isset($_POST['modificar'])){
            $id = $_REQUEST['id'];
            $clave_nueva = $_POST['clave'];

            $sql = mysqli_query($conexion, "UPDATE usuarios SET clave='$clave_nueva'
                                            WHERE id_usuario='$id'");
            if($sql){ ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Perfecto!</strong> La clave se modificó con éxito.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php }else{ ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> La clave no pudo ser modificada.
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
    <title>Modificar - usuarios</title>
</head>
<body>
    <div class="container-md col-md-6">
        <form action="" method="post">
            <div class="mb-3">
                <h2 class="form-label">Modificar - password</h2>
            </div>
            <div class="mb-3">
                <label for="clave" class="form-label">Clave</label>
                <input type="password" name="clave" id="clave" class="form-control"
                       value="<?php echo $clave; ?>" required>
            </div>
            <div class="mb-3 d-grid gap-3">
                <input type="submit" value="Modificar" class="form-control btn btn-primary"
                       name="modificar" onclick="return confirm('¿Desea cambiar la contraseña?');">
                <a href="listar_usuarios.php" class="form-control btn btn-info">Salir</a>
            </div>
        </form>
    </div>
</body>
</html>