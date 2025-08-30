<?php
    include '../bd/conectar.php';
    include './menu.php';

    if(isset($_REQUEST['id'])){
        $id = $_REQUEST['id'];

        $sql_buscar = mysqli_query($conexion, "SELECT * FROM productos WHERE id_producto='$id'");

        while($datos = mysqli_fetch_array($sql_buscar)){
            $nombre = $datos['nombre'];
            $descripcion = $datos['descripcion'];
            $imagen = $datos['imagen'];
            $categoria = $datos['categoria'];
            $cant_total = $datos['cantidad_total'];
            $cant_disponible = $datos['cantidad_disponible'];
        }
    }

    if(isset($_POST['eliminar'])){
        $id = $_REQUEST['id'];
        $sql_borrar = mysqli_query($conexion, "DELETE FROM productos WHERE id_producto='$id'");

        if($sql_borrar){ ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Perfecto!</strong> El producto fue borrado con éxito.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
        <?php }else{ ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Error al borrar el producto.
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
    <title>Eliminar - producto</title>
    <link rel="stylesheet" href="../css/estilo-lista-usuarios.css">
</head>
<body>
    <div class="container-md col-md-6">
        <form action="" method="post">
            <div class="mb-3">
                <h2 class="form-label">Eliminar - producto</h2>
            </div>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" 
                       value="<?php echo $nombre; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" name="descripcion" id="descripcion" class="form-control" 
                       value="<?php echo $descripcion; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen</label>
                <img src="<?php echo $imagen; ?>" alt="imagen" class="form-control">
            </div>
            <div class="mb-3">
                <label for="categoria" class="form-label">Categoría</label>
                <input type="text" name="categoria" id="categoria" class="form-control" 
                       value="<?php echo $categoria; ?>"readonly>
            </div>
            <div class="mb-3">
                <label for="cant_total" class="form-label">Cant. total</label>
                <input type="number" name="cant_total" id="cant_total" 
                       class="form-control" value="<?php echo $cant_total; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="cant_disponible" class="form-label">Cant. disponible</label>
                <input type="number" name="cant_disponible" id="cant_disponible" 
                       class="form-control" value="<?php echo $cant_disponible; ?>" readonly>
            </div>
            <div class="mb-3 d-grid gap-3">
                <input type="submit" value="Eliminar" class="form-control btn btn-primary"
                       name="eliminar" onclick="return confirm('¿Desea eliminar este producto?');">
                <a href="listar_productos.php" class="form-control btn btn-info">Salir</a>
            </div>
        </form>
    </div>
</body>
</html>