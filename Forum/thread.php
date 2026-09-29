<?php
session_start();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iForum Coding|Development</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"
        integrity="sha384-fbbOQedDUMZZ5KreZpsbe1LCZPVmfTnH7ois6mU1QK+m14rQ1l2bGBq41eYeM/fS"
        crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <style>
        #ques {
            min-height: 339px;
        }

        <?php require 'partials/_navbarcss.php'; ?>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: rgb(238, 174, 202);
            background: radial-gradient(circle, rgba(238, 174, 202, 1) 0%, rgba(148, 187, 233, 1) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            min-height: 100vh;
            padding-top: 20px;
            padding-bottom: 60px;
            /* Space for the footer */
        }

        .jumbotron,
        .container {
            background-color: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 800px;
        }

        .btn-success {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-success:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        textarea.form-control {
            background: rgba(255, 255, 255, 0.8);
            color: #000;
        }

        /* Customize the look of the form and comments to match the theme */
        form {
            margin-top: 20px;
        }

        h1 {
            color: #ffffff;
            margin: 20px 0;
        }

        /* Add animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .jumbotron,
        .container {
            animation: fadeInUp 0.5s ease-out;
        }
    </style>
</head>

<body>
    <?php require 'partials/_header.php' ?>
    <?php require 'partials/_dbconnect.php' ?>
    <?php
    if (isset($_SESSION['name'])) {
        $cuser = $_SESSION['name'];
    } else {
        $cuser = "";
    }
    $id = $_GET['threadid'];
    $sql = "SELECT * FROM `threads` where thread_id = $id";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $title = $row['thread_title'];
        $desc = $row['thread_desc'];
        $postedby = $row['thread_user_id'];
    }
    ?>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $thuid = $_SESSION['name'];
        $comment = $_POST['comment'];
        $sql = "INSERT INTO `comments` (`comment_content`, `thread_id`, `comment_by`, `comment_time`) VALUES ('$comment', '$id', '$thuid', current_timestamp());";
        $result = mysqli_query($conn, $sql);

    }
    ?>

    <!-- fetch categories -->
    <div class="container my-5">
        <div class="jumbotron">
            <h1 class="display-4 text-dark">
                <?php echo $title ?>
            </h1>
            <p class="lead">
                <?php echo $desc ?>
            </p>
            <hr class="my-4">
            <p>This is a peer to peer forum.No spam / Advertising / Self-promotion in the Forums is not allowed.Do not
                post copy-right material.Do not post offensive post,links,images.Do not cross post questions.Remain
                respectful of all users all the time</p>
            <p>Posted by <b>
                    <?php echo $postedby; ?>
                </b></p>
        </div>
    </div>

    <?php
    if (isset($_SESSION['loggedin'])) {
        echo '<div class="container">
        <h1 class="text-dark">Post Comment</h1>
        <form method="POST" action="' . $_SERVER["REQUEST_URI"] . '">
                <div class="mb-3">
                    <label for="desc" class="form-label">Type Your Comment</label>
                    <textarea class="form-control" name="comment" id="comment" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-success">Post Comment</button>
            </form>
        </div>';
    }

    ?>

    <div class="container" id="ques">
        <h1 class="text-dark">Discussions</h1>
        <?php
        $id = $_GET['threadid'];
        $sql = "SELECT * FROM `comments` WHERE thread_id = $id ORDER BY comment_time DESC";
        $result = mysqli_query($conn, $sql);
        $noresult = true;
        while ($row = mysqli_fetch_assoc($result)) {
            $noresult = false;
            $cid = $row['comment_id'];
            $comment_time = $row['comment_time'];
            $content = $row['comment_content'];
            $commentby = $row['comment_by'];

            $out = '<div class="media my-3">
            <div class="media-body">
                <img src="du.png" alt="" class="mr-3" width="54px">
                <p class="font-weight-bold my-0"><b>' . $commentby . '</b> at ' . $comment_time . '</p>';
            if (isset($_SESSION['isteacher']) || $commentby == $cuser) {
                $out .= '<form action="delete_comment.php?id=' . $cid . '&threadid=' . $id . '" method="POST">
                            <input type="hidden" name="thread_id" value="THREAD_ID_HERE">
                            <button type="submit" class="btn btn-danger delete-btn">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>';
            }
            $out .= $content . '
            </div>';
            echo $out;
        }
        ?>
    </div>
    </div>

    <?php require 'partials/_footer.php' ?>

</body>

</html>