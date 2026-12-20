<?php
include "db.php";
require "vendor/autoload.php";
$result=$conn->query ("select*from products");
$pdf=new TCPDF();
$pdf->AddPage();
$pdf->setFont("times","I","12");
$html='<table border="1" style="background-color:yellow;">
    <tr>
    <td>id</td>
    <td>plant_name</td>
    <td>botanical_name</td>
    
    <td>category</td>
    <td>selling_price</td>
    <td>available_quantity</td>
    <td>sunlight_requirement</td>
    <td>watering_frequency</td>
    <td>suppiler_email</td>
    <td>added_date</td>
    </tr>';
while($row=$result->fetch_assoc()){
    $html.='<tr>
    <td>'.$row ["id"].'</td>
    <td>'.$row ["plant_name"].'</td>
    <td>'.$row ["botanical_name"].'</td>
    <td>'.$row ["category"].'</td>
    <td>'.$row ["selling_price"].'</td>
    <td>'.$row ["available_quantity"].'</td>
    <td>'.$row ["sunlight_requirement"].'</td>
    <td>'.$row ["watering_frequency"].'</td>
    <td>'.$row ["suppiler_email"].'</td>
    <td>'.$row ["added_date"].'</td>
    </tr>';

}
$html.='</table>';
$pdf->writehtml($html,true,false,true,false,'');
$pdf->Output("plants.pdf");
?>