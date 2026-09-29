<?php
session_start();
require '../Forum/partials/_dbconnect.php';
$showerror = false;
// Collect post data
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $name = $_POST['username'];
    $password = $_POST['password'];

    $sql = "select * from teachers where name = '$name';";
    $result = mysqli_query($conn, $sql);
    $num = mysqli_num_rows($result);
    if ($num == 1) {
        while ($row = mysqli_fetch_assoc($result)) {
            if ((password_verify($password, $row['password']))) {
                $_SESSION['loggedin'] = true;
                $_SESSION['isteacher'] = true;
                $_SESSION['name'] = $row['name'];
                header("location: teacherhome.php");
            } else {
                $showerror = true;
            }
        }
    } else {
        $showerror = true;
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to bottom right, #007bff, #654ea3);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-container {
            animation: fadeIn 1s ease-out;
            padding: 40px;
            border-radius: 10px;
            width: 350px;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .icon-container {
            margin-bottom: 20px;
            color: #ffffff;
            position: relative;
            width: 80px;
            height: 80px;
            display: inline-block;
            font-size: 60px;
            border-radius: 50%;
            line-height: 80px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid transparent;
            transition: border-color 0.3s ease;
        }

        .icon-container:hover {
            border-color: #ffffff;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group i {
            position: absolute;
            left: 10px;
            top: 12px;
            color: #ffffff;
            transition: color 0.3s ease;
        }

        .input-group input {
            width: calc(100% - 20px);
            padding: 10px 10px 10px 30px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: none;
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            font-size: 16px;
        }

        .input-group input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.2);
        }

        .input-group input:focus+i {
            color: #007bff;
        }

        .login-container button {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 2px solid #ffffff;
            background-color: transparent;
            color: #ffffff;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .login-container button::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #ffffff;
            z-index: -1;
            transition: transform 0.3s ease;
            transform: scaleX(0);
            transform-origin: left;
        }

        .login-container button:hover::after {
            transform: scaleX(1);
        }

        .login-container button:hover {
            color: #007bff;
        }

        .login-container h2 {
            color: #ffffff;
            margin-bottom: 20px;
        }

        @keyframes shake {
            0% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            50% {
                transform: translateX(5px);
            }

            75% {
                transform: translateX(-5px);
            }

            100% {
                transform: translateX(0);
            }
        }

        .shake-animation {
            animation: shake 0.5s ease-in-out;
        }

        .select-black {
            width: calc(100% - 20px);
            padding: 10px 10px 10px 30px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: none;
            background: rgba(255, 255, 255, 0.1);
            color: #000;
            /* Set text color to black */
            font-size: 16px;
        }
    </style>
</head>

<body>

    <form class="login-container" id="loginContainer" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"
        method="POST">
        <?php
        if ($showerror) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error!.</strong> Check Your Login Credentials.<br><br>';
            $showerror = false;
        }
        ?>
        <div class="icon-container">
            <i class="fas fa-user-circle"></i>
        </div>
        <h2>Teacher Login</h2>
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Username" required>
        </div>

        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button>Login</button>
    </form>

</body>

</html>