<?php
// Assuming connection to the database is already established
require_once("connection.php");

// Fetching branches and semesters from the database
$sql_branches = "SELECT DISTINCT branch FROM students";
$result_branches = mysqli_query($conn, $sql_branches);

$sql_semesters = "SELECT DISTINCT sem FROM students";
$result_semesters = mysqli_query($conn, $sql_semesters);

// Handling form submission for branch and semester selection
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['branch'], $_POST['semester'], $_POST['attendance_date'])) {
    $branch = $_POST['branch'];
    $semester = $_POST['semester'];
    $attendance_date = $_POST['attendance_date'];

    // Fetching students from the database based on selected branch and semester
    $sql_students = "SELECT students.*, attendance.status FROM students LEFT JOIN attendance ON students.enroll = attendance.enroll AND attendance.date = '$attendance_date' WHERE students.branch = '$branch' AND students.sem = '$semester'";
    $result_students = mysqli_query($conn, $sql_students);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Display</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: rgb(238, 174, 202);
            background: radial-gradient(circle, rgba(238, 174, 202, 1) 0%, rgba(148, 187, 233, 1) 100%);
            margin: 0;
            padding: 0;
        }

        <?php require '_navbarcss.php'; ?>.container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #E6E6FA;
            /* Lavender */
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            color: #4B0082;
            /* Indigo */
        }

        h2 {
            color: #333;
        }

        form {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        select,
        input[type="date"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        button {
            background-color: #4caf50;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #f2f2f2;
        }

        /* Define a CSS animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* Apply the animation to the table */
        table {
            animation: fadeIn 0.5s ease-in-out;
        }
    </style>
</head>

<body>
    <?php require '_header.php'; ?>
    <div class="container">
        <h2>Select Branch, Semester, and Date</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <label for="branch">Select Branch:</label>
            <select name="branch" id="branch">
                <?php
                while ($row = mysqli_fetch_assoc($result_branches)) {
                    echo "<option value='{$row['branch']}'>{$row['branch']}</option>";
                }
                ?>
            </select>
            <label for="semester">Select Semester:</label>
            <select name="semester" id="semester">
                <?php
                while ($row = mysqli_fetch_assoc($result_semesters)) {
                    echo "<option value='{$row['sem']}'>{$row['sem']}</option>";
                }
                ?>
            </select>
            <label for="attendance_date">Select Date:</label>
            <input type="date" id="attendance_date" name="attendance_date">
            <button type="submit">Show Attendance</button>
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($result_students)) : ?>
            <h2>Attendance Records</h2>
            <table>
                <thead>
                    <tr>
                        <th>Roll No.</th>
                        <th>Name</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = mysqli_fetch_assoc($result_students)) {
                        echo "<tr>";
                        echo "<td>{$row['roll']}</td>";
                        echo "<td>{$row['name']}</td>";
                        echo "<td>{$row['status']}</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>

</html>