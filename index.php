<?php
session_start();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CampusConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <style>
        body {
            overflow-x: hidden;
            /* Prevent horizontal overflow */
        }

        .carousel-item img {
            max-height: 500px;
            /* Sets the maximum height for the images */
            object-fit: cover;
            /* Ensures the images cover the area without distorting their aspect ratio */
            width: 100%;
            /* Ensures the images are full width */
            margin: auto;
            /* Centers the images if they don't cover the full width */
        }

        .carousel-inner {
            max-height: 500px;
            /* Ensures the carousel itself does not exceed this height */
        }

        .top-caption {
            top: 0;
            right: 50%;
            bottom: auto;
            left: 50%;
            transform: translate(-50%, 20px);
            width: 100%;
            text-align: center;
        }

        <?php require 'Forum/partials/_navbarcss.php'; ?>.card:hover {
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
            transform: scale(1.05);
            transition: transform .2s;
        }

        .card-body h5,
        .card-body p {
            transition: color .2s;
        }

        .card:hover .card-body h5,
        .card:hover .card-body p {
            color: #1f51ff;
        }

        .card:hover .btn-outline-primary {
            background-color: #1f51ff;
            color: #ffffff;
        }

        .card {
            border: none;
            transition: transform 0.5s ease, box-shadow 0.5s ease;
            /* Smooth transformation and shadow */
        }

        .card-img-top {
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: #fff;
            /* Contrast against the #1f51ff background */
            border-radius: 50%;
            padding: 10px;
        }

        .carousel-indicators [data-bs-target] {
            background-color: #fff;
            /* Visible indicators against the dark background */
        }

        .carousel-caption {
            background: rgba(0, 0, 0, 0.5);
            /* Improve legibility of text over images */
            border-radius: 10px;
            padding: 10px;
        }

        /* General styling for the carousel container */
        .swiper-container {
            overflow: hidden;
            border-radius: 20px;
            /* Rounded corners for the carousel */
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            /* Shadow for depth */
        }

        /* Styling for individual slides */
        .swiper-slide {
            text-align: center;
            font-size: 18px;
            background: #FFFFFF;
            /* Light background for the card */
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-radius: 15px;
            /* Rounded corners for each slide/card */
            overflow: hidden;
            /* Ensures content respects border radius */
        }

        /* Enhance the visual appearance of images */
        .swiper-slide img {
            width: auto;
            max-width: 100%;
            display: block;
            transition: transform 0.5s ease;
            /* Smooth transition for scaling */
        }

        .swiper-slide:hover img {
            transform: scale(1.05);
            /* Slightly enlarges the image on hover */
        }

        /* Style for the event name */
        .event-name {
            background-color: #1f51ff;
            /* Theme color for the event name background */
            color: #fff;
            /* White text color */
            font-size: 16px;
            padding: 10px 0;
            /* Padding for spacing */
            font-weight: bold;
            /* Makes text bold */
            transition: background-color 0.3s ease;
            /* Smooth background color transition */
        }

        .swiper-slide:hover .event-name {
            background-color: #1633b5;
            /* Darker shade on hover */
        }

        /* Custom styling for navigation buttons */
        .swiper-button-prev,
        .swiper-button-next {
            color: #fff;
            background-color: #1f51ff;
            /* Theme color */
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .swiper-pagination {
            display: none !important;
        }

        .swiper-button-prev:hover,
        .swiper-button-next:hover {
            background-color: #1633b5;
            /* Darker shade on hover */
        }

        .swiper-button-prev::after,
        .swiper-button-next::after {
            font-size: 1.2rem;
        }

        .event-image-container {
            position: relative;
            overflow: hidden;
        }

        .event-description {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: rgba(0, 0, 0, 0.7);
            /* Semi-transparent background */
            color: #fff;
            /* White text color */
            padding: 10px;
            /* Padding around the text */
            transform: translateY(100%);
            /* Initially hide the description */
            transition: transform 0.3s ease-in-out;
            /* Smooth transition for the effect */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .event-image-container:hover .event-description {
            transform: translateY(0);
            /* Move the description into view */
        }

        /* Ensure the image covers the area and aligns with the hover effect */
        .swiper-slide img {
            transition: transform 0.3s ease-in-out;
        }

        .swiper-slide:hover img {
            transform: scale(1.1);
            /* Optional: Scale up the image slightly on hover */
        }

        .event-image-container {
            position: relative;
            overflow: hidden;
        }

        .event-image-container img {
            display: block;
            width: 100%;
            transition: opacity 0.3s ease;
            /* Transition for the overlay effect */
        }

        .black-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0);
            /* Initially transparent */
            transition: background 0.3s ease;
            /* Smooth transition for background */
        }

        .event-description {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0;
            /* Initially hidden */
            background: rgba(255, 255, 255, 0.9);
            /* Semi-transparent white background for the text */
            color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
            transition: opacity 0.3s ease;
            /* Transition for the text visibility */
            border: 3px solid white;
            /* White border for the description */
            box-sizing: border-box;
        }

        .event-image-container:hover .black-overlay {
            background: rgba(0, 0, 0, 0.5);
            /* Semi-transparent black overlay on hover */
        }

        .event-image-container:hover .event-description {
            opacity: 1;
            /* Make the description visible on hover */
        }

        .vision-mission-container {
            display: flex;
            justify-content: space-between;
            align-items: stretch;
            /* Ensures items have equal height */
            gap: 20px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f8f9fa;
            /* Light background for contrast */
            max-width: 1200px;
            /* Adjust based on your layout */
        }

        .vision-panel,
        .mission-panel {
            flex: 1;
            padding: 20px;
            border-radius: 10px;
            background-color: #1f51ff;
            /* Matching the theme color */
            color: #ffffff;
            /* Text color */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            /* Initial soft shadow for depth */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            /* Distributes space inside the panel */
        }

        .vision-panel h2,
        .mission-panel h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        .vision-panel p,
        .mission-panel p {
            text-align: justify;
            font-size: 16px;
            line-height: 1.6;
        }

        .vision-panel:hover,
        .mission-panel:hover {
            transform: translateY(-5px);
            /* Subtle lift effect on hover */
            box-shadow: 0 12px 16px rgba(0, 0, 0, 0.3);
            /* Enhanced shadow on hover for more depth */
        }

        @media (max-width: 768px) {
            .vision-mission-container {
                flex-direction: column;
            }
        }

        .principals-desk {
            background: linear-gradient(to right, #1f51ff, #9eafff);
            padding: 60px 0;
            color: #fff;
            text-align: center;
        }

        .principal-message {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 20px;
            backdrop-filter: blur(5px);
        }

        .principal-photo {
            background-image: url('principal.jpg');
            background-size: cover;
            border-radius: 50%;
            width: 150px;
            height: 150px;
            border: 4px solid #fff;
            transform: translatey(0);
            transition: transform 0.5s ease;
        }

        .message-content h2 {
            margin-bottom: 20px;
            font-size: 24px;
        }

        .message-content p {
            margin-bottom: 20px;
            font-size: 16px;
            opacity: 0.9;
        }

        .read-more-btn {
            background-color: #fff;
            color: #1f51ff;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s, color 0.3s;
        }

        .read-more-btn:hover {
            background-color: #1f51ff;
            color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .principal-message:hover .principal-photo {
            transform: translateY(-10px);
        }

        @media (max-width: 768px) {
            .principal-message {
                flex-direction: column;
            }

            .principal-photo,
            .message-content {
                width: 80%;
                max-width: 300px;
            }
        }

        <?php require 'Forum/partials/_footercss.php'; ?>.login-btn {
            background-color: #ffffff;
            /* White background */
            color: #1f51ff;
            /* Blue text */
            border: 2px solid #1f51ff;
            /* Blue border */
            border-radius: 25px;
            /* Rounded corners */
            padding: 5px 15px;
            transition: all 0.3s ease;
            /* Smooth transition for hover effects */
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            /* Blue background on hover */
            color: #ffffff;
            /* White text on hover */
        }

        .login-bar {
            background-color: #1f51ff;
            /* Blue background for the bar */
            padding: 10px 0;
            /* Padding for the bar */
        }
    </style>
</head>

<body>

    <div class="login-bar">
        <div class="container">
            <?php
             if (isset($_SESSION['loggedin'])){
                if (isset($_SESSION['isteacher'])) {
                    echo '<div class="d-flex justify-content-end">
                    <button class="login-btn"><a href="Login/teacherhome.php" style="text-decoration:none">Teacher\'s Dashboard</a></button>
                    </div>';
                } else {
                    echo '<div class="d-flex justify-content-end">
                    <button class="login-btn"><a href="Login/studenthome.php" style="text-decoration:none">Student\'s Dashboard</a></button>
                    </div>';
                }
            } else {
                echo '<div class="d-flex justify-content-end">
                    <!-- Teacher Login Button -->
                    <button class="login-btn"><a href="Login/teacherlogin.php" style="text-decoration:none">Teacher
                            Login</a></button>
    
                    <!-- Student Login Button -->
                    <button class="login-btn"><a href="Login/studentlogin.php" style="text-decoration:none">Student
                            Login</a></button>
                </div>';
            }
            ?>
        </div>
    </div>

    <div class="row" style="background-color:lightgray">
        <div class="col-sm-2"></div>
        <div class="col-sm-8">
            <div class="row">
                <div class="col-sm-3 mt-3">
                    <img src="Home/logo1.jpg" alt="Logo">
                </div>
                <div class="col-sm-9"><br>
                    <h5 style="color:red" align="center">Government Polytechnic.</h5>
                    <h3 style="color:blue" align="center">Puranmal Lahoti Government Polytechnic.</h3>
                    <h5 style="color:red" align="center">Chhatrapati Shivaji Maharaj Chowk, Ausa Road, Latur.</h5>
                </div>
            </div>
        </div>
        <div class="col-sm-2"></div>
    </div>

    <?php require 'Forum/partials/_header.php'; ?>

    <!-- Carousel -->
    <div id="carouselExampleCaptions" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="Home/c3.jpeg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="Home/c1.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="Home/c2.jpg" class="d-block w-100" alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <hr>

    <!-- Vission and Mission -->
    <div class="vision-mission-container">
        <div class="vision-panel">
            <h2>Vision</h2>
            <p>To provide skill-based quality technical education for students to become competitive engineers to meet
                the latest technological and industrial needs for socio-economic development of society.</p>
        </div>
        <div class="mission-panel">
            <h2>Mission</h2>
            <p>To create multi-disciplinary engineers having quality consciousness and knowledge of standard practices.
                To develop proactive personalities to help industry and society meet socio-economic challenges. To
                nurture human values in students.</p>
        </div>
    </div>

    <!-- Our Leadership -->
    <div>
        <section id="team" class="py-5" style="background-color: #f8f9fa;">
            <div class="container">
                <h2 class="mb-4 text-center" style="color: #1f51ff;">Our Leadership</h2>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <!-- Cards for Principal, Secretary, Director -->
                    <!-- Example for one card; replicate for others -->
                    <div class="col">
                        <div class="card h-100">
                            <div class="row g-0">
                                <div class="col-md-4 d-flex align-items-center" style="background-color: #1f51ff;">
                                    <img src="Home/director.png" class="img-fluid rounded-start" alt="Principal" style="object-fit: cover; width: 100%; height: 100%;">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title" style="color: #1f51ff;">Dr. Vinod M. Mohitkar</h5>
                                        <p class="card-text">Director, Technical Education, M.S.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Repeat for Secretary and Director -->
                    <div class="col">
                        <div class="card h-100">
                            <div class="row g-0">
                                <div class="col-md-4 d-flex align-items-center" style="background-color: #1f51ff;">
                                    <img src="Home/secretary.jpg" class="img-fluid rounded-start" alt="Principal" style="object-fit: cover; width: 100%; height: 100%;">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title" style="color: #1f51ff;">Shri. Vikas Chandra Rastogi</h5>
                                        <p class="card-text">Principal Secretary, Higher & Technical Education</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100">
                            <div class="row g-0">
                                <div class="col-md-4 d-flex align-items-center" style="background-color: #1f51ff;">
                                    <img src="Home/principal.png" class="img-fluid rounded-start" alt="Principal" style="object-fit: cover; width: 100%; height: 100%;">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title" style="color: #1f51ff;">Prof. V.D.Nitnaware</h5>
                                        <p class="card-text">Principal, Puranmal Lahoti Govt.Polytechnic, Latur</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Principal's desk -->
    <section class="principals-desk">
        <div class="container">
            <h2 class="section-title">Principal's Desk</h2>
            <div class="principal-message">
                <img src="Home/principal.png" alt="Principal" class="principal-photo">
                <div class="message-content">
                    <h3>Welcome Message from Our Principal</h3>
                    <p>It gives me an immense pleasure to welcome you all, to Puranmal Lahoti Government Polytechnic
                        Latur (also referred to as PLGPL), which is the Maharashtra’s one of the oldest and reputed
                        Institute established in 1958 as a private Technical Institute and handed over to Maharashtra
                        Government in 1962. <br> Puranmal Lahoti Government Polytechnic Latur had a distinguished
                        history in EE, ME, CE, ET, CO, IT departments with excellent results, whose objective is to
                        march around the central pivot of dynamic student's desire to become a skilled Engineer and
                        responsible citizen for the growth of the nation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Events -->
    <div class="container m-5">
        <h2 class="text-center" style="color:#1f51ff">Our Events</h2>
        <p class="m-4 text-center">Celebrating culture and technology with exceptional spirit.</p>
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "iforum";
                $conn = mysqli_connect($servername, $username, $password, $dbname);

                $query1 = "SELECT * FROM events ORDER BY eventdate desc";
                $data   = mysqli_query($conn, $query1);
                $query1 = "SELECT * FROM events ORDER BY eventdate desc";
                $data   = mysqli_query($conn, $query1);
                // $total  = mysqli_num_rows($data);

                $count = 0;
                while ($result = mysqli_fetch_assoc($data)) {

                    # code...
                    $count++;
                    echo "<div class='swiper-slide'>
                    <div class='event-image-container'>
                        <img src='" . "http://localhost/campusconnect/events/" . $result['eventimg'] . "' style='height:400px; width: 400px;' alt='Event 1'>
                        <div class='black-overlay'></div> <!-- Black overlay element -->
                        <div class='event-description'>
                        <p>" . $result['eventinfo'] . "</p>
                        </div>
                        </div>
                    <div class='event-name'>" . $result['eventname'] . "</div>
                </div>";
                    if ($count >= 6) {
                        break;
                    }
                }
                ?>

                <!-- Additional slides as needed -->
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>

    </div>

    <?php require 'Forum/partials/_footer.php'; ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Check if the device is not touch-enabled
            if (!("ontouchstart" in document.documentElement)) {
                document.querySelectorAll('.dropdown').forEach(function(dropdown) {
                    dropdown.addEventListener('mouseover', function(e) {
                        let dropdownMenu = this.querySelector('.dropdown-menu');
                        if (dropdownMenu) {
                            dropdownMenu.classList.add('show');
                        }
                    });

                    dropdown.addEventListener('mouseout', function(e) {
                        let dropdownMenu = this.querySelector('.dropdown-menu');
                        if (dropdownMenu) {
                            dropdownMenu.classList.remove('show');
                        }
                    });
                });
            }
        });
    </script>

    <script>
        var swiper = new Swiper('.mySwiper', {
            slidesPerView: 3,
            spaceBetween: 30,
            slidesPerGroup: 1,
            loop: true,
            loopFillGroupWithBlank: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
        });
    </script>

</body>

</html>