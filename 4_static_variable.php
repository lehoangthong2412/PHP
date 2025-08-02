<?php
// Khai báo hàm
function myFunction() {
    // Khai báo biến tĩnh (static variable)
    static $staticVar = 10;
    //khai bao bien thuong
    $normalVar = 10;
    
    $normalVar++;
    $staticVar++;

    echo "<br> normalVar is $normalVar";
    echo "<br> staticVar is $staticVar";
}
//goi ham
myFunction();
myFunction();
myFunction();
?>
