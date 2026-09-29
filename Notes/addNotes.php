<!-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

</head>

<body>
    <?php
    // $msg=false;
    // $showError = false;
    // require 'requires/dbconn.php';
    // if ($_SERVER['REQUEST_METHOD'] == "POST") {
    //     $folder = "/notes";
    //     $filename = $_FILES["fileupload"]["name"];
    //     $filetem_name = $_FILES["fileupload"]["tmp_name"];
    //     $folder = "notes/" . $filename;
    //     move_uploaded_file($filetem_name, $folder);

    //     $notetitle = $_POST['notetitle'];
    //     $noteinfo = $_POST['noteinfo'];
    //     $branch = $_POST['branch'];
    //     $date = date('Y-m-d');

    //     $query = 'INSERT INTO `note_module`(`filename`, `folder_path`, `note_title`, `note_info`, `date`, `branch`) VALUES ("' . $filename . '", "' . $folder . '", "' . $notetitle . '", "' . $noteinfo . '", "' . $date . '", "' . $branch . '")';
    //     // $conn->query($query) or die(mysqli_error($conn));
    //     $result = mysqli_query($conn,$query);
    //     if($result){
    //         $msg = true;
    //     }else{
    //         $showError = true;
    //     }

    //     if($msg == true){
    //         echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
    //         <strong>Successful!</strong> your note is added .
    //         </button>
    //        </div>';
    //             }
    //     if($showError == true){
    //         echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
    //         <strong>Error !</strong> Something is wrong .
    //         </button>
    //        </div>';
    //             }
    // }
    ?>
    <div class="container">
        <center>
            <form action="#" method="post" enctype="multipart/form-data" class="mt-4 bg-light card p-4" style="width:50%">
                <h2> Upload notes</h2>
                <div class="mb-3">
                    <label class="form-label">Note Title</label>
                    <input type="text" name="notetitle" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Note Description</label>
                    <textarea class="form-control" name="noteinfo" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Branch</label><br> 
                    <input type="radio" name="branch" value="CO"><label class="pl-1 mr-2">CO</label>
                    <input type="radio" name="branch" value="IF"><label class="pl-1 mr-2">IF</label>
                    <input type="radio" name="branch" value="EX"><label class="pl-1 mr-2">EX</label>
                    <input type="radio" name="branch" value="EE"><label class="pl-1 mr-2">EE</label>
                    <input type="radio" name="branch" value="ME"><label class="pl-1 mr-2">ME</label>
                    <input type="radio" name="branch" value="CE"><label class="pl-1 mr-2">CE</label>
                </div>
                <div class="mb-3">
                    <label class="form-label">Upload file</label>
                    <input class="form-control" type="file" id="fileupload" name="fileupload">
                </div>
                <button type="submit" class="p-1 m-2" name="submit">Submit</button>
                <br><br>
                <a class="btn btn-primary " href="admin.php" role="button">Go to Admin Page</a>
            </form>
    </div>
    </center>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html> -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <style>
        body {
            background: rgb(238, 174, 202);
            background: radial-gradient(circle, rgba(238, 174, 202, 1) 0%, rgba(148, 187, 233, 1) 100%);
            font-family: Arial, sans-serif;
            color: white;
            animation: fadeIn 0.5s ease;
        }

        /* .card {
            animation: slide-up 0.5s ease;
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        } */

        .card {
            animation: slide-up 0.5s ease;
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            background-color: rgba(255, 255, 255, 0.2);
            /* Transparent background */
            color: white;
        }

        @keyframes slide-up {
            from {
                transform: translateY(100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: scale(1.05);
        }
    </style>

</head>

<body>
    <?php
    $msg = false;
    $showError = false;
    require 'requires/dbconn.php';
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $folder = "/notes";
        $filename = $_FILES["fileupload"]["name"];
        $filetem_name = $_FILES["fileupload"]["tmp_name"];
        $folder = "notes/" . $filename;
        move_uploaded_file($filetem_name, $folder);

        $notetitle = $_POST['notetitle'];
        $noteinfo = $_POST['noteinfo'];
        $branch = $_POST['branch'];
        $date = date('Y-m-d');

        $query = 'INSERT INTO `note_module`(`filename`, `folder_path`, `note_title`, `note_info`, `date`, `branch`) VALUES ("' . $filename . '", "' . $folder . '", "' . $notetitle . '", "' . $noteinfo . '", "' . $date . '", "' . $branch . '")';
        // $conn->query($query) or die(mysqli_error($conn));
        $result = mysqli_query($conn, $query);
        if ($result) {
            $msg = true;
        } else {
            $showError = true;
        }

        if ($msg == true) {
            echo '<div class="alert alert-success alert-dismissible fade show z-3 " role="alert">
            <strong>Successful!</strong> your note is added .
            </button>
           </div>';
        }
        if ($showError == true) {
            echo '<div class="alert alert-success alert-dismissible fade show z-3 " role="alert">
            <strong>Error !</strong> Something is wrong .
            </button>
           </div>';
        }
    }
    ?>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="#" method="post" enctype="multipart/form-data" class="mt-4 card p-4">
                    <center>
                        <h2 class="text-center mb-4"><b>Upload Notes</b></h2>
                        <div class="mb-3">
                            <label class="form-label">Note Title</label>
                            <input type="text" name="notetitle" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Note Description</label>
                            <textarea class="form-control" name="noteinfo" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Select Branch</label><br>
                            <div class="btn-group" role="group" aria-label="Branch">
                                <input type="radio" name="branch" value="CO" id="co ">
                                <label for="co" class="p-1 m-2">CO</label>
                                <input type="radio" name="branch" value="IF" id="if">
                                <label for="if" class="p-1 m-2">IF</label>
                                <input type="radio" name="branch" value="EX" id="ex">
                                <label for="ex" class="p-1 m-2">EX</label>
                                <input type="radio" name="branch" value="EE" id="ee">
                                <label for="ee" class="p-1 m-2">EE</label>
                                <input type="radio" name="branch" value="ME" id="me">
                                <label for="me" class="p-1 m-2">ME</label>
                                <input type="radio" name="branch" value="CE" id="ce">
                                <label for="ce" class="p-1 m-2">CE</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload File</label>
                            <input class="form-control" type="file" id="fileupload" name="fileupload" required>
                        </div>
                        <div class="mb-3 row">
                            <div class="col-sm-6">
                                <button type="submit" class="btn btn-outline-primary w-100 text-dark" name="submit">Submit</button>
                            </div>
                            <div class="col-sm-6">
                                <a class="btn btn-outline-warning w-100 text-dark" href="demo.php" role="button">Back</a>
                            </div>
                        </div>
                    </center>
                </form>
            </div>
        </div>
    </div>
</body>

</html>