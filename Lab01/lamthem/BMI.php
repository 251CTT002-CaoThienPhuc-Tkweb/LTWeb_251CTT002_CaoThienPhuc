<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI</title>
</head>
<body>
    <?php
    $canNang=60;
    $chieuCao=1.7;
    $bmi=round($canNang/($chieuCao*$chieuCao),1);
    if($bmi <18.5){
        $loai="gầy";
    }
    else if($bmi < 25){
        $loai="bình thường";
    }
    else if($bmi <30){
        $loai="thừa cân";
    }
    else{
        $loai="béo phì";
    }
    echo " BMI: ". number_format($bmi,1) ."<br>";
    echo "loại: ". $loai ;
?>
</body>
</html>