<?php

require 'partials/_dbconnect.php';

$cid = $_GET['id'];
$thread_id = $_GET['threadid'];

$sql = "DELETE FROM comments WHERE comment_id = $cid";

$result = mysqli_query($conn,$sql);

if ($result) {
    header("Location: http://localhost/CampusConnect/Forum/thread.php?threadid=$thread_id");
}else{
    echo "error occured";
}

?>