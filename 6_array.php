<?php 
// Khai báo mảng 1 chiều (numeric array/indexed array)
$numbers = array(1, 2, 3, 4, 5);
// Hoặc sử dụng cú pháp ngắn gọn
$numbers2 = [1, 2, 3, 4, 5];
// In mảng
echo "<br> Mảng numbers là: ";
print_r($numbers);

//for thuong
echo "<br> Sử dụng vòng lặp for thường:";
for ($i = 0; $i < count($numbers); $i++) {
    echo "<br> Số thứ $i là: " . $numbers[$i];
}

//for each
echo "<br> Sử dụng vòng lặp foreach:";
foreach ($numbers as $num) {
    echo "<br> $num";
}

//khai bao 1 mảng kết hợp (associative array)
$student = [
    "name" => "Nguyen Van A",
    "age" => 20
];
// In mảng kết hợp
echo "<br> Mảng kết hợp student là: ";
print_r($student);

echo "<br> For each với mảng kết hợp:";
foreach ($student as $s) {
    echo "<br> $s";
}

echo "<br> Ten: " . $student['name'];
echo "<br> Tuoi: " . $student["age"];

echo "<br> For each với mảng kết hợp (key-value):";
foreach ($student as $k => $s) {
    echo "<br> $k: $s";
}

echo "<br> Sử dụng vòng lặp foreach:";
foreach ($numbers as $ke => $num) {
    echo "<br> Số thứ $ke là: $num";
}
echo "<br>"; 

//khai báo mảng đa chiều
$studentList = [
    [
        "name" => "Nguyen Van A",
        "age" => 20
    ],
    [
        "name" => "Tran Thi B",
        "age" => 22
    ],
    [
        "name" => "Le Van C",
        "age" => 21
    ]
];
echo "<br>"; 
// In mảng đa chiều
echo "<br> Mảng đa chiều studentList là: ";
print_r($studentList);

echo "<br> For each với mảng đa chiều:";
foreach ($studentList as $student) {
    echo "<br>  " . $student['name'] . " " . $student['age'];
}
echo "<br>";   
  
echo "<br> Sử dụng vòng lặp foreach:";
foreach ($studentList as $key => $student) {
    $key++;
    echo "<br>" . $key . ". " . $student['name'] . " :" . $student['age'];
}
echo "<br>"; 

//sort mảng
asort($student);
echo "<br> Sắp xếp mảng student theo giá trị:";
echo "<br> Mảng student sau khi sắp xếp là: ";
print_r($student);

