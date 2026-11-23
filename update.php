
<?php

require_once "db.php";

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Retrieve submitted information
$student_id = filter_var(
    $_POST["student_id"] ?? "",
    FILTER_VALIDATE_INT
);

$student_number = trim($_POST["student_number"] ?? "");
$first_name = trim($_POST["first_name"] ?? "");
$last_name = trim($_POST["last_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$course = trim($_POST["course"] ?? "");

$year_level = filter_var(
    $_POST["year_level"] ?? "",
    FILTER_VALIDATE_INT
);

// Define allowed courses
$allowed_courses = ["BSIT", "BSCS", "BSIS"];

// Validate submitted data
if (
    !$student_id ||
    $student_id < 1 ||
    $student_number === "" ||
    strlen($student_number) > 30 ||
    $first_name === "" ||
    strlen($first_name) > 100 ||
    $last_name === "" ||
    strlen($last_name) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 150 ||
    !in_array($course, $allowed_courses, true) ||
    !in_array($year_level, [1, 2, 3, 4], true)
) {
    die("Invalid input. Please check the submitted information.");
}

// Update student record
try {

    $sql = "UPDATE students
            SET student_number = ?,
                first_name = ?,
                last_name = ?,
                email = ?,
                course = ?,
                year_level = ?
            WHERE student_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $student_number,
        $first_name,
        $last_name,
        $email,
        $course,
        $year_level,
        $student_id
    ]);

    // Return to dashboard
    header("Location: index.php?message=updated");
    exit;

} catch (PDOException $e) {

    // Handle duplicate student number or email
    if ($e->getCode() == "23000") {
        die("Student number or email already exists.");
    }

    die("Unable to update student record.");
}

?>
