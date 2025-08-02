<?php
$nameErr = $passErr = $confirmPassErr = $emailErr = "";

if(isset($_POST['btnRegister'])) {
    //username : bat dau la chu cai, it nhat 2 ky tu
    $uname = $_POST['name'];
    if(!preg_match("/^[a-zA-Z]\w+$/",$uname))
    {
        //bao loi
        $nameErr = "bat dau la chu cai, it nhat 2 ky tu";
    }
    
    //password : bat ki ky tu nao, it nhat 3 ky tu
    $pass = $_POST['password'];
    if(!preg_match("/^.{3,}$/",$pass))
    {
        //bao loi
        $passErr = "password it nhat 3 ky tu";
    }
    //confirm password : phai giong password
    $confirmPass = $_POST['confirmpassword'];
    if( $pass!== $confirmPass )
    {
        //bao loi
        $confirmPassErr = "Confirm password khong giong password";
    }
    //email: aaa@aaa.com
    $email = $_POST['email'];
    if(!preg_match("/^\w+@\w+\.\w+$/",$email))
    {
        //bao loi
        $emailErr = "Email khong dung dinh dang";
    }

    if($nameErr == "" && $passErr == "" && $confirmPassErr == "" && $emailErr == "") {
        // Neu khong co loi, thuc hien xu ly du lieu
        echo "Registration successful! <br>";
        echo "Name: $uname <br>";
        echo "Password: $pass <br>";
        echo "Email: $email <br>";
        echo "Birthday: " . $_POST['birthday'] . "<br>";
    } else {
        // Neu co loi, hien thi thong bao loi
        echo "Please correct the errors below:<br>";
    }
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form Validate</title>
    <style>
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <h1>Register</h1>
    <form action="11_form_validate.php" method="post">
        <div>
            Username: <input type="text" name="name" required><br>
            <span class="error"><?php echo $nameErr; ?></span>
        </div>
        <div>
            Password: <input type="password" name="password" required><br>
            <span class="error"><?php echo $passErr; ?></span>
        </div>
        <div>
            Confirm Password: <input type="password" name="confirmpassword" required><br>
            <span class="error"><?php echo $confirmPassErr; ?></span>
        </div>
        <div>
            Email: <input type="email" name="email" required><br>
            <span class="error"><?php echo $emailErr; ?></span>
        </div>
        <div>
            Birthday: <input type="date" name="birthday" required><br>

        </div>
        <div>
            <input type="submit" name="btnRegister" value="Register">
        </div>
    </form>
</body>
</html>