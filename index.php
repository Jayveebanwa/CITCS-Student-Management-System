
<?php
require_once "db.php";

/* Retrieve student records and handle search */
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $pdo->prepare("
        SELECT * FROM students
        WHERE student_number LIKE ?
           OR first_name LIKE ?
           OR last_name LIKE ?
           OR email LIKE ?
           OR course LIKE ?
        ORDER BY student_id DESC
    ");

    $keyword = "%$search%";
    $stmt->execute(array_fill(0, 5, $keyword));
} else {
    $stmt = $pdo->query("
        SELECT * FROM students
        ORDER BY student_id DESC
    ");
}

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Dashboard statistics from the database */
$totalStudents = (int) $pdo
    ->query("SELECT COUNT(*) FROM students")
    ->fetchColumn();

$totalCourses = (int) $pdo
    ->query("SELECT COUNT(DISTINCT course) FROM students")
    ->fetchColumn();

$totalYearLevels = (int) $pdo
    ->query("SELECT COUNT(DISTINCT year_level) FROM students")
    ->fetchColumn();

/* Success messages */
$messages = [
    'added' => 'Student added successfully!',
    'updated' => 'Student information updated successfully!',
    'deleted' => 'Student record deleted successfully!'
];

$message = $_GET['message'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | CITCS Department</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        /* DASHBOARD LAYOUT */

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 255px;
            flex-shrink: 0;
            background: #101115;
            border-right: 1px solid var(--border);
            padding: 30px 18px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 12px 40px;
        }

        .brand-icon {
            font-size: 30px;
            color: var(--accent);
        }

        
.brand-title {
    font-size: 25px;
    font-weight: 800;
    letter-spacing: -1px;
    color: white;
    line-height: 1.15;
}

.brand-subtitle {
    font-size: 10px;
    color: var(--text-secondary);
    margin-top: 8px;
}


        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            color: var(--text-secondary);
            border-radius: 10px;
            transition: 0.2s;
        }

        .sidebar-link:hover {
            background: #23242b;
            color: white;
        }

        .sidebar-link.active {
            background: linear-gradient(
                90deg,
                rgba(255,128,28,.30),
                rgba(255,128,28,.12)
            );
            color: white;
            border-left: 3px solid var(--accent);
        }

        .sidebar-link i {
            font-size: 19px;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 18px 12px 0;
            color: var(--text-muted);
            font-size: 12px;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 32px 42px;
            background:
                radial-gradient(
                    ellipse at top right,
                    rgba(255,128,28,.07),
                    transparent 38%
                ),
                var(--bg-main);
        }

        /* HEADER */

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 44px;
        }

        .topbar-label {
            color: var(--text-secondary);
            font-size: 13px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
        }

        .page-heading {
            margin-bottom: 30px;
        }

        .page-heading h1 {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -1.5px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--text-secondary);
            margin: 0;
        }

        .heading-accent {
            width: 45px;
            height: 3px;
            background: var(--accent);
            border-radius: 10px;
            margin-bottom: 12px;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background:
                radial-gradient(
                    circle at bottom right,
                    rgba(255,128,28,.14),
                    transparent 55%
                ),
                var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 26px;
            display: flex;
            align-items: center;
            gap: 22px;
            min-height: 140px;
            transition: transform .2s, border-color .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(255,128,28,.5);
        }

        .stat-icon {
            font-size: 32px;
            color: var(--accent);
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 13px;
            margin-bottom: 6px;
        }

        .stat-number {
            font-size: 35px;
            font-weight: 800;
            color: white;
            line-height: 1;
        }

        /* STUDENT DIRECTORY */

        .records-panel {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 28px;
        }

        .records-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
        }

        .records-title {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .records-title i {
            font-size: 27px;
            color: var(--accent);
        }

        .records-title h2 {
            font-size: 22px;
            font-weight: 700;
            margin: 0;
        }

        .search-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 22px;
        }

        .search-bar .form-control {
            flex: 1;
            min-width: 0;
        }

        .table-container {
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .student-table {
            margin: 0;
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
            font-weight: 600;
            font-size: 11px;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-buttons .btn {
            padding: 7px 11px;
        }

        .records-footer {
            color: var(--text-secondary);
            font-size: 12px;
            margin-top: 22px;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                min-height: 110px;
            }
        }

        @media (max-width: 768px) {
            .app-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 14px;
            }

            .brand {
                padding-bottom: 14px;
            }

            .sidebar-menu {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .sidebar-link {
                padding: 10px;
            }

            .sidebar-footer {
                display: none;
            }

            .main-content {
                padding: 22px 16px;
            }

            .topbar {
                margin-bottom: 26px;
            }

            .page-heading h1 {
                font-size: 28px;
            }

            .records-panel {
                padding: 16px;
            }

            .records-header,
            .search-bar {
                flex-wrap: wrap;
            }

            .records-header .btn {
                width: 100%;
            }

            .search-bar .form-control {
                flex-basis: 100%;
            }
        }
    </style>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    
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

        <!-- DASHBOARD - ACTIVE -->
        <a href="index.php"
           class="sidebar-link active"
           aria-current="page">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>

        <!-- STUDENTS -->
        <a href="students.php" class="sidebar-link">
            <i class="bi bi-people"></i>
            Students
        </a>

        <!-- ADD STUDENT -->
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
            <div class="topbar-label">
                Student Management / Overview
            </div>

            <div class="topbar-right">
                <span class="topbar-icon" title="Student Management">
                    <i class="bi bi-mortarboard"></i>
                </span>
            </div>
        </header>

        <!-- PAGE TITLE -->
        <section class="page-heading">
            <h1>Dashboard</h1>
            <div class="heading-accent"></div>
            <p>Manage, add, edit, and view student records.</p>
        </section>

        <!-- STATISTICS -->
        <section class="stats-grid">

            <div class="stat-card">
                <i class="bi bi-people-fill stat-icon"></i>
                <div>
                    <div class="stat-label">Total Students</div>
                    <div class="stat-number">
                        <?= $totalStudents ?>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <i class="bi bi-layers-fill stat-icon"></i>
                <div>
                    <div class="stat-label">Courses</div>
                    <div class="stat-number">
                        <?= $totalCourses ?>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <i class="bi bi-bar-chart-fill stat-icon"></i>
                <div>
                    <div class="stat-label">Year Levels</div>
                    <div class="stat-number">
                        <?= $totalYearLevels ?>
                    </div>
                </div>
            </div>

        </section>

        <!-- SUCCESS MESSAGE -->
        <?php if (isset($messages[$message])): ?>
            <div class="alert alert-success mb-4">
                <i class="bi bi-check-circle me-2"></i>
                <?= e($messages[$message]) ?>
            </div>
        <?php endif; ?>

        <!-- STUDENT RECORDS -->
        <section class="records-panel" id="student-records">

            <div class="records-header">

                <div class="records-title">
                    <i class="bi bi-people-fill"></i>
                    <h2>Student Records</h2>
                </div>

                <a href="create.php" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    Add Student
                </a>

            </div>

            <!-- SEARCH -->
            <form method="GET" action="index.php" class="search-bar">

                <input
                    type="search"
                    name="search"
                    class="form-control"
                    placeholder="Search by student number, name, email, or course..."
                    value="<?= e($search) ?>"
                >

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>
                    Search
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Clear
                </a>

            </form>

            <!-- TABLE -->
            <div class="table-responsive table-container">

                <table class="table table-hover student-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Student Number</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Year Level</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($students)): ?>

                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-search d-block fs-2 mb-2"></i>
                                No student records found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($students as $index => $student): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td><?= e($student['student_number']) ?></td>

                            <td>
                                <?= e($student['first_name'] . ' ' . $student['last_name']) ?>
                            </td>

                            <td><?= e($student['email']) ?></td>

                            <td>
                                <span class="course-badge">
                                    <?= e($student['course']) ?>
                                </span>
                            </td>

                            <td><?= e($student['year_level']) ?></td>

                            <td>
                                <div class="action-buttons">

                                    <a
                                        href="edit.php?id=<?= urlencode((string)$student['student_id']) ?>"
                                        class="btn btn-secondary btn-sm"
                                        title="Edit Student"
                                        aria-label="Edit Student"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form
                                        action="delete.php"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this student?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="student_id"
                                            value="<?= e($student['student_id']) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Delete Student"
                                            aria-label="Delete Student"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- FOOTER -->
            <div class="records-footer">
                Showing <?= count($students) ?> of
                <?= $totalStudents ?> students
            </div>

        </section>

    </main>

</div>

<script src="assets/css/script.js"></script>

</body>
</html>
