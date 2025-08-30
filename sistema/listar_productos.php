<?php
    include '../bd/conectar.php';
    include './menu.php';

    $sql = mysqli_query($conexion, "SELECT * FROM productos");

    $resultado = mysqli_num_rows($sql);

    if($resultado <= 0){ ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Advertencia!</strong> No hay productos para mostrar.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php }else{ ?>
            <div class="table-responsive">
                <table id="tabla" class="table table-hover table-striped table-dark">
                    <thead>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Imagen</th>
                        <th>Categoría</th>
                        <th>Cantidad total</th>
                        <th>Cantidad disponible</th>
                        <th>Acciones</th>
                    </thead>
                    <tbody>
                    <?php while($datos = mysqli_fetch_array($sql)){ ?>
                            <tr>
                                <td><?php echo $datos['id_producto']; ?></td>
                                <td><?php echo $datos['nombre']; ?></td>
                                <td><?php echo $datos['descripcion']; ?></td>
                                <td><img src="<?php echo $datos['imagen']; ?>" alt="imagen" width="50px;" height="50px;"></td>
                                <td><?php echo $datos['categoria']; ?></td>
                                <td><?php echo $datos['cantidad_total']; ?></td>
                                <td><?php echo $datos['cantidad_disponible']; ?></td>
                                <td>
                                    <a href="modificar_productos.php?id=<?php echo $datos['id_producto']; ?>"
                                       class="btn btn-primary">Modificar</a>
                                    |
                                    <a href="eliminar_productos.php?id=<?php echo $datos['id_producto']; ?>"
                                       class="btn btn-danger">Eliminar</a>
                                </td>
                            </tr>
                    <?php } ?>
    <?php } ?>
</tbody>
</table>
</div>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar - productos</title>
</head>
<body>
    <script>
        let table = new DataTable('#tabla');
    </script>
</body>
</html>