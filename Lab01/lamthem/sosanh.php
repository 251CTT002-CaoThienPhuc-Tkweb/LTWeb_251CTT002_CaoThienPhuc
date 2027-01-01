 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>So sánh == và ===</title>
 </head>
 <body>
    <?php
    
    var_dump( 10=="10" ,10==="10"); echo "<br>";
    var_dump(true==1,true===1); echo "<br>";
    var_dump(false==0,false===0); echo "<br>";
    var_dump(null=="",null===""); echo "<br>";
    var_dump(0=="a",0==="a"); echo "<br>";
    var_dump(5==5.0,5===5.0); echo "<br>";
    ?>
    //Toán tử == chỉ cho so sánh đổi kiểu khi gặp 10 == "10" và true == 1 ,5 ==5.0
    //Toán tử ===  so sánh các kiểu khác thì trả về false  
    //===   nó dùng khi so sánh chính xác
 </body>
 </html>