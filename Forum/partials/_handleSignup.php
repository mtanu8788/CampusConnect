<?php
$showerror = false;
if ($_SERVER['REQUEST_METHOD']=="POST") {
    require '_dbconnect.php';
    $username = $_POST['signupEmail'];
    $pass = $_POST['signuppassword'];
    $cpass = $_POST['signupcpassword'];
    $esql = "SELECT * FROM users WHERE user_email = $username";
    $result = mysqli_query($conn,$esql);
    $numrows = $result->num_rows;
     
    if ($numrows>0) {
        $showerror = "User email already exists ";
        header('location: /forum/index.php?signupsuccess=false&&error=$showerror');
    }
    else{
        if ($pass==$cpass) {
            $hash = password_hash($pass,PASSWORD_DEFAULT);
            $sql = "INSERT INTO `users` (`user_email`, `user_pass`, `timestamp`) VALUES ('$username', '$hash', current_timestamp());";
            $result = mysqli_query($conn,$sql);
            if ($result) {
                header('location: /forum/index.php?signupsuccess=true');
            }
        }
        else{
            $showerror = "Password Does not match";
        }
    }
    header('location: /forum/index.php?signupsuccess=false&&error=$showerror');
}
?>