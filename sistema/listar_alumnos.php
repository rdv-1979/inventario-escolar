<?php
    include '../bd/conectar.php';
    include './menu.php';

    $sql_alumnos = mysqli_query($conexion, "SELECT * FROM alumnos");

    $resultado = mysqli_num_rows($sql_alumnos);

    if($resultado > 0){ ?>
        <div class="table-responsive">
        <table id="tabla" class="table table-striped table-hover table-dark">
            <thead>
                <th>#</th>
                <th>Nombre</th>
                <th>Curso</th>
                <th>Orinetación</th>
                <th>Acciones</th>
            </thead>
            <tbody>
                <?php while($datos = mysqli_fetch_array($sql_alumnos)){ ?>
                    <tr>
                        <td><?php echo $datos['id_alumno']; ?></td>
                        <td><?php echo $datos['nombre_completo_a']; ?></td>
                        <td><?php echo $datos['curso']; ?></td>
                        <td><?php echo $datos['orientacion']; ?></td>
                        <td>
                            <a href="modificar_alumnos.php?id=<?php echo $datos['id_alumno']; ?>" 
                               class="btn btn-success">Modificar</a>
                            |
                            <a href="eliminar_alumnos.php?id=<?php echo $datos['id_alumno']; ?>" 
                               class="btn btn-danger">Eliminar</a>
                        </td>
                    </tr>
                <?php } ?>
    <?php }else{ ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Advertencia!</strong> No hay alumnos en el sistema.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php }

?>
</tbody>
</table>
</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar alumnos</title>
</head>
<body>
    <script>
        let table = new DataTable('#tabla');
    </script>
</body>
</html>