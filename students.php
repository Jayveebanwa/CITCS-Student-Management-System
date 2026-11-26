
<?php
require_once "db.php";

/* Search students */
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT * FROM students
        WHERE student_number LIKE ?
           OR first_name LIKE ?
           OR last_name LIKE ?
           OR email LIKE ?
           OR course LIKE ?
        ORDER BY last_name ASC, first_name ASC
    ");

    $keyword = "%$search%";
    $stmt->execute(array_fill(0, 5, $keyword));
} else {
    $stmt = $pdo->query("
        SELECT * FROM students
        ORDER BY last_name ASC, first_name ASC
    ");
}

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalStudents = (int) $pdo
    ->query("SELECT COUNT(*) FROM students")
    ->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Students | CITCS SIMS</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Shared SIMS Styles -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        /* =====================================
           STUDENTS PAGE — SPECIFIC STYLES
           ===================================== */

        .page-heading {
            margin-bottom: 30px;
        }

        .page-heading h1 {
            margin-bottom: 10px;
        }

        /* STUDENT DIRECTORY PANEL */

        .directory-panel {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 28px;
        }

        .directory-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .directory-heading i {
            font-size: 25px;
            color: var(--accent);
        }

        .directory-heading h2 {
            font-size: 20px;
            margin: 0;
        }

        /* SEARCH BAR */

        .search-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }

        .search-bar .form-control {
            flex: 1;
            min-width: 0;
        }

        /* STUDENT TABLE */

        .table-container {
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .student-table {
            margin-bottom: 0;
        }

        .student-table thead {
            background: #222329;
        }

        .student-table th {
            color: #e0e0e4;
        }

        .student-table td {
            font-size: 13px;
        }

        .course-badge {
            display: inline-block;
            color: var(--accent);
            background: var(--accent-soft);
            border: 1px solid rgba(255,128,28,.45);
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 11px;
            font-weight: 600;
        }

        /* DIRECTORY FOOTER */

        .directory-footer {
            margin-top: 22px;
            color: var(--text-secondary);
            font-size: 12px;
        }

        /* PAGE-SPECIFIC RESPONSIVE RULES */

        @media (max-width: 768px) {
            .directory-panel {
                padding: 16px;
            }

            .search-bar {
                flex-wrap: wrap;
            }

            .search-bar .form-control {
                flex-basis: 100%;
            }
        }
    </style>
</head>

<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- BRANDING -->
        <div class="brand">

            <i class="bi bi-mortarboard-fill brand-icon"></i>

            <div>
                <div class="brand-title">
                    CITCS<br>Department
                </div>

                <div class="brand-subtitle">
                    Student Information<br>
                    Management System
                </div>
            </div>

        </div>

        <!-- NAVIGATION -->
        <nav class="sidebar-menu">

            <a href="index.php" class="sidebar-link">
                <i class="bi bi-grid-fill"></i>
                Dashboard
            </a>

            <a
                href="students.php"
                class="sidebar-link active"
                aria-current="page"
            >
                <i class="bi bi-people"></i>
                Students
            </a>

            <a href="create.php" class="sidebar-link">
                <i class="bi bi-plus-lg"></i>
                Add Student
            </a>

        </nav>

        <!-- FOOTER -->
        <div class="sidebar-footer">
            CITCS SIMS v1.0.0
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">
            Student Management / Students
        </header>

        <!-- PAGE HEADING -->
        <section class="page-heading">

            <div class="eyebrow">
                STUDENT DIRECTORY
            </div>

            <h1>Students</h1>

            <p>
                Browse and search registered students.
            </p>

        </section>

        <!-- STUDENT DIRECTORY -->
        <section class="directory-panel">

            <div class="directory-heading">
                <i class="bi bi-people-fill"></i>
                <h2>Student Directory</h2>
            </div>

            <!-- SEARCH -->
            <form
                method="GET"
                action="students.php"
                class="search-bar"
            >

                <input
                    type="search"
                    name="search"
                    class="form-control"
                    placeholder="Search by student number, name, email, or course..."
                    value="<?= e($search) ?>"
                    aria-label="Search students"
                >

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    <i class="bi bi-search me-1"></i>
                    Search
                </button>

                <a
                    href="students.php"
                    class="btn btn-secondary"
                >
                    Clear
                </a>

            </form>

            <!-- STUDENT TABLE -->
            <div class="table-responsive table-container">

                <table class="table table-hover student-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Student Number</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Year Level</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($students)): ?>

                        <tr>
                            <td
                                colspan="6"
                                class="text-center py-5"
                            >
                                No students found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($students as $index => $student): ?>

                            <tr>

                                <td>
                                    <?= $index + 1 ?>
                                </td>

                                <td>
                                    <?= e($student['student_number']) ?>
                                </td>

                                <td>
                                    <?= e(
                                        $student['first_name'] . ' ' .
                                        $student['last_name']
                                    ) ?>
                                </td>

                                <td>
                                    <?= e($student['email']) ?>
                                </td>

                                <td>
                                    <span class="course-badge">
                                        <?= e($student['course']) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= e($student['year_level']) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- DIRECTORY FOOTER -->
            <div class="directory-footer">
                Showing <?= count($students) ?> of
                <?= $totalStudents ?> registered students
            </div>

        </section>

    </main>

</div>

<script src="assets/css/script.js"></script>

</body>
</html>
