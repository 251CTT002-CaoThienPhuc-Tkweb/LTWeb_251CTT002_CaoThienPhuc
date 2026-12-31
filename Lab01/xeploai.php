<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xếp loại học lực</title>
</head>
<body>
    <?php
        $diemTB=-1;
        if( $diemTB < 0 || $diemTB >10){
            echo "Ngoài điểm [0,10]  Lỗi không hợp lệ";
        }
        else if($diemTB >9){
            echo "Xuất sắc";
        }else if($diemTB > 8){
            echo "Giỏi";

        }else if($diemTB >6.5){
            echo "Khá";
        }else if($diemTB >5){
            echo "Trung Bình";
        }
        else {
            echo " Chưa đạt";
        }
    
?>
</body>
</html>