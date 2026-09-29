<?php
session_start();
if (!isset($_SESSION['isteacher']) && $_SESSION['isteacher'] != true) {
    header("location: home.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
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
    require '_dbconnect.php';
    $message = "";
    // Collect post data
    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        $name = $_POST['name'];
        $roll = $_POST['roll'];
        $enroll = $_POST['enroll'];
        $branch = $_POST['branch'];
        $sem = $_POST['sem'];
        $password = $_POST['password'];

        $result = mysqli_query($conn, "select * from students where roll = '$roll';");
        $num = mysqli_num_rows($result);

        if ($num > 0) {
            $message = "Student already exists.";
        } else {
            // Password hashing for security
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // SQL to insert data
            $sql = "INSERT INTO students (roll, enroll, name, branch, sem , password) VALUES ('$roll','$enroll', '$name','$branch', '$sem', '$hashedPassword')";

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
        <h2>Student Registration</h2>
        <input type="text" name="name" placeholder="Name" required>
        <input type="text" name="enroll" placeholder="Enrollment" required>
        <input type="text" name="roll" placeholder="Roll No" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="branch" required>
            <option value="">Select Branch</option>
            <option value="IT">Information Technology</option>
            <option value="CO">Computer Science</option>
            <option value="ME">Mechanical Engineering</option>
            <option value="EX">Electronics Engineering</option>
            <option value="EE">Electrical Engineering</option>
            <option value="CE">Civil Engineering</option>
        </select>
        <select name="sem" required>
            <option value="">Select Semester</option>
            <option value="1">1st Semester</option>
            <option value="2">2nd Semester</option>
            <option value="3">3rd Semester</option>
            <option value="4">4th Semester</option>
            <option value="5">5th Semester</option>
            <option value="6">6th Semester</option>
        </select>
        <button type="submit">Register</button>
    </form>
</body>

</html>