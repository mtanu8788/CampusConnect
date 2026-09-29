<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <title>Bootstrap demo</title> -->
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to bottom right, #007bff, #654ea3);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            min-height: 100vh;
            padding-top: 20px;
            /* Adjust based on header height */
        }

        .box {
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .box:hover {
            transform: translateY(-10px);
        }

        .onload {
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            position: relative;
            animation: slideIn 0.5s ease forwards;
            opacity: 0;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <!-- <h1>Hello, world!</h1> -->
    <?php
    error_reporting(0);
    $isteacher = 1;
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "iforum";
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    $id = $_GET['id'];

    $query2 = "SELECT * FROM events WHERE id='$id'";
    $data1   = mysqli_query($conn, $query2);

    while ($result1 = mysqli_fetch_assoc($data1)){
        echo "<center>";
        echo "<div class='card m-3 onload' style='width: 30rem;'>
        <img src='" . $result1['eventimg'] . "' class='card-img-top' alt=''>
        <div class='card-body'>
        <h5 class='card-title' id=" . $result1['id'] . ">" . $result1['eventname'] . "</h5>
        <p class='card-text'>" . $result1['eventinfo'] . "</p>
        <p class='card-text'>" . $result1['eventdept'] . "</p>
        <p class='card-text'>" . $result1['eventdate'] . "</p> 
        </div>
        </div>";

        echo "<form method='post'>
            <input type='submit' class='btn btn-danger box' value='Delete This Event' name='ok'>
            <input type='submit' class='btn btn-info box' value='Cancle! ,Return to Main Page' name='cancle'></form>
        </center>";

        if ($_SERVER['REQUEST_METHOD'] == "POST") {
            if ($_POST['ok'] == "Delete This Event") {

                $query2 = "DELETE FROM events WHERE `events`.`id` = '$id'";
                $data2   = mysqli_query($conn, $query2);

    ?>
                <meta http-equiv="refresh" content="0; url = admin.php" />
            <?php
            }
            if ($_POST['cancle'] == "Cancle! ,Return to Main Page") {
            ?>
                <meta http-equiv="refresh" content="0; url = admin.php" />
    <?php
            }
        }
    }


    // $query2 = "DELETE FROM events WHERE `events`.`id` = '$id'";
    // $data2   = mysqli_query($conn, $query2);

    // if ($data2) {
    //     // # code...echo
    //     echo"ok";
    // }
    // else{echo"not ok";}
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>