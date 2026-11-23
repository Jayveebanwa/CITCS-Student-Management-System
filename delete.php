
<?php

require_once "db.php";

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Retrieve and validate the student ID
$student_id = filter_var(
    $_POST["student_id"] ?? null,
    FILTER_VALIDATE_INT
);

if ($student_id === false || $student_id === null || $student_id < 1) {
    die("Invalid student ID.");
}

try {

    // Delete the selected student
    $sql = "DELETE FROM students WHERE student_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$student_id]);

    // Check whether a record was deleted
    if ($stmt->rowCount() === 0) {
        die("Student not found or already deleted.");
    }

    // Redirect to dashboard
    header("Location: index.php?message=deleted");
    exit;

} catch (PDOException $e) {

    die("Unable to delete student record.");

}

?>
