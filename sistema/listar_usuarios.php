<?php
    include '../bd/conectar.php';
    include './menu.php';

    $sql = mysqli_query($conexion, "SELECT * FROM usuarios WHERE usuario!='admin' and clave!='admin'");

    $resultado = mysqli_num_rows($sql);

    if($resultado > 0){ ?>
        <div class="table-responsive">
        <table id="tabla" class="table table-hover table-striped table-dark">
            <thead>
                <th>#</th>
                <th>Usuario</th>
                <th>Nombre</th>
                <th>Acciones</th>
            </thead>
            <tbody>
                <?php while($datos = mysqli_fetch_array($sql)){ ?>
                        <tr>
                            <td><?php echo $datos['id_usuario']; ?></td>
                            <td><?php echo $datos['usuario']; ?></td>
                            <td><?php echo $datos['nombre_completo']; ?></td>
                            <td>
                                <a href="modificar_usuarios.php?id=<?php echo $datos['id_usuario'];?>" class="btn btn-success">Modificar</a>
                                |
                                <a href="eliminar_usuarios.php?id=<?php echo $datos['id_usuario']; ?>" class="btn btn-danger">Eliminar</a>
                            </td>
                        </tr>
                <?php } ?>
        
    <?php }else{ ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Advertencia!</strong> No hay usuarios que mostrar!.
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
    <title>Lista de usuarios</title>
    <script src="../js/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="//cdn.datatables.net/2.3.3/css/dataTables.dataTables.min.css">
    <script src="//cdn.datatables.net/2.3.3/js/dataTables.min.js"></script>
    <link rel="stylesheet" href="../css/estilo-lista-usuarios.css">
</head>
<body>
    <script>
        let table = new DataTable('#tabla');
    </script>
</body>
</html>