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
    $pdf->SetFont('Arial','B',8);
    $pdf->SetDrawColor(0,80,180);
    $pdf->SetFillColor(250,34,102);
    $pdf->SetTextColor(45,23,89);
    $pdf->Cell(10,10,"ID",1,0,'C',True);
    $pdf->Cell(40,10,"Nombre",1,0,'C',True);
    $pdf->Cell(40,10,utf8_decode("Descripción"),1,0,'C',True);
    $pdf->Cell(20,10,"imagen",1,0,'C',True);
    $pdf->Cell(30,10,utf8_decode("Categoría"),1,0,'C',True);
    $pdf->Cell(15,10,"Total",1,0,'C',True);
    $pdf->Cell(20,10,"Disponible",1,1,'C',True);

    include('../bd/conectar.php');
    
    $sql = mysqli_query($conexion, "SELECT * FROM productos");
    
    $totalcompra=0;

    
    while($datos = mysqli_fetch_array($sql)){
        $pdf->Cell(10,10,$datos['id_producto'],1,0,'C');
        $pdf->Cell(40,10,$datos['nombre'],1,0,'C');
        $pdf->Cell(40,10,$datos['descripcion'],1,0,'C');
        $imagen = $datos['imagen'];
        $x = $pdf->GetX();
        $y = $pdf->GetY();
        $pdf->Cell(20,10,'',1,0);
        $pdf->Image($imagen, $x+5, $y+1, 8, 8);
        $pdf->Cell(30,10,utf8_decode($datos['categoria']),1,0,'C');
        $pdf->Cell(15,10,$datos['cantidad_total'],1,0,'C');
        $pdf->Cell(20,10,$datos['cantidad_disponible'],1,1,'C');
    }

    $pdf->Output();
?>