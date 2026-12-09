
<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = intval($_POST['id'] ?? 0);

    if ($id > 0) {

        $stmt = $conn->prepare(
            "DELETE FROM students WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: index.php");
exit;
?>
