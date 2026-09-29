<?php
session_start();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>iForum Coding | Development</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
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
        }

        .jumbotron {
            width: 100%;
            /* Ensures it fits the width of its parent */
            margin: 0;
            /* Resets any default margin */
            padding: 20px;
            /* Consistent padding */
            background-color: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Adjust the container to ensure consistent padding and centralized layout */
        .container {
            max-width: 800px;
            /* Prevents the container from becoming too wide */
            width: 90%;
            /* Responsive width */
            margin: 20px auto;
            /* Centers the container and adds vertical spacing */
            background-color: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            /* Consistent padding */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        @keyframes bodyFadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        #ques {
            min-height: 339px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-success {
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-success:hover {
            background-color: #28a745;
            transform: translateY(-5px);
        }

        .media,
        .jumbotron-fluid {
            opacity: 0;
            animation: fadeInUp 0.5s ease-out forwards;
            animation-delay: 0.3s;
        }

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

        .form-control:focus {
            box-shadow: none;
            border-color: #6e8efb;
        }

        .alert-success {
            animation: fadeInDown 0.4s ease-out forwards;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .delete-btn {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin: 10px;
        }

        .delete-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .delete-btn i {
            margin-right: 5px;
        }

        .card {
            background-color: #ffffff;
            /* Light background for better readability */
            color: #333;
            /* Dark text for contrast */
            border: 1px solid #ddd;
            /* Subtle border */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            /* Soft shadow for depth */
            transition: box-shadow 0.2s ease-in-out;
        }

        .card:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            /* Enhanced shadow on hover */
        }

        .card-img-top {
            width: 100%;
            /* Ensure the image covers the card top */
            height: 180px;
            /* Fixed height for uniformity */
            object-fit: cover;
            /* Maintain aspect ratio */
        }

        .card-body {
            padding: 15px;
            /* Spacing inside the card */
        }

        .card-title {
            margin-bottom: 10px;
            /* Space below the title */
            font-weight: bold;
            /* Emphasize the title */
        }

        .card-text {
            font-size: 14px;
            /* Suitable font size for readability */
            color: #666;
            /* Slightly lighter text for the description */
        }

        .card-footer {
            background-color: #f8f9fa;
            /* Light footer background */
            border-top: 1px solid #eee;
            /* Subtle top border for separation */
            padding: 10px 15px;
            /* Spacing */
        }

        .btn-outline-primary {
            border-color: #007bff;
            /* Match the primary color */
            color: #007bff;
            /* Text color */
        }

        .btn-outline-primary:hover {
            background-color: #007bff;
            /* Background on hover */
            color: #ffffff;
            /* Text color on hover */
        }

        <?php require 'partials/_navbarcss.php'; ?>
    </style>
</head>

<body>
    <?php require 'partials/_header.php' ?>
    <?php require 'partials/_dbconnect.php' ?>
    <?php
    $cid = $_GET['catid'];
    $sql = "SELECT * FROM `categories` where category_id = $cid";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $catname = $row['category_name'];
        $catdesc = $row['category_description'];
    }
    ?>

    <?php
    $showAlert = false;
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $thtitle = $_POST['title'];
        $thdesc = $_POST['desc'];
        $thuid = $_SESSION['name'];
        $sql = "INSERT INTO `threads` (`thread_title`, `thread_desc`, `thread_cat_id`, `thread_user_id`, `timestamp`) VALUES ('$thtitle', '$thdesc', '$cid', '$thuid', current_timestamp());";
        $result = mysqli_query($conn, $sql);
        $showAlert = true;
        if ($showAlert) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success</strong> Your Thread has been added.Please wait while community respond.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>';
        }
    }
    ?>

    <!-- fetch categories -->
    <div class="container my-5">
        <div class="jumbotron">
            <h1 class="display-4">Welcome To
                <?php echo $catname ?> Forum!
            </h1>
            <p class="lead">
                <?php echo $catdesc ?>
            </p>
            <hr class="my-4">
            <p>This is a peer to peer forum.No spam / Advertising / Self-promotion in the Forums is not allowed.Do not
                post copy-right material.Do not post offensive post,links,images.Do not cross post questions.Remain
                respectful of all users all the time</p>
        </div>
    </div>

    <?php
    if (isset($_SESSION['loggedin'])) {
        echo '
            <div class="container">
            <h1>Start New Discussion</h1>
        <form method="POST" action="' . $_SERVER["REQUEST_URI"] . '">
            <div class="mb-3">
                <label for="title" class="form-label">Discussion Title</label>
                <input type="text" class="form-control" id="title" name="title" aria-describedby="emailHelp">
                <div id="emailHelp" class="form-text">Keep your title as short as possible.</div>
            </div>
            <div class="mb-3">
                <label for="desc" class="form-label">Ellaborate Your Concern</label>
                <textarea class="form-control" name="desc" id="desc" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-success">Submit</button>
            </form>
            </div>';
    }
    ?>

    <div class="container" id="ques">
        <h1>Browse Discussion</h1>
        <?php
        $id = $_GET['catid'];
        $sql = "SELECT * FROM `threads` WHERE thread_cat_id = $id ORDER BY timestamp DESC";
        $result = mysqli_query($conn, $sql);
        $noresult = true;
        while ($row = mysqli_fetch_assoc($result)) {
            $noresult = false;
            $title = $row['thread_title'];
            $desc = $row['thread_desc'];
            $id = $row['thread_id'];
            $threadtime = $row['timestamp'];
            $postedby = $row['thread_user_id'];
            if (isset($_SESSION['name'])) {
                $cuser = $_SESSION['name'];
            } else {
                $cuser = "";
            }

            $output = '<div class="media my-3">
            <div class="media-body">
                <img src="du.png" alt="" class="mr-3" width="54px">
                <p class="mb-0"><b>' . $postedby . ' </b>at ' . $threadtime . '</p>';

            if (isset($_SESSION['isteacher']) || $postedby == $cuser) {
                $output .= '<form action="delete_thread.php?id=' . $id . '&catid=' . $cid . '" method="POST">
                        <input type="hidden" name="thread_id" value="THREAD_ID_HERE">
                        <button type="submit" class="btn btn-danger delete-btn">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>';
            }
            $output .= '<h5 class="mt-0"><a href="thread.php?threadid=' . $id . '">' . $title . '</a></h5>
                ' . $desc . '
            </div>';
            echo $output;
        }
        if ($noresult) {
            // echo '<b>Be the first person to ask a question</b>';
            echo '<div class="jumbotron jumbotron-fluid">
                <div class="container">
                    <h1 class="display-4">No Results Found</h1>
                    <p class="lead">Be the first person to start a discussion</p>
                </div>
            </div>';
        }
        ?>
    </div>
    <?php require 'partials/_footer.php' ?>
</body>

</html>