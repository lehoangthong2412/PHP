<?php
// Khai báo hàm
function myLocal() {
    // Khai báo biến cục bộ (local variable)
    $x = 5;
    echo "bien x co gia tri la $x";
}
// Gọi hàm
myLocal();

//in bien x o ngoai ham --> error
echo "<br> bien x o ngoai ham la $x";
?>