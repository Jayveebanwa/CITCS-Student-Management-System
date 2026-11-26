
<?php
require_once "db.php";

/* Validate student ID */
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: index.php");
    exit;
}

/* Retrieve the selected student */
$stmt = $pdo->prepare("
    SELECT *
    FROM students
    WHERE student_id = ?
");

$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

/* Redirect if student does not exist */
if (!$student) {
    header("Location: index.php");
    exit;
}

/* Error handling */
$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Student | SIMS</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        /* EDIT STUDENT PAGE */

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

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

        /* MAIN CONTENT */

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

        /* TOPBAR */

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 44px;
        }

        .topbar-label {
            color: var(--text-secondary);
            font-size: 13px;
        }

        /* PAGE HEADING */

        .page-heading {
            margin-bottom: 30px;
        }

        .eyebrow {
            color: var(--accent);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.6px;
            margin-bottom: 12px;
        }

        .page-heading h1 {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -1.5px;
            margin-bottom: 10px;
        }

        .page-heading p {
            color: var(--text-secondary);
            margin: 0;
        }

        /* RECORD IDENTIFIER */

        .record-info {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 18px;
            padding: 10px 15px;

            background: var(--accent-soft);
            border: 1px solid rgba(255,128,28,.25);
            border-radius: 9px;

            color: var(--accent);
            font-size: 12px;
            font-weight: 600;
        }

        /* FORM PANEL */

        .form-panel {
            max-width: 1000px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 32px;
        }

        .form-panel-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 22px;
            margin-bottom: 26px;
            border-bottom: 1px solid var(--border);
        }

        .form-panel-heading i {
            color: var(--accent);
            font-size: 25px;
        }

        .form-panel-heading h2 {
            font-size: 20px;
            margin: 0;
        }

        /* FORM FIELDS */

        .field-label {
            display: block;
            color: #c5c6ce;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .field-hint {
            color: var(--text-muted);
            font-size: 11px;
            margin-top: 7px;
        }

        /* FORM ACTIONS */

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 25px;
            margin-top: 30px;
            border-top: 1px solid var(--border);
        }

        .form-actions .btn {
            min-width: 150px;
        }

        /* RESPONSIVE */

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
                margin-bottom: 28px;
                flex-wrap: wrap;
            }

            .page-heading h1 {
                font-size: 28px;
            }

            .form-panel {
                padding: 20px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>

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

    <a href="index.php" class="sidebar-link active">
        <i class="bi bi-grid-fill"></i>
        Dashboard
    </a>

    <a href="students.php" class="sidebar-link">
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

            <div class="topbar-label">
                Student Management / Edit Student
            </div>

            <a href="index.php" class="btn btn-secondary">
    <i class="bi bi-arrow-left me-1"></i>
    Back to Dashboard
</a>

        </header>

        <!-- PAGE HEADING -->
        <section class="page-heading">

            <div class="eyebrow">
                STUDENT RECORD MANAGEMENT
            </div>

            <h1>Edit Student</h1>

            <p>
                Update the student's information
                and save your changes.
            </p>

            <div class="record-info">
                <i class="bi bi-person-badge"></i>

                Student Record:
                <?= e($student['student_number']) ?>
            </div>

        </section>

        <!-- ERROR MESSAGE -->
        <?php if ($error !== ''): ?>

            <div class="alert alert-danger"
                 role="alert">

                <i class="bi bi-exclamation-circle me-2"></i>

                <?php
                if ($error === 'duplicate') {
                    echo "Student number or email already exists.";
                } else {
                    echo "Unable to update student. Please check the information.";
                }
                ?>

            </div>

        <?php endif; ?>

        <!-- FORM PANEL -->
        <section class="form-panel">

            <div class="form-panel-heading">

                <i class="bi bi-pencil-square"></i>

                <h2>Update Student Information</h2>

            </div>

            <form action="update.php" method="POST">

                <!-- Hidden student ID -->
                <input
                    type="hidden"
                    name="student_id"
                    value="<?= e($student['student_id']) ?>"
                >

                <div class="row g-4">

                    <!-- STUDENT NUMBER -->
                    <div class="col-md-6">

                        <label for="student_number"
                               class="field-label">
                            Student Number
                        </label>

                        <input
                            type="text"
                            id="student_number"
                            name="student_number"
                            class="form-control"
                            value="<?= e($student['student_number']) ?>"
                            maxlength="30"
                            required
                        >

                        <div class="field-hint">
                            The student's unique identification number.
                        </div>

                    </div>

                    <!-- FIRST NAME -->
                    <div class="col-md-6">

                        <label for="first_name"
                               class="field-label">
                            First Name
                        </label>

                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            class="form-control"
                            value="<?= e($student['first_name']) ?>"
                            maxlength="100"
                            required
                        >

                    </div>

                    <!-- LAST NAME -->
                    <div class="col-md-6">

                        <label for="last_name"
                               class="field-label">
                            Last Name
                        </label>

                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            class="form-control"
                            value="<?= e($student['last_name']) ?>"
                            maxlength="100"
                            required
                        >

                    </div>

                    <!-- EMAIL -->
                    <div class="col-md-6">

                        <label for="email"
                               class="field-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            value="<?= e($student['email']) ?>"
                            maxlength="150"
                            required
                        >

                    </div>

                    <!-- COURSE -->
                    <div class="col-md-6">

                        <label for="course"
                               class="field-label">
                            Course
                        </label>

                        <select
                            id="course"
                            name="course"
                            class="form-select"
                            required
                        >

                            <option value="BSIT"
                                <?= $student['course'] === 'BSIT' ? 'selected' : '' ?>>
                                BSIT
                            </option>

                            <option value="BSCS"
                                <?= $student['course'] === 'BSCS' ? 'selected' : '' ?>>
                                BSCS
                            </option>

                            <option value="BSIS"
                                <?= $student['course'] === 'BSIS' ? 'selected' : '' ?>>
                                BSIS
                            </option>

                        </select>

                    </div>

                    <!-- YEAR LEVEL -->
                    <div class="col-md-6">

                        <label for="year_level"
                               class="field-label">
                            Year Level
                        </label>

                        <select
                            id="year_level"
                            name="year_level"
                            class="form-select"
                            required
                        >

                            <?php for ($year = 1; $year <= 4; $year++): ?>

                                <option
                                    value="<?= $year ?>"
                                    <?= (int)$student['year_level'] === $year ? 'selected' : '' ?>
                                >
                                    <?= $year ?><?= ['st', 'nd', 'rd', 'th'][$year - 1] ?> Year
                                </option>

                            <?php endfor; ?>

                        </select>

                    </div>

                </div>

                <!-- FORM ACTIONS -->
                <div class="form-actions">

                    <a href="index.php"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="bi bi-check-lg me-1"></i>
                        Update Student

                    </button>

                </div>

            </form>

        </section>

    </main>

</div>

<script src="assets/css/script.js"></script>

</body>
</html>
