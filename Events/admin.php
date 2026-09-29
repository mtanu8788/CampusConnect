<?php session_start();?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Event</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #6e8efb, #a777e3);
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
        <?php 
        require '_navbarcss.php';
        
        ?>
    </style>
</head>

<body>

    
    <?php include '_header.php'; ?>
    <div class="container-fluid mt-5">

        <div class="row">
            <div class="col-sm-3">
                <div class="onload position-fixed d-flex flex-column flex-shrink-0 p-3 bg-light" style="width: 280px;">
                    <a href="#" class=" text-dark d-flex align-items-center mb-3 mb-md-0 me-md-auto  text-decoration-none">
                        <svg class="bi me-2" width="40" height="32">
                            <use xlink:href="#bootstrap"></use>
                        </svg>
                        <span class="fs-4">Events</span>
                    </a>
                    <hr>
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="#" class="nav-link active" aria-current="page">
                                <svg class="bi me-2" width="16" height="16">
                                    <use xlink:href="#home"></use>
                                </svg>
                                All Collage
                            </a>
                        </li>
                        <li>
                            <a href="branches/ifevent.php" class="nav-link link-dark">
                                <svg class="bi me-2" width="16" height="16">
                                    <use xlink:href="#speedometer2"></use>
                                </svg>
                                Information Technology
                            </a>
                        </li>
                        <li>
                            <a href="branches/coevent.php" class="nav-link link-dark">
                                <svg class="bi me-2" width="16" height="16">
                                    <use xlink:href="#table"></use>
                                </svg>
                                Computer Department
                            </a>
                        </li>
                        <li>
                            <a href="branches/ceevent.php" class="nav-link link-dark">
                                <svg class="bi me-2" width="16" height="16">
                                    <use xlink:href="#grid"></use>
                                </svg>
                                Cevil Department
                            </a>
                        </li>
                        <li>
                            <a href="branches/meevent.php" class="nav-link link-dark">
                                <svg class="bi me-2" width="16" height="16">
                                    <use xlink:href="#people-circle"></use>
                                </svg>
                                Mechanical Department
                            </a>
                        </li>
                        <li>
                            <a href="branches/exevent.php" class="nav-link link-dark">
                                <svg class="bi me-2" width="16" height="16">
                                    <use xlink:href="#people-circle"></use>
                                </svg>
                                Electronics Department
                            </a>
                        </li>
                        <li>
                            <a href="branches/eeevent.php" class="nav-link link-dark">
                                <svg class="bi me-2" width="16" height="16">
                                    <use xlink:href="#people-circle"></use>
                                </svg>
                                Electrical Department
                            </a>
                        </li>
                    </ul>
                    <hr>
                </div>
            </div>
            <div class="col-sm-6">
                <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "iforum";
                $conn = mysqli_connect($servername, $username, $password, $dbname);

                // if ($conn) {
                //     // echo "<h1>connected</h1>";
                // }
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

                    $query = "INSERT INTO events (eventimg,eventname,eventinfo,eventdept,eventdate) values('$folder','$eventname','$eventinfo','$eventdept','$eventdate')";
                    $data = mysqli_query($conn, $query) or die(mysqli_error($conn));
                }


                $query1 = "SELECT * FROM events ORDER BY eventdate desc";
                $data   = mysqli_query($conn, $query1);
                $total  = mysqli_num_rows($data);

                if ($total != 0) {
                    while ($result = mysqli_fetch_assoc($data)) {
                        echo "<div class='card m-3 box' style='width: 90%;'>
                        <img src='" . $result['eventimg'] . "' class='card-img-top' alt=''>
                        <div class='card-body'>
                            <h5 class='card-title' id=" . $result['id'] . ">" . $result['eventname'] . "</h5>
                            <p class='card-text'>" . $result['eventinfo'] . "</p>
                            <p class='card-text'>" . $result['eventdept'] . "</p>
                            <p class='card-text'>" . $result['eventdate'] . "</p> ";

                        if (isset($_SESSION['isteacher'])) {

                            echo "<div class='d-grid gap-2 d-md-block'>
                                <a href='updateeventinfo.php?id=$result[id]' class='nav-link active'><button class='btn btn-info' type='button'>UPDATE EVENT</button></a><br>
                                <a href='deleteeventinfo.php?id=$result[id]' class='nav-link active'><button class='btn btn-danger' type='button'>DELETE EVENT</button></a>
                              </div>";
                        }

                        echo " </div>
                    </div>";
                        // if ($isteacher) {
                        //     # code...
                        //     // echo "<div'><a href='updateeventinfo.php?id=$result[id]' class='nav-link active'><button type='button' class='btn btn-info'>UPDATE EVENT</button></a>
                        //     // <a href='deleteeeventinfo.php?id=$result[id]' class='nav-link active'><button type='button' class='btn btn-danger'>DELETE EVENT</button></a></div> ";

                        //     echo "<div class='d-grid gap-2 d-md-block'>
                        //     <a href='updateeventinfo.php?id=$result[id]' class='nav-link active'><button class='btn btn-primary' type='button'>UPDATE EVENT</button></a>
                        //     <a href='deleteeeventinfo.php?id=$result[id]' class='nav-link active'><button class='btn btn-primary' type='button'>DELETE EVENT</button></a>
                        //   </div>";
                        // }

                    }
                }
                ?>
            </div>
            <div class="col-sm-3">
                <?php
                if (isset($_SESSION['isteacher'])) {
                    echo '<form action="#" method="post" enctype="multipart/form-data" class=" position-fixed card p-4 bg-light onload">
                    <h2> Update Event</h2>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label">Event Name</label>
                        <input type="text" name="eventname" class="form-control" id="Eventname" placeholder="Science-Event" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Event Description</label>
                        <textarea class="form-control" name="eventinfo" id="eventdescription" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Event Department</label>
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
                        <label class="form-label">Event Photo</label>
                        <input class="form-control" type="file" id="eventphoto" name="eventphoto" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date of Event</label>
                        <input class="form-control" type="date" id="eventdate" name="eventdate" required>
                    </div>
                    <button type="submit" class="btn btn-primary" name="submit11">Submit</button>
                    <hr>
                </form>';
                } else {
                    $query1 = "SELECT * FROM events ORDER BY eventdate desc";
                    $data   = mysqli_query($conn, $query1);
                    $total  = mysqli_num_rows($data);;
                    echo '<div class="bg-light p-3 box"><a href="#" class="mt-3 text-dark d-flex align-items-center mb-3 mb-md-0 me-md-auto  text-decoration-none">
                    <svg class="bi me-2" width="40" height="32">
                        <use xlink:href="#bootstrap"></use>
                    </svg>
                    <span class="fs-4">Recent Events</span>
                </a>
                <hr>';
                    if ($total != 0) {
                        while ($result = mysqli_fetch_assoc($data)) {
                            echo '<a href="#' . $result['id'] . '" class="nav-link link-dark">
                                <svg class="bi me-2" width="16" height="16">
                                    <use xlink:href="#speedometer2"></use>
                                </svg>
                                ' . $result['eventname'] . '
                            </a>';
                        }
                    }
                    echo "</div>";
                }
                ?>
            </div>
        </div>
        
        
    </div>
    <!-- Bootstrap JS (optional) -->
    <!-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js">
        function abc() {
            confirm("are you sure");
        }
    </script> -->
</body>

</html>