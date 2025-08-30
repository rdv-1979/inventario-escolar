<?php
    include '../bd/conectar.php';
    include './menu.php';

    $sql_productos = mysqli_query($conexion, "SELECT * FROM productos");
    $sql_usuarios = mysqli_query($conexion, "SELECT * FROM usuarios");
    $sql_alumnos = mysqli_query($conexion, "SELECT * FROM alumnos");

    if(isset($_POST['prestar'])){
        $producto = $_POST['productos'];
        $usuario = $_POST['usuarios'];
        $alumno = $_POST['alumnos'];
        $cantidad = $_POST['cantidad'];

        $sql_hacer_prestamo = mysqli_query($conexion, "INSERT INTO prestamos(id_producto, id_alumno, id_docente, 
                                                                             fecha_solicitud, cantidad, estado)
                                                       VALUES('$producto', '$alumno', '$usuario', NOW(), '$cantidad', 'prestado')");
        if($sql_hacer_prestamo){ ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Perfecto!</strong> El prestamo se realizó con éxito.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php }else{ ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> Error al realizar el prestamo.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php }

    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar - productos</title>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
</head>
<body>
    <div class="container-md col-md-6">
        <form action="" method="post">
            <div class="mb-3">
                <h2 class="form-label">Realizar prestamo</h2>
            </div>
            <div class="mb-3">
                <label class="form-label">Productos</label>
                <select name="productos" id="productos" class="form-control">
                    <?php while($datos = mysqli_fetch_array($sql_productos)){ ?>
                        <option value="<?php echo $datos['id_producto']; ?>" class="form-control">
                            <?php echo $datos['nombre']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Usuarios</label>
                <select name="usuarios" id="usuarios" class="form-control">
                    <?php while($datos = mysqli_fetch_array($sql_usuarios)){ ?>
                        <option value="<?php echo $datos['id_usuario']; ?>" class="form-control">
                            <?php echo $datos['nombre_completo']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Alumnos</label>
                <select name="alumnos" id="alumnos" class="form-control">
                    <?php while($datos = mysqli_fetch_array($sql_alumnos)){ ?>
                        <option value="<?php echo $datos['id_alumno']; ?>" class="form-control">
                            <?php echo $datos['nombre_completo_a']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <select name="cantidad" id="cantidad" class="form-control" required>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                    <option value="7">7</option>
                    <option value="8">8</option>
                    <option value="9">9</option>
                    <option value="10">10</option>
                </select>
            </div>
            <div class="mb-3 d-grid gap-3">
                <input type="submit" value="Prestar" name="prestar" class="btn btn-primary form-control">
                <a href="menu.php" class="form-control btn btn-success">salir</a>
            </div>
        </form>
    </div>
    <script>
        $(document).ready(() => {
            var producto = $('#productos').select2();
             console.log(producto);
            var usuario = $('#usuarios').select2();
            console.log(usuario);
            var alumno = $('#alumnos').select2();
            console.log(alumno);
        });
    </script>         
</body>
</html>