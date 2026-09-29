<?php
require 'requires/dbconn.php';




$id =  $_GET['id'];

$sql = "SELECT * FROM `books` WHERE id = '$id'";
$result = mysqli_query($conn, $sql);
$num = mysqli_num_rows($result);
$row = mysqli_fetch_assoc($result);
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
    <div class="container my-3">
        <h1 class="text-light">Update Book<i class="fa-solid fa-book"></i></h1>
        <hr class="text-light" />
        <?php
        $msg = false;
        $showError = false;
        $booknameError = "";
        $sectionError = "";
        $authorError = "";
        $total_books_Error = "";
        $available_books_Error = "";
        $priceError = "";
        $Error = 0;
        $errorMsg = "";

        if ($_SERVER['REQUEST_METHOD'] == "POST") {

            $bookname = $_POST['Book_Name'];
            $section = $_POST['section'];
            $author = $_POST['Author'];
            $total_books = $_POST['total_books'];
            $available_books = $_POST['available_books'];
            $price = $_POST['price'];

            // Validation
            //name validation
            if (empty($bookname)) {
                $booknameError = "Book name is required.";
                $Error = 1;
            } elseif (!preg_match("/^[a-zA-Z ]+$/", $bookname)) {
                $booknameError =  "Book name can only contain letters and spaces";
                $Error = 1;
            }


            //author validation
            if (empty($author)) {
                $authorError = "Author name is required.";
                $Error = 1;
            } elseif (!preg_match("/^[a-zA-Z ]+$/", $author)) {
                $authorError =  "Author name can only contain letters and spaces";
                $Error = 1;
            }

            //total books validation
            if (empty($total_books)) {
                $total_books_Error = "Enter total books.";
                $Error = 1;
            } elseif (!is_numeric($total_books)) {
                $total_books_Error =  "Total books must be a number";
                $Error = 1;
            } elseif ($total_books <= 0 || intval($total_books) != $total_books) {
                $total_books_Error = "Total books must be a positive integer ";
                $Error = 1;
            }

            //available books validation
            if (empty($available_books)) {
                $total_books_Error = "Enter available books.";
                $Error = 1;
            } elseif (!is_numeric($total_books)) {
                $total_books_Error =  "Total books must be a number";
                $Error = 1;
            } elseif ($total_books <= 0 || intval($total_books) != $total_books) {
                $total_books_Error = "Total books must be a positive integer ";
                $Error = 1;
            }

            //price validation
            if (empty($price)) {
                $priceError = "Enter Price.";
                $Error = 1;
            }elseif (!is_numeric($price)) {
                $priceError =  "Price must be a number";
                $Error = 1;
            }elseif ($price <= 0 || intval($price) != $price) {
                $priceError = "Price must be a positive integer ";
                $Error = 1;
            }

            //section validation
            if ($section == "NotSelected") {
                $sectionError = "Select book section.";
                $Error = 1;
            }


            if ($Error == 0) {

                $query = " UPDATE `books` SET `section`='$section',`bookname`='$bookname',`author`='$author',`total_books`='$total_books',`available_books`='$available_books', `price`='$price' WHERE `id` = '$id'";
                // $conn->query($query) or die(mysqli_error($conn));
                $result = mysqli_query($conn, $query);
                if ($result) {
                    $msg = true;
                } else {
                    $showError = true;
                }

                if ($msg == true) {
                    echo '<div class="alert alert-success alert-dismissible fade show z-3 " role="alert">
            <strong>Successful!</strong> your book is updated .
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
        }
        ?>
        <form id="mylibraryform" method="POST">
            <div class="form-group">
                <label class="text-light">Book Name</label>
                <input type="text" value="<?php echo $row['bookname'] ?>" class="form-control" name="Book_Name" />
                <span class="text-danger"><?php if (!empty($booknameError)) {
                                                echo $booknameError;
                                            } ?></span>
            </div>
            <br>
            <div class="mb-3">
                <label class="text-light">Select section</label><br>

                <select name="section" id="section">
                    <option value="">Select Section</option>
                    <option value="A" <?php
                                        if ($row["section"] == "A") {
                                            echo "selected";
                                        }
                                        ?>>A</option>
                    <option value="B" <?php
                                        if ($row["section"] == "B") {
                                            echo "selected";
                                        }
                                        ?>>B</option>
                    <option value="C" <?php
                                        if ($row["section"] == "C") {
                                            echo "selected";
                                        }
                                        ?>>C</option>
                    <option value="D" <?php
                                        if ($row["section"] == "D") {
                                            echo "selected";
                                        }
                                        ?>>D</option>
                    <option value="E" <?php
                                        if ($row["section"] == "A") {
                                            echo "selected";
                                        }
                                        ?>>E</option>
                </select>
                <span class="text-danger"><?php if (!empty($sectionError)) {
                                                echo $sectionError;
                                            } ?></span>
            </div>
            <br>
            <div class="form-group">
                <label class="text-light">Enter Author Name</label>
                <input type="text" value="<?php echo $row['author'] ?>" class="form-control" name="Author" />
                <span class="text-danger"><?php if (!empty($authorError)) {
                                                echo $authorError;
                                            } ?></span>
            </div>
            <br>
            <div class="form-group">
                <label class="text-light">Total Books</label>
                <input type="text" class="form-control" value="<?php echo $row['total_books'] ?>" name="total_books" />
                <span class="text-danger"><?php if (!empty($total_books_Error)) {
                                                echo $total_books_Error;
                                            } ?></span>
            </div>
            <br>
            <div class="form-group">
                <label class="text-light">Available Books</label>
                <input type="text" class="form-control" value="<?php echo $row['available_books'] ?>" name="available_books" />
                <span class="text-danger"><?php if (!empty($available_books_Error)) {
                                                echo $available_books_Error;
                                            } ?></span>
            </div>
            <br>
            <div class="form-group">
                <label class="text-light">Price</label>
                <input type="text" class="form-control"value="<?php echo $row['price'] ?>"  name="price" />
                <span class="text-danger"><?php if (!empty($priceError)) {
                                                echo $priceError;
                                            } ?></span>
            </div>
            <br>
            <div class="row">
                <div class="col-sm-8"></div>
                <div class="col-sm-2">
                    <a class="btn btn-outline-warning w-100 text-light" href="main.php" role="button">Back</a>
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-outline-warning text-light" style="width:100%">Upadte Book</button>
                </div>
            </div>
        </form>
    </div>
</body>

</html>