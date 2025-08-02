<?php
function connect()
{
    // Thong tin ket noi toi database
    // $localhost = 'localhost';
    //
$localhost = 'localhost';
$user = 'root';
$pass = '';
$database = '2503E1';

$con = mysqli_connect($localhost, $user, $pass, $database);

if ($con) {
    echo "Connected successfully ";
    return $con;
} else {
    die("cannot connect to database: " );
}
}
function disconnect($cn)
{
    mysqli_close($cn);
}

?>

