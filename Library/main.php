<?php
require('requires/dbconn.php');
session_start();

?>
<html lang="en">

<head>
    <title></title>
    <link rel="stylesheet" type="text/css" href="CSS/bootstrap.min.css">
    <script src="js/bootstrap.min.js" type="text/javascript"></script>
    <script src="js/newform.js" type="text/javascript"></script>
    <style>
      		<?php require "_navbarcss.php";?>
		body {
			background: rgb(238, 174, 202);
			background: radial-gradient(circle, rgba(238, 174, 202, 1) 0%, rgba(148, 187, 233, 1)100%);
		}
    </style>
</head>

<body>
<?php require "_header.php"; ?>
    <?php
        //If admin login
        if (isset($_SESSION['isteacher'])) { ?>
            <!-- echo "This is Admin login"; -->
            <div class="container">
                <div class="row">
                    <div class="col-ms-12 mt-3">
                        
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">ALL BOOKS <div class="row">
                                    <div class="col-sm-10"></div>
                                    <div class="col-sm-2">
                                        <a href="addbooks.php"><button type="button" class="btn btn-warning">Add book <i class="fa-solid fa-plus"></i></button></a>
                                    </div>
                                </div></h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="table-responsive">
                                        <?php
                                        $sql = "SELECT * FROM `books`";
                                        $result = mysqli_query($conn, $sql);
                                        $num = mysqli_num_rows($result);
                                        ?>

                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Sr_No</th>
                                                    <th scope="col">Section</th>
                                                    <th scope="col">Book Name</th>
                                                    <th scope="col">Author name</th>
                                                    <th scope="col">Total book</th>
                                                    <th scope="col">Availabe book</th>
                                                    <th scope="col">Update</th>
                                                    <th scope="col">Delete</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1;
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo '<tr>
                                                    <td scope="row">' . $i . '</td>
                                                    <td scope="row">' . $row['section'] . '</td>
                                                    <td scope="row">' . $row['bookname'] . '</td>
                                                    <td scope="row">' . $row['author'] . '</td>
                                                    <td scope="row">' . $row['total_books'] . '</td>
                                                    <td scope="row">' . $row['available_books'] . '<i class="fa-solid fa-indian-rupee-sign"></i></td>
                                                    <td scope="row">
                                                        <a href="update_book.php?id=' . $row['id'] . '" class="btn btn-outline-warning text-dark">Update</a>
                                                    </td>
                                                    <td scope="row">
                                                        <a href="delete.php?id=' . $row['id'] . '" class="btn btn-outline-danger">Delete</a>
                                                    </td>
                                                </tr>';

                                                    $i++;
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }
        else {
            // echo "This is user login";
        ?>
            <div class="container">
                <div class="row">
                    <div class="col-ms-12 mt-3">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">ALL BOOKS</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="table-responsive">
                                        <?php
                                        $sql = "SELECT * FROM `books`";
                                        $result = mysqli_query($conn, $sql);
                                        $num = mysqli_num_rows($result);
                                        ?>

                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th scope="col">Sr_No</th>
                                                    <th scope="col">Section</th>
                                                    <th scope="col">Book Name</th>
                                                    <th scope="col">Author name</th>
                                                    <th scope="col">Total book</th>
                                                    <th scope="col">Availabe book</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1;
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo '<tr>
                                                    <td scope="row">' . $i . '</td>
                                                    <td scope="row">' . $row['section'] . '</td>
                                                    <td scope="row">' . $row['bookname'] . '</td>
                                                    <td scope="row">' . $row['author'] . '</td>
                                                    <td scope="row">' . $row['total_books'] . '</td>
                                                    <td scope="row">' . $row['available_books'] . '<i class="fa-solid fa-indian-rupee-sign"></i></td>
                                                    </tr>';

                                                    $i++;
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php
    ?>

 