<?php 
session_start();
if (!isset($_SESSION['isteacher'])) {
  header("Location: http://localhost/CampusConnect/");
}
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <style>
      body {
        font-family: Arial, sans-serif;
        background-color: rgb(238, 174, 202);
        background: radial-gradient(circle, rgba(238, 174, 202, 1) 0%, rgba(148, 187, 233, 1) 100%);
        margin: 0;
        padding: 0;
      }
      <?php require '_navbarcss.php';?>

      .jumbotron {
        max-width: 800px;
        margin: 50px auto;
        padding: 40px;
        background-color: #E6E6FA;
        border-radius: 20px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        text-align: center;
        transition: transform 0.3s ease;
      }

      .jumbotron:hover {
        transform: scale(1.05);
      }

      h1 {
        color: #333;
        margin-bottom: 30px;
      }

      .options {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
      }

      .options div {
        width: 250px;
        margin: 20px;
        padding: 20px;
        border-radius: 10px;
        background-color: #f2f2f2;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        transition: background-color 0.3s ease, transform 0.3s ease;
        cursor: pointer;
      }

      .options div:hover {
        background-color: #e0e0e0;
        transform: translateY(-5px);
      }

      .options i {
        font-size: 48px;
        margin-bottom: 10px;
        color: #4B0082;
      }

      .options span {
        font-size: 20px;
        color: #333;
      }
    </style>
  </head>

  <body>
    <?php require '_header.php'; ?>
    <div class="jumbotron">
      <h1>Attendance System</h1>
      <div class="options">
        <div onclick="window.location.href='takeattendance.php'">
          <i class="fas fa-user-check"></i>
          <span>Take Attendance</span>
        </div>
        <div onclick="window.location.href='update_attendance.php'">
          <i class="fas fa-edit"></i>
          <span>Update Attendance</span>
        </div>
        <div onclick="window.location.href='attendancerecord.php'">
          <i class="fas fa-eye"></i>
          <span>View Attendance</span>
        </div>
      </div>
    </div>
  </body>

</html>