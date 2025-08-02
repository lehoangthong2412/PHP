<?php
//khai bao bien
$name = "FPT Aptech";
$age = 20;

//in gia tri cac bien ra man hinh
echo "Ten toi la " . $name ;
print '<br> Tuoi cua toi la ' . $age;

echo "<br> Ten toi la  $name";
echo '<br> Tuoi cua toi la  $age';

//khai bao hang so
define("MY_NAME", "FPT");
const myname = "FPT";

echo "<br> Ten toi la " . MY_NAME;

echo "<br> ban dang o line so" . __LINE__ ;
echo "<br> ban dang o file " . __FILE__ ;

?>