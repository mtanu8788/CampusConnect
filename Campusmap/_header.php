<?php
echo '
<nav class="navbar  navbar-expand-lg">
<div class="container-fluid">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-center" id="navbarNavDropdown">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="http://localhost/CampusConnect/">Home</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link" href="http://localhost/campusconnect/Events/admin.php">Events</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="http://localhost/campusconnect/Events/admin.php">Recent Events</a></li>
                    <li><a class="dropdown-item" href="http://localhost/campusconnect/Events/branches/ifevent.php">IF Events</a></li>
                    <li><a class="dropdown-item" href="http://localhost/campusconnect/Events/branches/coevent.php">CO Events</a></li>
                </ul>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link" href="http://localhost/CampusConnect/Forum/home.php">Forum</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="http://localhost/CampusConnect/Forum/threadlist.php?catid=1">Events Forum</a></li>
                    <li><a class="dropdown-item" href="http://localhost/CampusConnect/Forum/threadlist.php?catid=2">Documents Forum</a></li>
                    <li><a class="dropdown-item" href="http://localhost/CampusConnect/Forum/threadlist.php?catid=4">Study Forum</a></li>
                </ul>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link" href="#">Academics</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="http://localhost/CampusConnect/Notes/demo.php">Notes</a></li>
                    <li><a class="dropdown-item" href="http://localhost/campusconnect/library/">Library</a></li>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="http://localhost/campusconnect/campusmap/">Campusmap</a>
            </li>
        </ul>
    </div>
</div>
</nav>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){
function isTouchDevice() {
    return (("ontouchstart" in window) ||
           (navigator.maxTouchPoints > 0) ||
           (navigator.msMaxTouchPoints > 0));
}

if (!isTouchDevice()) {
    // Apply hover effect for non-touch devices
    $(".dropdown").hover(function() {
        $(this).find(".dropdown-menu").stop(true, true).delay(100).fadeIn(500);
    }, function() {
        $(this).find(".dropdown-menu").stop(true, true).delay(100).fadeOut(500);
    });
}
});
</script>';

?>