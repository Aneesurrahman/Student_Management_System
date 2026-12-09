
<?php
include 'connection.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $course) {

        $stmt = $conn->prepare(
            "INSERT INTO students (full_name, email, phone, course)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $name, $email, $phone, $course);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $message = "Error: " . htmlspecialchars($stmt->error);
        }

        $stmt->close();

    } else {
        $message = "Please enter a valid name, email and course.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Add New Student</h1>

    <p><?php echo $message; ?></p>

    <form method="POST">

        <p>Full Name</p>
        <input type="text" name="full_name" required>

        <p>Email</p>
        <input type="email" name="email" required>

        <p>Phone</p>
        <input type="text" name="phone">

        <p>Course</p>
        <input type="text" name="course" required>

        <br><br>

        <button type="submit" class="btn">
            Save Student
        </button>

        <a href="index.php">Back</a>

    </form>
</div>

</body>
</html>
