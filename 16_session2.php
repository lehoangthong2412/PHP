<?php
//kiem tra xem session co luu chua?
session_start();
if(isset($_SESSION['username'])) {
    //get gia tri cua session
    $uname = $_SESSION['username'];
    $pass = $_SESSION['password'];
    echo "<br>Username is $uname <br>";
    echo "Password is $pass <br>";

    //thay doi gia tri session
    $_SESSION['username'] = 'user';
    $_SESSION['password'] = '456';
    echo "after changed.<br>";

    //clear session variables
    session_unset();

    //get gia tri cua session
    $uname = $_SESSION['username'];
    $pass = $_SESSION['password'];
    echo "Username is $uname <br>";
    echo "Password is $pass <br>";
}
else {
    //neu da dang nhap, hien thi thong tin
    echo "Welcome " . $uname . "<br>";
}