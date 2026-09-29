<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <?php
        require 'requires/dbconn.php';

        $id = $_GET['id'];

        $sql = "DELETE FROM `books` WHERE `id` = '$id'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo '<div class="card text-center mt-4">
            <div class="card-header">
            </div>
            <div class="card-body">
            <h2 class="card-title">Book deleted sucessfully.</h2>
            <p>Go to home page </p>
            <a href="main.php" class="btn btn-outline-success">OK</a>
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
            <p>Go to home page </p>
            <a href="main.php" class="btn btn-outline-success">OK</a>
            </div>
            <div class="card-footer text-muted">
            </div>
        </div>';
        }
       

        ?>
    </div>
</body>

</html>