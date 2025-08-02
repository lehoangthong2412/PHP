<?php
// Khai báo biến toàn cục
$y = 1;

// Hàm sử dụng biến toàn cục
function myGlobal() {
    global $y;
    $y++;
    echo "Bien y co gia tri la " . $y;
}
myGlobal();

//ngoai ham
echo "<br> Bien y o ngoai ham la " . $y;
?>