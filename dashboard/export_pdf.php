<?php
require_once('../tcpdf/tcpdf.php');
require "../config/db.php";

$type=$_GET['type'];
$id=(int)$_GET['id'];

$pdf=new TCPDF();
$pdf->AddPage();

if($type=="nurse"){
$q=$conn->query("SELECT * FROM nurses WHERE id=$id");
$data=$q->fetch_assoc();
$html="<h2>Nurse Detail</h2>
Name: ".$data['name']."<br>
Mobile: ".$data['mobile']."<br>
Degree: ".$data['degree']."<br>
Experience: ".$data['experience']." yrs<br>
Specialization: ".$data['specialization']."<br>
Location: ".$data['location']."";
}

$pdf->writeHTML($html);
$pdf->Output();
?>