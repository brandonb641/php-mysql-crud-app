
<?php
require_once "db.php";

if (!isset($_GET["id"])) {
    die("Student ID is missing.");
}

$id = (int) $_GET["id"];
$message = "";

// Update student information
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $course = trim($_POST["course"]);

    if ($first_name && $last_name && $course &&
        filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $stmt = $conn->prepare(
            "UPDATE students SET first_name=?, last_name=?, email=?, course=? WHERE id=?"
        );

        $stmt->bind_param(
            "ssssi",
            $first_name,
            $last_name,
            $email,
            $course,
            $id
        );

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $message = "Error updating student.";
        }

        $stmt->close();

    } else {
        $message = "Please enter valid information in all fields.";
    }
}

// Get existing student information
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

$stmt->close();

if (!$student) {
    die("Student not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
</head>

<body>

<h1>Edit Student Information</h1>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>First Name</label>
    <input type="text" name="first_name"
    value="<?php echo htmlspecialchars($student['first_name']); ?>" required>
    <br><br>

    <label>Last Name</label>
    <input type="text" name="last_name"
    value="<?php echo htmlspecialchars($student['last_name']); ?>" required>
    <br><br>

    <label>Email</label>
    <input type="email" name="email"
    value="<?php echo htmlspecialchars($student['email']); ?>" required>
    <br><br>

    <label>Course</label>
    <input type="text" name="course"
    value="<?php echo htmlspecialchars($student['course']); ?>" required>
    <br><br>

    <button type="submit">Update Student</button>

</form>

<br>

<a href="index.php">Back to Student Records</a>

</body>
</html>
