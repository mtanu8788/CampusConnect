<?php 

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
        <h1 class="text-light">ADD BOOKS<i class="fa-solid fa-book"></i></h1>
        <hr class="text-light" />
        <?php
        require 'requires/dbconn.php';
        $showError = false;
        $msg = false;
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

            $dt = date('Y-m-d');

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
            }elseif (!is_numeric($total_books)) {
                $total_books_Error =  "Total books must be a number";
                $Error = 1;
            }elseif ($total_books <= 0 || intval($total_books) != $total_books) {
                $total_books_Error = "Total books must be a positive integer ";
                $Error = 1;
            }

            //available books validation
            if (empty($available_books)) {
                $available_books_Error = "Enter available books.";
                $Error = 1;
            }elseif (!is_numeric($available_books)) {
                $available_books_Error =  "Total books must be a number";
                $Error = 1;
            }elseif ($available_books <= 0 || intval($available_books) != $available_books) {
                $available_books_Error = "Total books must be a positive integer ";
                $Error = 1;
            }

            //section validation
            if ($section == "NotSelected") {
                $sectionError = "Select book section.";
                $Error = 1;
            }

            if ($Error == 0) {

                $query = " INSERT INTO `books`(`section`, `bookname`, `author`, `total_books`, `available_books`, `date`) VALUES ('$section','$bookname','$author','$total_books','$available_books','$dt')";
                // $conn->query($query) or die(mysqli_error($conn));
                $result = mysqli_query($conn, $query);
                if ($result) {
                    $msg = true;
                } else {
                    $showError = true;
                }

                if ($msg == true) {
                    echo '<div class="alert alert-success alert-dismissible fade show z-3 " role="alert">
                <strong>Successful!</strong> your Book is added .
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
                <input type="text" class="form-control" name="Book_Name" />
                <span class="text-danger"><?php if (!empty($booknameError)) {
                                                echo $booknameError;
                                            } ?></span>
            </div>
            <br>
            <div class="form-group">
                <label class="form-label text-light">Select Section</label>
                <br>
                <select name="section" id="section">
                    <option value="NotSelected">Select Section</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                    <option value="E">E</option>
                </select>
                <span class="text-danger"><?php if (!empty($sectionError)) {
                                                echo $sectionError;
                                            } ?></span>
            </div>
            <br>
            <div class="form-group">
                <label class="text-light">Author</label>
                <input type="text" class="form-control" name="Author" />
                <span class="text-danger"><?php if (!empty($authorError)) {
                                                echo $authorError;
                                            } ?></span>
            </div>
            <br>
            <div class="form-group">
                <label class="text-light">Total Books</label>
                <input type="text" class="form-control" name="total_books" />
                <span class="text-danger"><?php if (!empty($total_books_Error)) {
                                                echo $total_books_Error;
                                            } ?></span>
            </div>
            <br>
            <div class="form-group">
                <label class="text-light">Available Books</label>
                <input type="text" class="form-control" name="available_books" />
                <span class="text-danger"><?php if (!empty($available_books_Error)) {
                                                echo $available_books_Error;
                                            } ?></span>
            </div>
            <br>
            <br>
            <div class="row">
                <div class="col-sm-8"></div>
                <div class="col-sm-2">
                    <a class="btn btn-outline-warning w-100 text-light" href="index.php" role="button">Back</a>
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-outline-warning text-light" style="width:100%">Add Book</button>
                </div>
            </div>
        </form>
    </div>
</body>

</html>