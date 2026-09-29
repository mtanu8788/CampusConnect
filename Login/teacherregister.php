<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .registration-form {
            background-color: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 40px;
            width: 350px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .registration-form:hover {
            transform: scale(1.05);
        }

        .registration-form h2 {
            color: #ffffff;
            margin-bottom: 30px;
            font-weight: 300;
        }

        .registration-form input,
        .registration-form select {
            width: calc(100% - 40px);
            padding: 10px 20px;
            margin-bottom: 20px;
            border-radius: 20px;
            border: none;
            background: rgba(255, 255, 255, 0.8);
            color: #333;
            font-size: 16px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s ease;
        }

        .registration-form input:focus,
        .registration-form select:focus {
            outline: none;
            background: rgba(255, 255, 255, 1);
        }

        .registration-form button {
            width: 100%;
            padding: 10px;
            border-radius: 20px;
            border: 2px solid #ffffff;
            background-color: transparent;
            color: #ffffff;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .registration-form button:hover {
            background-color: rgba(255, 255, 255, 0.5);
            color: #000;
        }
    </style>
</head>

<body>
    <?php
    require 'partials/_dbconnect.php';
    $message = "";
    // Collect post data
    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        $name = $_POST['name'];
        $class = $_POST['class'];
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirmPassword'];

        $result = mysqli_query($conn,"select * from teachers where name = '$name';");
        $num = mysqli_num_rows($result);

        // Simple password validation
        if ($password !== $confirmPassword) {
            $message = "Password doesn't match";
        }
        if ($num > 0) {
            $message = "Username already taken.";
        }
        else {
            // Password hashing for security
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // SQL to insert data
            $sql = "INSERT INTO teachers (name, class, password) VALUES ('$name', '$class', '$hashedPassword')";

            if ($conn->query($sql) === TRUE) {
                $message = "New record created successfully";
            } else {
                $message = "Error: " . $sql . "<br>" . $conn->error;
            }
        }


        $conn->close();
    }
    ?>

    <form class="registration-form" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <div class="alert alert-error ?>">
            <?php
            echo $message;
            $message = "";
            ?>
        </div>
        <h2>Teacher Registration</h2>
        <input name="name" type="text" placeholder="Name" required>
        <select name="class" required>
            <option value="">Select Class</option>
            <option value="ME">ME</option>
            <option value="IT">IT</option>
            <option value="CO">CO</option>
            <option value="EX">EX</option>
            <option value="EE">EE</option>
            <option value="CE">CE</option>
        </select>
        <input type="password" placeholder="Password" name="password" required>
        <input type="password" placeholder="Confirm Password" name="confirmPassword" required>
        <button>Register</button>
    </form>

</body>

</html>