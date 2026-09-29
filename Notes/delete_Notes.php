<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <style>
        body {
            background: rgb(238, 174, 202);
            background: radial-gradient(circle, rgba(238, 174, 202, 1) 0%, rgba(148, 187, 233, 1) 100%);
            font-family: Arial, sans-serif;
            color: white;
            animation: fadeIn 0.5s ease;
        }
    </style>
</head>


<body>
    <div class="container">
        <?php
        require 'requires/dbconn.php';

        $id = $_GET['id'];

        $sql = "DELETE FROM `note_module` WHERE `id` = '$id'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo '<div class="card text-center mt-4">
            <div class="card-header">
            </div>
            <div class="card-body">
            <h2 class="card-title">Record deleted sucessfully.</h2>
            <p>Go to Notes page </p>
            <a href="demo.php" class="btn btn-outline-success">OK</a>
            </div>
            <div class="card-footer text-muted">
            </div>
        </div>';
        } else {
            echo '<div class="card text-center mt-4">
            <div class="card-header">
            </div>
            <div class="card-body">
            <h2 class="card-title ">Failed to delete .</h2>
            <p>Go to Notes page </p>
            <a href="demo.php" class="btn btn-outline-success">OK</a>
            </div>
            <div class="card-footer text-muted">
            </div>
        </div>';
        }


        ?>
    </div>
</body>

</html>