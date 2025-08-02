<?php
include_once ('17_connectDB.php');

if(isset($_POST['btnAdd'])) {
    //mo ket noi
    $cn = connect();

    //lay du lieu tu form
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];

    //viet cau lenh truy van
    $query = "INSERT INTO tbstudent (stuName, stuGender, stuDOB) VALUES ('$name', '$gender', '$dob')";
    //thuc thi cau lenh truy van
    mysqli_query($cn, $query);
    //dong ket noi
    disconnect($cn);
    //chuyen huong ve trang index
    header("Location: 18_student_index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student create</title>
</head>
<body>
    <h1>add new student</h1>
    <form action ="19_student_create.php" method="post">
        <div>
            Name: <input type="text" name="name">
        </div>
        <div>
            Gender: <input type="radio" name="gender" value="Male" checked>Male
            <input type="radio" name="gender" value="Female">Female
        </div>
        <div>
            DOB: <input type="date" name="dob">
        </div>
        <div>
            <input type="submit" value="Add" name="btnAdd">
        </div>
    </form>
    
</body>
</html>