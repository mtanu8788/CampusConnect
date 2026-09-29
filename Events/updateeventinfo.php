<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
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
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-4">
                <?php
                $isteacher = 1;
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "iforum";
                $conn = mysqli_connect($servername, $username, $password, $dbname);

                global $eventname;
                global $eventinfo;
                global $eventimg;
                global $eventdept;
                global $eventdate;


                $id = $_GET['id'];
                // echo $id;
                $query1 = "SELECT * FROM events WHERE id='$id'";
                $data   = mysqli_query($conn, $query1);
                // $total  = mysqli_num_rows($data);
                while ($result = mysqli_fetch_assoc($data)) {

                    $eventname = $result["eventname"];
                    $eventinfo = $result["eventinfo"];
                    $eventimg = $result["eventimg"];
                    $eventdept = $result["eventdept"];
                    $eventdate = $result["eventdate"];

                    echo '<form action="#" method="post" enctype="multipart/form-data" style="background: linear-gradient(to bottom right, #0030bff, #654ea3);" class="onload" >
                    <h2 style="color:white"> Update Event</h2>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label" style="color:white">Event Name</label>
                        <input type="text" name="eventname" class="form-control" id="Eventname" value="' . $result['eventname'] . '" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="color:white">Event Description</label>
                        <textarea class="form-control" name="eventinfo" id="eventdescription" rows="3" required>' . $result['eventinfo'] . '</textarea>
                    </div>

                    <div class="mb-3" >
                        <label class="form-label" style="color:white">Event Department</label>
                        <select name="eventdept" required>
                        <option value="AllCollage">ALL COLLEGE</option>
                        <option value="IF">IF</option>
                        <option value="CO">CO</option>
                        <option value="EE">EE</option>
                        <option value="EX">EX</option>
                        <option value="CE">CE</option>
                        <option value="ME">ME</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="color:white">Event Photo</label>
                        <input class="form-control" type="file" id="eventphoto" name="eventphoto"  required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="color:white">Date of Event</label>
                        <input class="form-control" type="date" id="eventdate" name="eventdate" value="' . $result['eventdate'] . '" required>
                    </div>
                    <button type="submit" class="btn btn-success" name="submit11">Submit</button>
                    <hr>
                </form>';
                }
                ?>
            </div>
            <div class="col-sm-4">
                <?php

                echo "<div class='card m-3 box ' style='width: 90%;'>
                                <img src='" . $eventimg . "' class='card-img-top' alt=''>
                                <div class='card-body'>
                                    <h5 class='card-title' id=" . $eventname . ">" . $eventname . "</h5>
                                    <p class='card-text'>" . $eventinfo . "</p>
                                    <p class='card-text'>" . $eventdept . "</p>
                                    <p class='card-text'>" . $eventdate . "</p> 
                                </div>
                            </div>";
                //      
                ?>

            </div>
            <div class="col-sm-4">
                <?php
                if ($_SERVER['REQUEST_METHOD'] == "POST") {
                    # code...

                    $folder = "/images";
                    $filename = $_FILES["eventphoto"]["name"];
                    $filetem_name = $_FILES["eventphoto"]["tmp_name"];
                    $folder = "images/" . $filename;
                    move_uploaded_file($filetem_name, $folder);

                    $eventname = $_POST['eventname'];
                    $eventinfo = $_POST['eventinfo'];
                    $eventdate = $_POST['eventdate'];
                    $eventdept = strtoupper($_POST['eventdept']);

                    $query = "UPDATE `events` SET `eventimg` = '$folder', `eventname` = '$eventname', `eventinfo` = '$eventinfo', `eventdept` = '$eventdept', `eventdate` = '$eventdate' WHERE `events`.`id` = $id;";
                    $data = mysqli_query($conn, $query) or die(mysqli_error($conn));

                    $query2 = "SELECT * FROM events WHERE id='$id'";
                    $data1   = mysqli_query($conn, $query2);
                    // $total  = mysqli_num_rows($data);
                    while ($result1 = mysqli_fetch_assoc($data1)) {
                        echo "<div class='card m-3 box' style='width: 90%;'>
                        <img src='" . $result1['eventimg'] . "' class='card-img-top' alt=''>
                        <div class='card-body'>
                            <h5 class='card-title' id=" . $result1['id'] . ">" . $result1['eventname'] . "</h5>
                            <p class='card-text'>" . $result1['eventinfo'] . "</p>
                            <p class='card-text'>" . $result1['eventdept'] . "</p>
                            <p class='card-text'>" . $result1['eventdate'] . "</p> 
                        </div>
                    </div>";
                        echo "<a href='admin.php' class='nav-link active'><button class='btn btn-success' type='button'>RETURN TO MAIN PAGE</button></a>";
                    }
                }
                ?>


            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>

</html>