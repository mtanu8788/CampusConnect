<?php

require 'partials/_dbconnect.php';

$thid = $_GET['id'];
$catid = $_GET['catid'];

$sql = "DELETE FROM threads WHERE thread_id = $thid";

$result = mysqli_query($conn,$sql);

if ($result) {
    header("Location: http://localhost/CampusConnect/Forum/threadlist.php?catid=$catid");
}else{
    echo "error occured";
}

?>