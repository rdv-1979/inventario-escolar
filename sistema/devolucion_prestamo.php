<?php
    include '../bd/conectar.php';
    include './menu.php';

    if(isset($_REQUEST['id'])){
        $id = $_REQUEST['id'];

        $sql_buscar = mysqli_query($conexion, "SELECT * FROM prestamos p INNER JOIN productos s ON p.id_producto=s.id_producto
                                                              INNER JOIN alumnos a ON p.id_alumno=a.id_alumno
                                                              INNER JOIN usuarios u ON p.id_docente=u.id_usuario
                                                              WHERE p.id_prestamo='$id'");
        while($datos = mysqli_fetch_array($sql_buscar)){
            $producto = $datos['nombre']; 
            $alumno = $datos['nombre_completo_a']; 
            $docente = $datos['nombre_completo']; 
            $f_sol= $datos['fecha_solicitud']; 
            $cantidad = $datos['cantidad'];  
        }

        if(isset($_POST['devolucion'])){
            $id = $_REQUEST['id'];
            $f_dev = $_POST['f_dev'];
            $descripcion = $_POST['descripcion'];

            $sql_devolver = mysqli_query($conexion, "UPDATE prestamos SET fecha_devolucion='$f_dev',
                                                                          descripcion_p='$descripcion',
                                                                          estado='devuelto'
                                                     WHERE id_prestamo='$id'");
             if($sql_devolver){ ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Perfecto!</strong> La devolución se realizó con éxito.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php }else{ ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Error al realizar la devolución.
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
    <title>Devolución - prestamo</title>
</head>
<body>
    <div class="container-md col-md-6">
        <form action="" method="post">
            <div class="mb-3">
                <h2 class="form-control">Devolución</h2>
            </div>
            <div class="mb-3">
                <label for="producto" class="form-label">Producto</label>
                <input type="text" name="producto" id="producto" class="form-control" 
                       value="<?php echo $producto; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="alumno" class="form-label">Alumno</label>
                <input type="text" name="alumno" id="alumno" class="form-control" 
                       value="<?php echo $alumno; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="docente" class="form-label">Docente</label>
                <input type="text" name="docente" id="docente" class="form-control" 
                       value="<?php echo $docente; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="f_sol" class="form-label">F. solicitud</label>
                <input type="text" name="f_sol" id="f_sol" class="form-control" 
                       value="<?php echo $f_sol; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="f_dev" class="form-label">F. devolución</label>
                <input type="date" name="f_dev" id="f_dev" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="cantidad" class="form-label">Cantidad</label>
                <input type="text" name="cantidad" id="cantidad" class="form-control" 
                       value="<?php echo $cantidad; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" name="descripcion" id="descripcion" class="form-control" required>
            </div>
            <div class="mb-3 d-grid gap-3">
                <input type="submit" class="form-control btn btn-success" value="Devolución" name="devolucion">
                <a href="listar_prestamos.php" class="form-control btn btn-primary">Salir</a>
            </div>
        </form>
    </div>
</body>
</html>