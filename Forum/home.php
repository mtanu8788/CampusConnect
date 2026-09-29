<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Campus Connect | Forum</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
  <style>
    body {
      font-family: 'Nunito', sans-serif;
      background: rgb(238, 174, 202);
      background: radial-gradient(circle, rgba(238, 174, 202, 1) 0%, rgba(148, 187, 233, 1) 100%);
      animation: fadeIn 1.5s ease-out;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    h1.text-center {
      margin-bottom: 40px;
      color: #333;
      font-weight: 700;
    }

    .card {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(10px);
      border: none;
      transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
      border-radius: 15px;
      overflow: hidden;
    }

    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
    }

    .card-img-top {
      height: 180px;
      object-fit: cover;
      transition: transform 0.5s ease-in-out;
    }

    .card:hover .card-img-top {
      transform: scale(1.1);
    }

    .card-body {
      transition: background-color 0.5s ease;
    }

    .card-title {
      color: #007bff;
      transition: color 0.3s ease;
    }

    .card-text {
      color: #555;
    }

    .btn-outline-primary {
      border: 2px solid #007bff;
      color: #007bff;
      background-size: 300% 100%;
      transition: all 0.4s ease-in-out;
    }

    .btn-outline-primary:hover {
      color: #fff;
      background-image: linear-gradient(to right, #007bff, #654ea3, #007bff);
    }

    <?php require 'partials/_navbarcss.php'; ?>
    <?php require 'partials/_footercss.php'; ?>
  </style>
</head>

<body>
  <?php require 'partials/_header.php' ?>
  <?php require 'partials/_dbconnect.php' ?>

  <div class="container my-5">
    <h1 class="text-center">Explore Categories</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <!-- Your PHP code for fetching and displaying categories goes here -->
      <?php
      $sql = "SELECT * FROM `categories`";
      $result = mysqli_query($conn, $sql);
      while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="col">
      <div class="card h-100">
        <img src="https://source.unsplash.com/1000x1000/?' . $row['category_name'] . '" class="card-img-top" alt="Image for This Category">
        <div class="card-body">
          <h5 class="card-title">' . $row['category_name'] . '</h5>
          <p class="card-text">' . substr($row['category_description'], 0, 90) . '...</p>
        </div>
        <div class="card-footer">
          <small class="text-body-secondary"><a href="threadlist.php?catid=' . $row['category_id'] . '"><button class="btn btn-outline-primary">View Thread</button></a></small>
        </div>
      </div>
    </div>';
      }
      ?>
    </div>
  </div>

  <?php require 'partials/_footer.php' ?>
</body>

</html>