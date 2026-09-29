<?php
session_start();
if (!isset($_SESSION['isteacher'])) {
    header("location: http://localhost/campusconnect/");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Home Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to bottom right, #007bff, #654ea3);
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            height: auto;
            min-height: 100vh;
            padding-top: 60px;
            /* Adjust based on navbar height */
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: rgba(0, 123, 255, 0.8);
            /* Semi-transparent navbar background */
            color: #ffffff;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            /* Ensure navbar is above other content */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            /* Subtle shadow for depth */
        }

        .navbar .logo {
            font-size: 20px;
            font-weight: bold;
        }

        .navbar ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .navbar ul li {
            margin-left: 20px;
        }

        .navbar ul li a {
            color: #ffffff;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .navbar ul li a:hover {
            color: #ffd700;
            /* Gold color on hover */
        }

        .content {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
            /* Spacing from navbar */
        }

        .card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            border-radius: 10px;
            padding: 20px;
            width: 200px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
            background-color: rgba(255, 255, 255, 0.2);
        }

        .card i {
            font-size: 40px;
            margin-bottom: 10px;
            color: #ffffff;
        }

        .card h3 {
            color: #ffffff;
            font-size: 20px;
        }

        .welcome-message {
            background-color: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            width: 80%;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            animation: slideIn 1s ease-out;
        }

        @keyframes slideIn {
            0% {
                transform: translateY(-20px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .welcome-message h2 {
            color: #ffffff;
            margin-bottom: 10px;
        }

        .welcome-message p {
            color: #ffffff;
            font-size: 16px;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="logo">Teacher's Dashboard</div>
        <ul>
            <li><a href="http://localhost/CampusConnect/">Home</a></li>
            <li><a href="http://localhost/campusconnect/Events/admin.php">Events</a></li>
            <li><a href="http://localhost/CampusConnect/Forum/home.php">Forums</a></li>
            <li><a href="http://localhost/campusconnect/Library/">Library</a></li>
            <li><a href="http://localhost/campusconnect/Attendance/">Attendance</a></li>
            <li><a href="http://localhost/campusconnect/Notes/demo.php">Resources</a></li>
            <li><a href="logout.php">Logout</a></li>
            <li><a> </a></li>
            <li><a> </a></li>
        </ul>
    </nav>

    <div class="welcome-message">
        <h2>Welcome Back, Teacher!</h2>
        <p>Your platform for interactive teaching and engaging with students awaits. Dive into today's tasks with
            enthusiasm!</p>
    </div>

    <div class="content">
        <a href="http://localhost/campusconnect/Events/admin.php">
            <div class="card">
                <i class="fas fa-calendar-alt"></i>
                <h3>Events</h3>
            </div>
        </a>
        <a href="http://localhost/CampusConnect/Forum/home.php">
            <div class="card">
                <i class="fas fa-comments"></i>
                <h3>Forums</h3>
            </div>
        </a>
        <a href="http://localhost/campusconnect/Library/">
            <div class="card">
                <i class="fas fa-book"></i>
                <h3>Library</h3>
            </div>
        </a>
        <a href="http://localhost/campusconnect/Attendance/">
            <div class="card">
                <i class="fas fa-chart-line"></i>
                <h3>Attendance</h3>
            </div>
        </a>
        <a href="http://localhost/campusconnect/Notes/demo.php">
            <div class="card">
                <i class="fas fa-chalkboard-teacher"></i>
                <h3>Class Resources</h3>
            </div>
        </a>
        <a href="http://localhost/campusconnect/campusmap/">
            <div class="card">
                <i class="fas fa-map-marked-alt"></i>
                <h3>Campus Map</h3>
            </div>
        </a>
        <a href="http://localhost/campusconnect/Login/studentregister.php">
            <div class="card">
                <i class="fas fa-user-graduate"></i>
                <h3>Students</h3>
            </div>
        </a>
    </div>

</body>

</html>