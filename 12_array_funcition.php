<?php
//khai bao 1 array
$studentList = ["Nguyen Van A", "Nguyen Van B", "Nguyen Van C"];

//array_push: them phan tu vao cuoi mang
array_push($studentList, "Nguyen Van D");
print_r($studentList);
echo "<br>";

//them phan tu vao dau mang array_unshift
array_unshift($studentList, "Nguyen Van E");
echo "<br> After adding to the beginning:<br>";
print_r($studentList);
echo "<br>";

//array_pop: xoa phan tu cuoi mang
array_pop($studentList);
echo "<br> After removing the last element:<br>";
print_r($studentList);
echo "<br>";

//array_shift: xoa phan tu dau mang
array_shift($studentList);
echo "<br> After removing the first element:<br>";
print_r($studentList);
echo "<br>";

//array_splice: xoa phan tu bat ky trong mang
array_splice($studentList, 1, 1); // xoa phan tu o vi tri 1
echo "<br> After removing the element at index 1:<br>";
print_r($studentList);
echo "<br>";

$studentList = ["Nguyen Van A", "Nguyen Van B", "Nguyen Van C", "Nguyen Van D", "Nguyen Van E"];
//array_slice: lay mot phan cua mang
$slicedArray = array_slice($studentList, 1, 3); // lay 3 phan tu bat dau tu vi tri 1
echo "<br> Original array:<br>";
print_r($studentList);
echo "<br> Sliced array (from index 1, length 3):<br>";
print_r($slicedArray);
echo "<br>";

//them 1 phan tu vao cuoi mang 
$studentList[] = "Nguyen Van F";
echo "<br> After adding 'Nguyen Van F' to the end:<br>";
print_r($studentList);
echo "<br>";

//them phan tu vao vi tri bat ky trong mang 
array_splice($studentList, 2, 0, "Nguyen Van G");
echo "<br> After adding 'Nguyen Van G' at index 2:<br>";
print_r($studentList);
echo "<br>";

//chuoi dinh dang file: abc.jpg, abc.png, abc.gif,abc.jpeg
$image = "abc._dsad_234.jpg";
//cat chuoi thanh mang
$newimage = explode(".", $image);
//in ra mang
print_r($newimage);
echo "<br>";
//get phan tu cuoi cung trong mang
$ext = end($newimage);

//khai bao 1 mang chua cac extension hop le
$accept_ext = ["jpg", "png", "gif", "jpeg"];
//kiem tra xem ext cua file co hop le khong
$resuilt = in_array($ext, $accept_ext);
if($resuilt) {
    echo "File is valid with extension: $ext";
} else {
    echo "File is not valid with extension: $ext";
}

?>