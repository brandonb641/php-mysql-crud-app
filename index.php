
<?php
require_once "db.php";

$message = "";

// CREATE: Add a new student
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $course = trim($_POST["course"]);

    if ($first_name && $last_name && $email && $course && filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $stmt = $conn->prepare(
            "INSERT INTO students (first_name, last_name, email, course) VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $first_name, $last_name, $email, $course);

        if ($stmt->execute()) {
            $message = "Student added successfully!";
        } else {
            $message = "Error adding student.";
        }

        $stmt->close();

    } else {
        $message = "Please enter valid information in all fields.";
    }
}

// READ: Retrieve all students
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management System</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
            color: #263b5e;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            background: #263b5e;
            color: white;
            padding: 12px;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #263b5e;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Student Management System</h1>

    <h2>Add New Student</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>First Name</label>
        <input type="text" name="first_name" required>

        <label>Last Name</label>
        <input type="text" name="last_name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Course</label>
        <input type="text" name="course" required>

        <button type="submit">Add Student</button>

    </form>

    <h2>Student Records</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>
            <td><?php echo htmlspecialchars($row["id"]); ?></td>
            <td><?php echo htmlspecialchars($row["first_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["last_name"]); ?></td>
            <td><?php echo htmlspecialchars($row["email"]); ?></td>
            <td><?php echo htmlspecialchars($row["course"]); ?></td>
            <td>
    <td>
    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
    |
    <a href="delete.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Are you sure you want to delete this student?');">
       Delete
    </a>
</td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
