<?php 
    include '../bd/conectar.php';
    include './menu.php';

    if(isset($_POST['agregar'])){
        $nuevo_usuario = $_POST['usuario'];
        $nueva_clave = $_POST['clave'];
        $nuevo_nombre = $_POST['nombre'];

        $sql_buscar = mysqli_query($conexion, "SELECT * FROM usuarios WHERE usuario='$nuevo_usuario'
                                               AND clave='$nueva_clave'");
        $resultado = mysqli_num_rows($sql_buscar);

        if($resultado > 0){ ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Advertencia!</strong> El usuario ingresado ya existe!.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php }else{
                $sql_insertar = mysqli_query($conexion, "INSERT INTO usuarios(usuario, clave, nombre_completo)
                                                         VALUES('$nuevo_usuario', '$nueva_clave', '$nuevo_nombre')");
                if($sql_insertar){ ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Perfecto!</strong> El usuario fue cargado con éxito!.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php }else{ ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong> No se pudo realizar la operación!.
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
    <title>Agregar usuario</title>
    <link rel="stylesheet" href="../css/estilo-lista-usuarios.css">
</head>
<body>
    <div class="container-md col-md-6">
        <form action="" method="post">
            <div class="mb-3">
                <h2>Ingresar usuario</h2>
            </div>
            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input type="text" name="usuario" id="usuario" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="clave" class="form-label">Clave</label>
                <input type="password" name="clave" id="clave" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre completo</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
            </div>
            <div class="mb3 d-grid gap-2">
                <input type="submit" value="Agregar" name="agregar" class="form-control btn btn-success">
                <a href="listar_usuarios.php" class="form-control btn btn-info">Salir</a>
            </div>
        </form>
    </div>
</body>
</html>