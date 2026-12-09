
<?php
include 'connection.php';

// Dashboard statistics
$totalStudents = $conn->query(
    "SELECT COUNT(*) AS total FROM students"
)->fetch_assoc()['total'];

$totalCourses = $conn->query(
    "SELECT COUNT(DISTINCT course) AS total FROM students"
)->fetch_assoc()['total'];

$newStudents = $conn->query(
    "SELECT COUNT(*) AS total FROM students
     WHERE created_at >= DATE_FORMAT(CURRENT_DATE, '%Y-%m-01')"
)->fetch_assoc()['total'];

$latestStudent = $conn->query(
    "SELECT full_name FROM students ORDER BY id DESC LIMIT 1"
)->fetch_assoc();

$latestName = $latestStudent['full_name'] ?? 'No students yet';

// Search and course filter
$search = trim($_GET['search'] ?? '');
$courseFilter = trim($_GET['course'] ?? '');

$sql = "SELECT * FROM students WHERE 1=1";

if ($search !== '' && $courseFilter !== '') {
    $sql .= " AND (full_name LIKE ? OR email LIKE ? OR course LIKE ?)
              AND course = ?";
    $stmt = $conn->prepare($sql);
    $like = "%$search%";
    $stmt->bind_param(
        "ssss",
        $like,
        $like,
        $like,
        $courseFilter
    );

} elseif ($search !== '') {
    $sql .= " AND (full_name LIKE ? OR email LIKE ? OR course LIKE ?)";
    $stmt = $conn->prepare($sql);
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);

} elseif ($courseFilter !== '') {
    $sql .= " AND course = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $courseFilter);

} else {
    $stmt = $conn->prepare($sql);
}

$sql .= " ORDER BY id DESC";

// Prepare the final query with ordering
if ($search !== '' && $courseFilter !== '') {
    $stmt = $conn->prepare($sql);
    $like = "%$search%";
    $stmt->bind_param("ssss", $like, $like, $like, $courseFilter);

} elseif ($search !== '') {
    $stmt = $conn->prepare($sql);
    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);

} elseif ($courseFilter !== '') {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $courseFilter);

} else {
    $stmt = $conn->prepare($sql);
}

$stmt->execute();
$students = $stmt->get_result();

// Course list for filter
$courseResult = $conn->query(
    "SELECT DISTINCT course FROM students ORDER BY course"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management Dashboard</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">🎓</div>
            <div>
                <h2>StudentPro</h2>
                <span>Management System</span>
            </div>
        </div>

        <div class="nav-title">MAIN MENU</div>

        <nav>
            <a href="index.php" class="nav-link active">
                <span>▦</span> Dashboard
            </a>

            <a href="#students" class="nav-link">
                <span>👨‍🎓</span> All Students
            </a>

            <a href="add_student.php" class="nav-link">
                <span>＋</span> Add Student
            </a>

            <a href="#statistics" class="nav-link">
                <span>📊</span> Statistics
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="profile-icon">A</div>
            <div>
                <strong>Administrator</strong>
                <small>Dashboard Manager</small>
            </div>
        </div>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main-content">

        <!-- TOP HEADER -->

        <header class="topbar">

            <div>
                <p class="welcome">WELCOME BACK, ADMIN 👋</p>
                <h1>Dashboard Overview</h1>
                <p class="subtitle">
                    Manage your students and monitor registrations.
                </p>
            </div>

            <a href="add_student.php" class="primary-btn">
                + Add New Student
            </a>

        </header>


        <!-- STATISTICS -->

        <section class="stats-grid" id="statistics">

            <div class="stat-card purple">
                <div class="stat-top">
                    <span>Total Students</span>
                    <div class="stat-icon">👨‍🎓</div>
                </div>

                <h2><?php echo $totalStudents; ?></h2>
                <p>Registered students</p>
            </div>


            <div class="stat-card blue">
                <div class="stat-top">
                    <span>Total Courses</span>
                    <div class="stat-icon">📚</div>
                </div>

                <h2><?php echo $totalCourses; ?></h2>
                <p>Available courses</p>
            </div>


            <div class="stat-card green">
                <div class="stat-top">
                    <span>New Registrations</span>
                    <div class="stat-icon">✨</div>
                </div>

                <h2><?php echo $newStudents; ?></h2>
                <p>This month</p>
            </div>


            <div class="stat-card orange">
                <div class="stat-top">
                    <span>Latest Student</span>
                    <div class="stat-icon">🆕</div>
                </div>

                <h2 class="latest-name">
                    <?php echo htmlspecialchars($latestName); ?>
                </h2>

                <p>Most recently added</p>
            </div>

        </section>


        <!-- STUDENT MANAGEMENT TABLE -->

        <section class="table-section" id="students">

            <div class="section-header">

                <div>
                    <h2>Student Records</h2>
                    <p>View, search and manage student information.</p>
                </div>

                <span class="record-count">
                    <?php echo $students->num_rows; ?> Records
                </span>

            </div>


            <!-- SEARCH AND FILTER -->

            <form method="GET" action="index.php" class="filter-bar">

                <input
                    type="text"
                    name="search"
                    placeholder="Search name, email or course..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >

                <select name="course">
                    <option value="">All Courses</option>

                    <?php while ($course = $courseResult->fetch_assoc()) { ?>

                        <option
                            value="<?php echo htmlspecialchars($course['course']); ?>"
                            <?php echo ($courseFilter === $course['course']) ? 'selected' : ''; ?>
                        >
                            <?php echo htmlspecialchars($course['course']); ?>
                        </option>

                    <?php } ?>

                </select>

                <button type="submit" class="search-btn">
                    Search
                </button>

                <a href="index.php" class="reset-btn">
                    Reset
                </a>

            </form>


            <!-- TABLE -->

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>STUDENT NAME</th>
                            <th>EMAIL ADDRESS</th>
                            <th>PHONE</th>
                            <th>COURSE</th>
                            <th>REGISTRATION</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($students->num_rows > 0) { ?>

                        <?php while ($row = $students->fetch_assoc()) { ?>

                            <tr>

                                <td>
                                    #<?php echo $row['id']; ?>
                                </td>

                                <td>
                                    <div class="student-info">
                                        <div class="avatar">
                                            <?php
                                            echo strtoupper(substr($row['full_name'], 0, 1));
                                            ?>
                                        </div>

                                        <strong>
                                            <?php echo htmlspecialchars($row['full_name']); ?>
                                        </strong>
                                    </div>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['email']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['phone'] ?? ''); ?>
                                </td>

                                <td>
                                    <span class="course-badge">
                                        <?php echo htmlspecialchars($row['course']); ?>
                                    </span>
                                </td>

                                <td>
                                    <?php
                                    echo !empty($row['created_at'])
                                        ? date('d M Y', strtotime($row['created_at']))
                                        : 'N/A';
                                    ?>
                                </td>

                                <td>
                                    <div class="actions">

                                        <a
                                            href="edit_student.php?id=<?php echo $row['id']; ?>"
                                            class="edit-btn"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="delete_student.php"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this student?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?php echo $row['id']; ?>"
                                            >

                                            <button type="submit" class="delete-btn">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="7" class="empty-state">
                                No student records found.
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

            <div class="table-footer">
                Showing <?php echo $students->num_rows; ?> matching student records
            </div>

        </section>


        <!-- FOOTER -->

        <footer>
            StudentPro © <?php echo date('Y'); ?> |
            Student Management System
        </footer>

    </main>

</div>

</body>
</html>
