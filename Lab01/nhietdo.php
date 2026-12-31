<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
 
<?php
$celsius=37;
$Fahrenheit=$celsius*9/5 +32;
$Kelvin =$celsius +273.15;
$f_Fahrenheit = number_format($Fahrenheit,2);
$k_Kelvin= number_format($Kelvin,2);
 echo "Nhiệt độ celsius  độ C là :" , $celsius,"<br>" ;
 echo " Nhiệt độ Fahrenheit độ F là :" , $f_Fahrenheit,"<br>";
 echo " Nhiệt độ Kelvin độ K là:" , $k_Kelvin,"<br>";
?>
</body>
</html>