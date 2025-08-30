<?php
    include '../bd/conectar.php';
    include './menu.php';

    if(isset($_POST['agregar'])){
        $nombre = $_POST['nombre'];
        $curso = $_POST['curso'];
        $orientacion = $_POST['orientacion'];

        $sql = mysqli_query($conexion, "SELECT * FROM alumnos WHERE nombre_completo_a='$nombre' AND
                                        curso='$curso' AND orientacion='$orientacion'");
        $resultado = mysqli_num_rows($sql);

        if($resultado > 0){ ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>Advertencia!</strong> El alumno ya existe en el sistema.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php } else {
            $sql_agregar = mysqli_query($conexion, "INSERT INTO alumnos(nombre_completo_a, curso, orientacion)
                                                    VALUES('$nombre', '$curso', '$orientacion')");
            if($sql_agregar){ ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Perfecto!</strong> El alumno fue agregado con éxito.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php }else{ ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> Error al ingresar el alumno.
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
    <title>Agregar - alumnos</title>
    <link rel="stylesheet" href="../css/estilo-lista-usuarios.css">
</head>
<body>
    <div class="container-md col-md-6">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <h2 class="form-label">Ingresar alumnos</h2>
            </div>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="curso" class="form-label">Curso</label>
                <select name="curso" id="curso" class="form-control">
                        <option value="11">1 primera</option>
                        <option value="12">1 segunda</option>
                        <option value="21">2 primera</option>
                        <option value="22">2 segunda</option>
                        <option value="31">3 primera</option>
                        <option value="32">3 segunda</option>
                        <option value="41">4 primera</option>
                        <option value="42">4 segunda</option>
                        <option value="51">5 primera</option>
                        <option value="52">5 segunda</option>
                        <option value="61">6 primera</option>
                        <option value="62">6 segunda</option>
                        <option value="71">7 primera</option>
                        <option value="72">7 segunda</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="orientacion" class="form-label">Orientación</label>
                <select name="orientacion" id="orientacion" class="form-control">
                    <option value="electromecanica">Electromecánica</option>
                    <option value="programación">Programación</option>
                </select>
            </div>
            <div class="mb-3 d-grid gap-3">
                <input type="submit" value="Agregar" name="agregar" class="form-control btn btn-primary">
                <a href="listar_alumnos.php" class="form-control btn btn-info">Salir</a>
            </div>
        </form>
    </div>
</body>
</html>