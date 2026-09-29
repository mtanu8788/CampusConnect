    <?php
    session_start();
    ?>

    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Notes</title>
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
        <style>
            <?php require "_navbarcss.php";?>
            body {
                background: rgb(238, 174, 202);
                background: radial-gradient(circle, rgba(238, 174, 202, 1) 0%, rgba(148, 187, 233, 1) 100%);
                font-family: Arial, sans-serif;
                color: white;
                animation: fadeIn 0.5s ease;
            }

            .card {
                border: none;
                border-radius: 15px;
                box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
                background-color: rgba(255, 255, 255, 0.1);
                color: white;
            }

            .card:hover {
                transform: translateY(-5px);
                box-shadow: 0px 0px 20px rgba(0, 0, 0, 1);
            }

            .nav-link {
                transition: color 0.3s ease;
            }

            .nav-link:hover {
                color: rgba(255, 255, 255, 0.8);
            }

            .btn-primary {
                background-color: #007bff;
                border-color: #007bff;
                transition: all 0.3s ease;
            }

            .btn-primary:hover {
                background-color: #0056b3;
                border-color: #0056b3;
            }

            .table {
                border-radius: 10px;
                overflow: hidden;
                background-color: rgba(255, 255, 255, 0.5);
                color: white;
            }

            .table thead th {
                background-color: rgba(255, 255, 255, 0.1);
                color: white;
            }

            .table tbody tr:nth-child(even) {
                background-color: rgba(255, 255, 255, 0.15);
            }

            .table tbody tr:hover {
                background-color: rgba(255, 255, 255, 0.3);
            }


            .btn {
                transition: transform 0.3s ease;
            }

            .btn:hover {
                transform: scale(1.1);
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                }

                to {
                    opacity: 1;
                }
            }
        </style>
    </head>

    <body>
        <?php require "_header.php"; ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-3">
                    <div class="mt-4 card d-flex flex-column p-3 sticky-sm-top">
                        <a href="#" class="text-dark d-flex align-items-center mb-3 mb-md-0 me-md-auto text-decoration-none">
                            <span class="fs-4">Notes</span>
                        </a>
                        <hr>
                        <ul class="nav nav-pills flex-column mb-auto">
                            <li class="nav-item">
                                <a href="admin.php" class="nav-link active text-light" aria-current="page">
                                    ALL NOTES
                                </a>
                            </li>
                            <li>
                                <a href="branch/conotes.php" class="nav-link text-light">
                                    Computer Engineering
                                </a>
                            </li>
                            <li>
                                <a href="branch/ifnotes.php" class="nav-link text-light">
                                    Information Technology
                                </a>
                            </li>
                            <li>
                                <a href="branch/exnotes.php" class="nav-link text-light">
                                    Electronics Engineering
                                </a>
                            </li>
                            <li>
                                <a href="branch/eenotes.php" class="nav-link text-light">
                                    Electrical Engineering
                                </a>
                            </li>
                            <li>
                                <a href="branch/cenotes.php" class="nav-link text-light">
                                    Civil Engineering
                                </a>
                            </li>
                            <li>
                                <a href="branch/menotes.php" class="nav-link text-light">
                                    Mechanical Engineering
                                </a>
                            </li>
                        </ul>
                        <hr>
                    </div>
                </div>

                <div class="col-sm-9 mt-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">SEARCH NOTES</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-ms-6">
                                    <form action="" method="POST">
                                        <div class="form-group">
                                            <small><label>Search by Note name</label></small>
                                            <input type="text" name="note_name_search" class="form-control" placeholder="Search Note" required>
                                            <br>
                                            <button type="submit" name="search" class="btn btn-outline-info">Search</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="table-responsive">
                                    <?php
                                    require 'requires/dbconn.php';

                                    if (isset($_POST['search'])) {

                                        $note_search = $_POST['note_name_search'];
                                        $query = "SELECT * FROM `note_module` WHERE CONCAT(note_title) LIKE '%$note_search%'";
                                        $result = mysqli_query($conn, $query);

                                        if (mysqli_num_rows($result) > 0) {
                                            $i = 1;
                                    ?>
                                            <table class="table mt-4">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <td>Searched Notes</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="col">SR.NO</th>
                                                        <th scope="col">Branch</th>
                                                        <th scope="col">NOTE Title</th>
                                                        <th scope="col">NOTE Description</th>
                                                        <th scope="col">Upload Date</th>
                                                        <th scope="col">View</th>
                                                    </tr>
                                                </thead>
                                                <?php
                                                $i = 1;
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo '<tbody>
                                                            <tr>
                                                                <th scope="row">' . $i . '</th>
                                                                <th scope="row">' . $row["branch"] . '</th>
                                                                <th scope="row" id=' . $row['note_title'] . '>' . $row["note_title"] . '</th>
                                                                <th scope="row">' . $row["note_info"] . '</th>
                                                                <th scope="row">' . $row["date"] . '</th>
                                                                <td><a class="btn btn-primary" href="' . $row['folder_path'] . '" role="button" target="_blank">View</a></td>
                                                            </tr>';
                                                    $i++;
                                                }
                                            } else {   ?>
                                                <tr>
                                                    <td colspan="5" style="color:red">no data found</td>
                                                </tr><?php
                                                    }
                                                }

                                                        ?>
                                        </tbody>
                                            </table>

                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                    if (isset($_SESSION['isteacher'])) {
                        echo '<hr>
                    <div class="row">
                        <p>Adding new Notes :   <a class="btn btn-outline-warning " style="width:20% ;" href="addNotes.php" role="button">Add Notes</a></p>
                    </div>

                    <hr>';
                    } ?>
                    <div class="table-responsive">
                        <?php

                        $sql = "SELECT * FROM `note_module` ORDER BY `note_module`.`id` DESC";
                        $result = mysqli_query($conn, $sql);
                        $num = mysqli_num_rows($result);

                        ?>
                        <table class="table">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col">SR.NO</th>
                                    <th scope="col">Branch</th>
                                    <th scope="col">Note Title</th>
                                    <th scope="col">Note Description</th>
                                    <th scope="col">Upload Date</th>
                                    <th scope="col">View</th>
                                    <?php
                                    if (isset($_SESSION['isteacher'])) {
                                        echo '<th scope="col">Update</th>';
                                        echo '<th scope="col">Delete</th>';
                                    }
                                    ?>
                                </tr>
                            </thead>
                            <?php
                            $i = 1;
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<tbody>
                                <tr>
                                    <th scope="row">' . $i . '</th>
                                    <th scope="row">' . $row["branch"] . '</th>
                                    <th scope="row" id=' . $row['note_title'] . '>' . $row["note_title"] . '</th>
                                    <th scope="row">' . $row["note_info"] . '</th>
                                    <th scope="row">' . $row["date"] . '</th>
                                    <td><a class="btn btn-outline-primary" href="' . $row['folder_path'] . '" role="button" target="_blank">View</a></td>';
                                if (isset($_SESSION['isteacher'])) {
                                    echo '<td>
                                        <a class="btn btn-outline-warning " href="update_Notes.php?id=' . $row['id'] . '" role="button">Update</a>
                                    </td>';
                                    echo '<td>
                                        <a class="btn btn-outline-danger " href="delete_Notes.php?id=' . $row['id'] . '" role="button"  onclick="return check_delete()">Delete</a>
                                    </td>';
                                }
                                echo '</tr>';
                                $i++;
                            }
                            ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </body>

    </html>