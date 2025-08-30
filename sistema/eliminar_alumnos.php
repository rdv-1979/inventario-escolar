<?php
    include '../bd/conectar.php';
    include './menu.php';

    if(isset($_REQUEST['id'])){
        $id = $_REQUEST['id'];

        $sql_buscar = mysqli_query($conexion, "SELECT * FROM alumnos WHERE id_alumno='$id'");

        while($datos = mysqli_fetch_array($sql_buscar)){
            $nombre = $datos['nombre_completo_a'];
            $curso = $datos['curso'];
            $orientacion = $datos['orientacion'];
        }

        if(isset($_POST['eliminar'])){
            $id = $_REQUEST['id'];

            $sql_borrar = mysqli_query($conexion, "DELETE FROM alumnos WHERE id_alumno='$id'");

            if($sql_borrar){ ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Perfecto!</strong> El alumno fue borrado con éxito.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php }else{ ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Error al borrar el alumno.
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
    <title>Eliminar - alumnos</title>
    <link rel="stylesheet" href="../css/estilo-lista-usuarios.css">
</head>
<body>
    <div class="container-md col-md-6">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <h2 class="form-label">Eliminar alumnos</h2>
            </div>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" 
                       value="<?php echo $nombre; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="curso" class="form-label">Curso actual</label>
                <input type="text" name="curso" id="curso" class="form-control" 
                       value="<?php echo $curso; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="orientacion" class="form-label">Orientación actual</label>
                <input type="text" name="orientacion" id="orientacion" class="form-control" 
                       value="<?php echo $orientacion; ?>" readonly>
            </div>
            <div class="mb-3 d-grid gap-3">
                <input type="submit" value="Eliminar" name="eliminar" class="form-control btn btn-primary"
                       onclick="return confirm('¿Desea eliminar este alumno del sistema?');">
                <a href="listar_alumnos.php" class="form-control btn btn-info">Salir</a>
            </div>
        </form>
    </div>
</body>
</html>