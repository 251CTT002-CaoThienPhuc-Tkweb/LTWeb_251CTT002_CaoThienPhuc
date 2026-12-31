<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Măm tháng</title>
</head>
<body>
    <?php
    $nam=2003;
    $thang=2;
    $nhuan=false;
    if($nam % 400 ==0 || $nam % 4==0 && $nam % 0==0){
        $nhuan=true;
    }
    if($nhuan ==true){
        echo "Ngay nhuan trong thang 29";
    }else {
        echo "Ngay khong nhuan thang 28";
    }
    ?>
</body>
</html>