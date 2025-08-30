<?php
    include '../bd/conectar.php';
    include './menu.php';

    $sql = mysqli_query($conexion, "SELECT * FROM prestamos p INNER JOIN productos s ON p.id_producto=s.id_producto
                                                              INNER JOIN alumnos a ON p.id_alumno=a.id_alumno
                                                              INNER JOIN usuarios u ON p.id_docente=u.id_usuario");

    $resultado = mysqli_num_rows($sql);

    if($resultado > 0){ ?>
        <div class="table-responsive">
        <table id="tabla" class="table table-striped table-hover table-dark">
            <thead>
                <th>#</th>
                <th>Producto</th>
                <th>Alumno</th>
                <th>Docente</th>
                <th>F. solicitud</th>
                <th>F. devolución</th>           
                <th>Cantidad</th>
                <th>Descripción producto</th>
                <th>Descripción devolución</th>
                <th>Estado</th>
                <th>Acciones</th>
            </thead>
            <tbody>
                <?php while($datos = mysqli_fetch_array($sql)){ ?>
                        <tr>
                            <td><?php echo $datos['id_prestamo']; ?></td>
                            <td><?php echo $datos['nombre']; ?></td>
                            <td><?php echo $datos['nombre_completo_a']; ?></td>
                            <td><?php echo $datos['nombre_completo']; ?></td>
                            <td><?php echo $datos['fecha_solicitud']; ?></td>
                            <td><?php echo $datos['fecha_devolucion']; ?></td>
                            <td><?php echo $datos['cantidad']; ?></td>
                            <td><?php echo $datos['descripcion']; ?></td>
                            <td><?php echo $datos['descripcion_p']; ?></td>
                            <td><?php echo $datos['estado']; ?></td>
                            <td>
                                <?php if($datos['estado'] == 'prestado'){ ?>
                                        <a href="devolucion_prestamo.php?id=<?php echo $datos['id_prestamo']; ?>" 
                                           class="form-control btn btn-primary">Devolución</a>
                                <?php } else { ?>
                                        <span class="badge text-bg-success">Listo</span>
                                <?php } ?>
                            </td>
                        </tr>
                <?php } ?>
    <?php }else{ ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Advertencia!</strong> No hay prestamos que mostrar.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php } ?>
    </tbody>
    </table>
</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar prestamos</title>
</head>
<body>
    <script>
        let table = new DataTable('#tabla');
    </script>
</body>
</html>