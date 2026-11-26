
<?php
require_once "db.php";

$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Student | SIMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ADD STUDENT PAGE */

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

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 44px;
        }

        .topbar-label {
            color: var(--text-secondary);
            font-size: 13px;
        }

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

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 25px;
            margin-top: 30px;
            border-top: 1px solid var(--border);
        }

        .form-actions .btn {
            min-width: 140px;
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
                margin-bottom: 28px;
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

    <nav class="sidebar-menu">

        <a href="index.php" class="sidebar-link">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>

        <a href="students.php" class="sidebar-link">
            <i class="bi bi-people"></i>
            Students
        </a>

        <a href="create.php"
           class="sidebar-link active"
           aria-current="page">
            <i class="bi bi-plus-lg"></i>
            Add Student
        </a>
    </nav>

    <div class="sidebar-footer">
        CITCS SIMS v1.0.0
    </div>

</aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-label">
                Student Management / Add Student
            </div>

            <a href="index.php"
               class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Dashboard
            </a>

        </header>

        <!-- PAGE HEADING -->
        <section class="page-heading">

            <div class="eyebrow">
                STUDENT REGISTRATION
            </div>

            <h1>Add New Student</h1>

            <p>
                Enter the student's information to create
                a new record in the system.
            </p>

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
                    echo "Unable to add student. Please check your information.";
                }
                ?>
            </div>
        <?php endif; ?>

        <!-- FORM PANEL -->
        <section class="form-panel">

            <div class="form-panel-heading">
                <i class="bi bi-person-plus-fill"></i>
                <h2>Student Information</h2>
            </div>

            <form action="add.php" method="POST">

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
                            placeholder="e.g. 2026-0001"
                            maxlength="30"
                            required
                        >

                        <div class="field-hint">
                            Enter the student's unique ID number.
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
                            placeholder="Enter first name"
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
                            placeholder="Enter last name"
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
                            placeholder="student@example.com"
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
                            <option value="" selected disabled>
                                Select course
                            </option>
                            <option value="BSIT">BSIT</option>
                            <option value="BSCS">BSCS</option>
                            <option value="BSIS">BSIS</option>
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
                            <option value="" selected disabled>
                                Select year level
                            </option>
                            <option value="1">1st Year</option>
                            <option value="2">2nd Year</option>
                            <option value="3">3rd Year</option>
                            <option value="4">4th Year</option>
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
                        Save Student
                    </button>

                </div>

            </form>

        </section>

    </main>

</div>

<script src="assets/css/script.js"></script>

</body>
</html>
