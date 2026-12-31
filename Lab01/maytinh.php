<?php
$soA =15;
$soB =5;
$phepToan ="*";

echo "<h2> Máy tính PHP đơn giản </h2>";
echo "<p>A = <strong> $soA </strong>; B = <strong>$soB</strong>; phép toán: <strong> $pheptoan</strong></p>";

if($phepToan == "+"){
    $ketQua = $soA +$soB;
    echo "<p>Kết quả: $soA + $soB = <strong>$ketQua</strong></p>";
}else if ($phepToan =="-"){
    $ketQua=$soA-$soB;
    echo "<p>Kết quả: $soA - $soB = <strong>$ketQua</strong></p>";
}else if($phepToan == "*"){
    $ketQua = $soA * $soB;
    echo "<p>Ket quả: $soA * $soB = <strong>$ketQua</strong></p>";
}else if($phepToan == "/") {
    if($soB == 0){
        echo "<p style='color:red'> Lỗi:Không thể chia cho 0.</p>";
    }else {
    $ketQua=$soA / $soB;
    echo "<p>Kết quả: $soA / $soB  = <strong>$ketQua<strong></p>";
}
}else {
    echo "<p> Phép tính không hợp lệ";
}
?>
