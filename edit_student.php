
<?php
include 'connection.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    exit("Invalid student ID.");
}

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    exit("Student not found.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $course) {

        $stmt = $conn->prepare(
            "UPDATE students
             SET full_name=?, email=?, phone=?, course=?
             WHERE id=?"
        );

        $stmt->bind_param(
            "ssssi", $name, $email, $phone, $course, $id
        );

        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $message = "Error: " . htmlspecialchars($stmt->error);
        }

        $stmt->close();
    } else {
        $message = "Please enter valid information.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Edit Student</h1>

    <p><?php echo $message; ?></p>

    <form method="POST">

        <p>Full Name</p>
        <input type="text" name="full_name"
        value="<?php echo htmlspecialchars($student['full_name']); ?>" required>

        <p>Email</p>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($student['email']); ?>" required>

        <p>Phone</p>
        <input type="text" name="phone"
        value="<?php echo htmlspecialchars($student['phone'] ?? ''); ?>">

        <p>Course</p>
        <input type="text" name="course"
        value="<?php echo htmlspecialchars($student['course']); ?>" required>

        <br><br>

        <button type="submit" class="btn">
            Update Student
        </button>

        <a href="index.php">Back</a>

    </form>
</div>

</body>
</html>
