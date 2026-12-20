<?php
include "db.php";
header("Content-type:text/csv");
header("Content-disposition:attachment;filename=plants.csv");
$output=fopen("php://output","w");
fputcsv($output,array("id","plant_name","botanical_name","category","selling_price","available_quantity","sunlight_requirements","watering_frequency","suppiler_email","added_date"));
$result = $conn->query("select*from plants");
while($row=$result->fetch_assoc()){
    fputcsv($output,$row);
}
?>