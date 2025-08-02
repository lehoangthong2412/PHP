<?php
include_once ('17_connectDB.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    //mo ket noi
    $cn = connect();
    //viet cau truy van
    $query = "DELETE FROM tbstudent WHERE stuID = $id";
    //thuc thi cau truy van
    mysqli_query($cn, $query);
    //dong ket noi
    disconnect($cn);
    //chuyen huong ve trang index
    header("Location: 18_student_index.php");
}
?>