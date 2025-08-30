<?php
    require('../fpdf/fpdf.php');

    $pdf = new FPDF();
    $pdf->AddPage();

    $pdf->SetFont('Arial','B',8);
    $pdf->Image('imagenes/logo.jpg',10,12,30,0,'');
    $fecha = date(':i:s');

    $fecha_actual = "Hoy ".date('d')." de ".date('m').utf8_decode(" del año ").date('Y');
    $hora_actual = date('H')-5;
  
    $pdf->Cell(100,20);
    $pdf->Cell(130,20,$fecha_actual.' '.$hora_actual.''.$fecha,0,1,'C');

    $pdf->SetFont('Arial','I',16);

    $pdf->Cell(55,10);
    $pdf->Cell(75,10,utf8_decode('Informe: Productos!"'),1,1,'C');
        
    $pdf->Cell(55,10,"",0,1);
    $pdf->SetFont('Arial','B',6);
    $pdf->SetDrawColor(0,80,180);
    $pdf->SetFillColor(250,34,102);
    $pdf->SetTextColor(45,23,89);
    $pdf->Cell(10,10,"#",1,0,'C',True);
    $pdf->Cell(30,10,"Producto",1,0,'C',True);
    $pdf->Cell(30,10,utf8_decode("Alumno"),1,0,'C',True);
    $pdf->Cell(35,10,"Docente",1,0,'C',True);
    $pdf->Cell(20,10,utf8_decode("F. sol."),1,0,'C',True);
    $pdf->Cell(20,10,utf8_decode("F. dev."),1,0,'C',True);
    $pdf->Cell(10,10,utf8_decode("Cant."),1,0,'C',True);
    $pdf->Cell(10,10,utf8_decode("Img.."),1,0,'C',True);
    $pdf->Cell(20,10,utf8_decode("D. Pres."),1,0,'C',True);
    $pdf->Cell(10,10,utf8_decode("Estado"),1,1,'C',True);
    

    include('../bd/conectar.php');
    
    $sql = mysqli_query($conexion, "SELECT * FROM prestamos p INNER JOIN productos s ON p.id_producto=s.id_producto
                                                              INNER JOIN alumnos a ON p.id_alumno=a.id_alumno
                                                              INNER JOIN usuarios u ON p.id_docente=u.id_usuario");
    
    while($datos = mysqli_fetch_array($sql)){
        $pdf->Cell(10,10,$datos['id_prestamo'],1,0,'C');
        $pdf->Cell(30,10,utf8_decode($datos['nombre']),1,0,'C');
        $pdf->Cell(30,10,utf8_decode($datos['nombre_completo_a']),1,0,'C');
        $pdf->Cell(35,10,utf8_decode($datos['nombre_completo']),1,0,'C');
        $pdf->Cell(20,10,$datos['fecha_solicitud'],1,0,'C');
        $pdf->Cell(20,10,$datos['fecha_devolucion'],1,0,'C');
        $pdf->Cell(10,10,$datos['cantidad'],1,0,'C');
        $imagen = $datos['imagen'];
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->Cell(10,10,'',1,0);
        $pdf->Image($imagen, $x+1, $y+1, 8, 8);
        $pdf->Cell(20,10,utf8_decode($datos['descripcion_p']),1,0,'C');
        $pdf->Cell(10,10,$datos['estado'],1,1,'C');
    }

    $pdf->Output();
?>