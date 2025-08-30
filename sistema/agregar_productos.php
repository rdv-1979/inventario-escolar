<?php
    include '../bd/conectar.php';
    include './menu.php';

    if(isset($_POST['agregar'])){
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $imagen = $_FILES['imagen']['name'];
        $categoria = $_POST['categoria'];
        $cant_total = $_POST['cant_total'];
        $cant_disponible = $_POST['cant_disponible'];

        $sql_buscar = mysqli_query($conexion, "SELECT * FROM productos WHERE nombre='$nombre'
                                               AND descripcion='$descripcion'
                                               AND categoria='$categoria'");
        $resultado = mysqli_num_rows($sql_buscar);

        if($resultado > 0){ ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> El producto ya existe.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php }else{ 
                if($imagen == ''){
                    $ruta = 'imagenes/vacio.jpg';
                }else{
                    $tiempo = time();
                    $imagen_copia = $_FILES['imagen']['tmp_name'];
                    $ruta = 'uploads/'.$tiempo.$_FILES['imagen']['name'];
                    move_uploaded_file($imagen_copia, $ruta);
                }
                $sql_agregar = mysqli_query($conexion, "INSERT INTO productos(nombre, descripcion, imagen, categoria, cantidad_total, cantidad_disponible)
                                                        VALUES('$nombre', '$descripcion', '$ruta', '$categoria', '$cant_total', '$cant_disponible')");
                if($sql_agregar){ ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Perfecto!</strong> El producto se agregó correctamente.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                <?php }else{ ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> No se pudo agregar el producto.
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
    <title>Agregar - productos</title>
    <link rel="stylesheet" href="../css/estilo-lista-usuarios.css">
</head>
<body>
    <div class="container-md col-md-6">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <h2 class="form-label">Ingresar producto</h2>
            </div>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" name="descripcion" id="descripcion" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen</label>
                <input type="file" name="imagen" id="imagen" class="form-control">
            </div>
            <div class="mb-3">
                <label for="categoria" class="form-label">Categoría</label>
                <select name="categoria" id="categoria" class="form-control">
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
                       class="form-control" min="1" max="1000" required>
            </div>
            <div class="mb-3">
                <label for="cant_disponible" class="form-label">Cant. disponible</label>
                <input type="number" name="cant_disponible" id="cant_disponible" 
                       class="form-control" min="1" max="1000" required>
            </div>
            <div class="mb-3 d-grid gap-3">
                <input type="submit" value="Agregar" name="agregar" class="form-control btn btn-primary">
                <a href="listar_productos.php" class="form-control btn btn-info">Salir</a>
            </div>
        </form>
    </div>
</body>
</html>