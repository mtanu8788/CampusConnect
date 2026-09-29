<?php
// Assuming connection to the database is already established
require_once ("connection.php");

// Fetching branches and semesters from the database
$sql_branches = "SELECT DISTINCT branch FROM students";
$result_branches = mysqli_query($conn, $sql_branches);

$sql_semesters = "SELECT DISTINCT sem FROM students";
$result_semesters = mysqli_query($conn, $sql_semesters);

// Handling form submission for branch and semester selection
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['branch'], $_POST['semester'])) {
    $branch = $_POST['branch'];
    $semester = $_POST['semester'];

    // Fetching students from the database based on selected branch and semester
    $sql_students = "SELECT * FROM students WHERE branch = '$branch' AND sem = '$semester'";
    $result_students = mysqli_query($conn, $sql_students);
}

// Handling form submission for taking attendance
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['attendance'])) {
    // Loop through the posted data to get attendance for each student
    foreach ($_POST['attendance'] as $enroll => $status) {
        // Sanitize the input to prevent SQL injection
        $enroll = mysqli_real_escape_string($conn, $enroll);
        $status = mysqli_real_escape_string($conn, $status);

        // Insert attendance record into the attendance table
        $sql_insert_attendance = "INSERT INTO attendance (enroll, status, date) VALUES ('$enroll', '$status', '{$_POST['attendance_date']}')";
        mysqli_query($conn, $sql_insert_attendance);
    }
    // Redirect or show success message after inserting attendance records
    // header("Location: success.php");
    // exit(); // Optional, if you want to stop further execution
}
?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Attendance Form</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: rgb(238, 174, 202);
                background: radial-gradient(circle, rgba(238, 174, 202, 1) 0%, rgba(148, 187, 233, 1) 100%);
                margin: 0;
                padding: 0;
            }

            .container {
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
        <div class="container">
        <h2>Select Branch and Semester</h2>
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
            <button type="submit">Show Students</button>
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($result_students)): ?>
            <h2>Attendance Form</h2>
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <label for="attendance_date">Attendance Date:</label>
                <input type="date" id="attendance_date" name="attendance_date">
                <table>
                    <thead>
                        <tr>
                            <th>Enrollment No.</th>
                            <th>Name</th>
                            <th>Attendance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = mysqli_fetch_assoc($result_students)) {
                            echo "<tr>";
                            echo "<td>{$row['enroll']}</td>";
                            echo "<td>{$row['name']}</td>";
                            echo "<td>";
                            echo "<input type='radio' name='attendance[{$row['enroll']}]' value='Present' required> Present";
                            echo "<input type='radio' name='attendance[{$row['enroll']}]' value='Absent'> Absent";
                            echo "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
                <br>
                <button type="submit">Submit Attendance</button>
            </form>
        <?php endif; ?>
        </div>
    </body>

</html>