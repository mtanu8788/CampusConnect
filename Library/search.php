<?php
require('requires/dbconn.php');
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
     $isTeacher = false;
        //If admin login
        if ($isTeacher) { ?>
            <!-- echo "This is Admin login"; -->
            <div class="container">
                <div class="row">
                    <div class="col-ms-12 mt-3">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">SEARCH BOOK</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-ms-6">
                                        <form action="" method="POST">
                                            <div class="form-group">
                                                <small><label>search by book name</label></small>
                                                <input type="text" name="bookname" class="form-control" placeholder="Search Book" required>
                                                <br>
                                                <button type="submit" name="search" class="btn btn-primary">search</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="table-responsive">
                                        <?php
                                        if (isset($_POST['search'])) {

                                            $search_book = $_POST['bookname'];
                                            $query = "SELECT * FROM `books` WHERE CONCAT(bookname) LIKE '%$search_book%'";
                                            $result = mysqli_query($conn, $query);

                                            if (mysqli_num_rows($result) > 0) {
                                                $i = 1;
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
                                                        <a href="">
                                                        <a href="update_book.php?id=' . $row['id'] . '" class="btn btn-outline-warning text-dark ">Update</a>
                                                        </a>
                                                    </td>
                                                    <td scope="row">
                                                    <a href="delete1.php?id=' . $row['id'] . '" class="btn btn-outline-danger">Delete</a>
                                                    </td>
                                                </tr>';
                                                            $i++;
                                                        }
                                                    } else {   ?>
                                                        <tr>
                                                            <td colspan="5" style="color:red">no data found</td>
                                                        </tr><?php
                                                            }
                                                        }

                                                                ?>
                                                    </tbody>
                                                </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                    </div>
                </div>
            </div>
        <?php
        }else {
            // echo "This is user login";
        ?>
            <div class="container">
                <div class="row">
                    <div class="col-ms-12 mt-3">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">SEARCH BOOK</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-ms-6">
                                        <form action="" method="POST">
                                            <div class="form-group">
                                                <small><label>Search by book name</label></small>
                                                <input type="text" name="bookname" class="form-control" placeholder="Search Book" required>
                                                <br>
                                                <button type="submit" name="search" class="btn btn-primary">Search</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="table-responsive">
                                        <?php
                                        if (isset($_POST['search'])) {

                                            $search_book = $_POST['bookname'];
                                            $query = "SELECT * FROM `books` WHERE CONCAT(bookname) LIKE '%$search_book%'";
                                            $result = mysqli_query($conn, $query);

                                            if (mysqli_num_rows($result) > 0) {
                                                $i = 1;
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
                                                    } else {   ?>
                                                        <tr>
                                                            <td colspan="5" style="color:red">no data found</td>
                                                        </tr><?php
                                                            }
                                                        }

                                                                ?>
                                                    </tbody>
                                                    
                                                </table>
                                    </div>
                                    
                                </div>
                                <a href="index.php"><button type="button" class="btn btn-info">Back</button></a>
                            </div>
                        </div>
                        <br>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php
     ?>
</body></html>