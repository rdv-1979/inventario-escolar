<?php
    include '../bd/conectar.php';
    include './menu.php';

    if(isset($_REQUEST['id'])){
        $id = $_REQUEST['id'];

        $sql_buscar = mysqli_query($conexion, "SELECT * FROM productos WHERE id_producto='$id'");

        while($datos = mysqli_fetch_array($sql_buscar)){
            $nombre = $datos['nombre'];
            $descripcion = $datos['descripcion'];
            $imagen1 = $datos['imagen'];
            $categoria = $datos['categoria'];
            $cant_total = $datos['cantidad_total'];
            $cant_disponible = $datos['cantidad_disponible'];
        }

        if(isset($_POST['modificar'])){
            $id = $_REQUEST['id'];
            $nombre = $_POST['nombre'];
            $descripcion = $_POST['descripcion'];
            $imagen = $_FILES['imagen']['name'];
            $categoria = $_POST['categoria'];
            $cant_total = $_POST['cant_total'];
            $cant_disponible = $_POST['cant_disponible'];

            if($imagen == ''){
                $ruta = $imagen1;
            }else{
                $tiempo = time();
                $imagen_copia = $_FILES['imagen']['tmp_name'];
                $ruta = 'uploads/'.$tiempo.$_FILES['imagen']['name'];
                move_uploaded_file($imagen_copia, $ruta);
            }

            $sql_modificar = mysqli_query($conexion, "UPDATE productos SET nombre='$nombre',
                                                                        descripcion='$descripcion',
                                                                        imagen='$ruta',
                                                                        categoria='$categoria',
                                                                        cantidad_total='$cant_total',
                                                                        cantidad_disponible='$cant_disponible'
                                                        WHERE id_producto='$id'");

            if($sql_modificar){ ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Perfecto!</strong> El producto fue modificado con éxito.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
            <?php }else{ ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong> Error al modificar el producto.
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
    <title>Modificar - productos</title>
    <link rel="stylesheet" href="../css/estilo-lista-usuarios.css">
</head>
<body>
    <div class="container-md col-md-6">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <h2 class="form-label">Modificar producto</h2>
            </div>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" 
                       value="<?php echo $nombre; ?>" required>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" name="descripcion" id="descripcion" class="form-control" 
                       value="<?php echo $descripcion; ?>" required>
            </div>
            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen</label>
                <img src="<?php echo $imagen1; ?>" alt="imagen" class="form-control">
            </div>
            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen</label>
                <input type="file" name="imagen" id="imagen" class="form-control">
            </div>
            <div class="mb-3">
                <label for="categoria" class="form-label">Categoría</label>
                <select name="categoria" id="categoria" class="form-control" required>
                        <option value="laboratorio">laboratorio</option>
                        <option value="pañol">pañol</option>
                        <option value="cocina">cocina</option>
                        <option value="aula">aula</option>
                        <option value="biblioteca">biblioteca</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="cant_total" class="form-label">Cant. total</label>
                <input type="number" name="cant_total" id="cant_total" 
                       class="form-control" min="1" max="1000" 
                       value="<?php echo $cant_total; ?>" required>
            </div>
            <div class="mb-3">
                <label for="cant_disponible" class="form-label">Cant. disponible</label>
                <input type="number" name="cant_disponible" id="cant_disponible" 
                       class="form-control" min="1" max="1000" 
                       value="<?php echo $cant_disponible; ?>" required>
            </div>
            <div class="mb-3 d-grid gap-3">
                <input type="submit" value="Modificar" name="modificar" class="form-control btn btn-primary">
                <a href="listar_productos.php" class="form-control btn btn-info">Salir</a>
            </div>
        </form>
    </div>
</body>
</html>