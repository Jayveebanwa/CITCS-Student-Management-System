
<?php

require_once "db.php";

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: create.php");
    exit;
}

// Get submitted form data
$student_number = trim($_POST["student_number"] ?? "");
$first_name = trim($_POST["first_name"] ?? "");
$last_name = trim($_POST["last_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$course = trim($_POST["course"] ?? "");

$year_level = filter_var(
    $_POST["year_level"] ?? "",
    FILTER_VALIDATE_INT
);

// Allowed courses
$allowed_courses = ["BSIT", "BSCS", "BSIS"];

// Validate submitted information
if (
    $student_number === "" ||
    $first_name === "" ||
    $last_name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !in_array($course, $allowed_courses, true) ||
    !in_array($year_level, [1, 2, 3, 4], true)
) {
    die("Invalid input. Please check the submitted information.");
}

// Insert student into database
try {

    $sql = "INSERT INTO students
            (student_number, first_name, last_name,
             email, course, year_level)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $student_number,
        $first_name,
        $last_name,
        $email,
        $course,
        $year_level
    ]);

    // Redirect after successful insertion
    header("Location: index.php?message=added");
    exit;

} catch (PDOException $e) {

    // Handle duplicate student number or email
    if ($e->getCode() == "23000") {
        die("Student number or email already exists.");
    }

    die("Unable to save student record.");
}

?>
