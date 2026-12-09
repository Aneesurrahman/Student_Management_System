
<?php
include 'connection.php';

// Get student count for each course
$query = "SELECT course, COUNT(*) AS total
          FROM students
          GROUP BY course
          ORDER BY total DESC";

$result = $conn->query($query);

$courseLabels = [];
$courseCounts = [];

while ($row = $result->fetch_assoc()) {
    $courseLabels[] = $row['course'];
    $courseCounts[] = (int)$row['total'];
}

// Total students
$totalResult = $conn->query(
    "SELECT COUNT(*) AS total FROM students"
);
$totalStudents = $totalResult->fetch_assoc()['total'];

// Monthly registration statistics
$monthlyQuery = "
    SELECT DATE_FORMAT(created_at, '%b %Y') AS month,
           COUNT(*) AS total
    FROM students
    WHERE created_at >= DATE_SUB(CURRENT_DATE, INTERVAL 5 MONTH)
    GROUP BY YEAR(created_at), MONTH(created_at)
    ORDER BY YEAR(created_at), MONTH(created_at)
";

$monthlyResult = $conn->query($monthlyQuery);

$months = [];
$monthlyCounts = [];

while ($row = $monthlyResult->fetch_assoc()) {
    $months[] = $row['month'];
    $monthlyCounts[] = (int)$row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Analytics</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="main-content">

    <header class="topbar">
        <div>
            <p class="welcome">STUDENTPRO ANALYTICS</p>
            <h1>Student Analytics</h1>
            <p class="subtitle">Visual insights into student registrations.</p>
        </div>

        <a href="index.php" class="primary-btn">
            ← Back to Dashboard
        </a>
    </header>

    <section class="stats-grid">

        <div class="stat-card purple">
            <div class="stat-top">
                <span>Total Students</span>
                <div class="stat-icon">👨‍🎓</div>
            </div>

            <h2><?php echo $totalStudents; ?></h2>
            <p>All registered students</p>
        </div>

        <div class="stat-card blue">
            <div class="stat-top">
                <span>Total Courses</span>
                <div class="stat-icon">📚</div>
            </div>

            <h2><?php echo count($courseLabels); ?></h2>
            <p>Courses with registrations</p>
        </div>

    </section>

    <section class="analytics-grid">

        <div class="chart-card">
            <h2>Students by Course</h2>
            <p>Distribution of students across courses.</p>

            <div class="chart-container">
                <canvas id="courseChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <h2>Course Comparison</h2>
            <p>Number of students in each course.</p>

            <div class="chart-container">
                <canvas id="barChart"></canvas>
            </div>
        </div>

        <div class="chart-card full-chart">
            <h2>Monthly Registrations</h2>
            <p>Recent student registration trends.</p>

            <div class="chart-container">
                <canvas id="registrationChart"></canvas>
            </div>
        </div>

    </section>

</div>

<script>
const labels = <?php echo json_encode($courseLabels); ?>;
const counts = <?php echo json_encode($courseCounts); ?>;

const months = <?php echo json_encode($months); ?>;
const monthlyCounts = <?php echo json_encode($monthlyCounts); ?>;

// Doughnut Chart
new Chart(document.getElementById('courseChart'), {
    type: 'doughnut',

    data: {
        labels: labels,
        datasets: [{
            data: counts,
            backgroundColor: [
                '#6256d9',
                '#339af0',
                '#18a879',
                '#ffad60',
                '#e45b69',
                '#9b72cf'
            ],
            borderWidth: 2,
            borderColor: '#ffffff'
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Bar Chart
new Chart(document.getElementById('barChart'), {
    type: 'bar',

    data: {
        labels: labels,
        datasets: [{
            label: 'Students',
            data: counts,
            backgroundColor: '#6256d9',
            borderRadius: 7
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});

// Monthly Registration Chart
new Chart(document.getElementById('registrationChart'), {
    type: 'line',

    data: {
        labels: months,
        datasets: [{
            label: 'New Registrations',
            data: monthlyCounts,
            borderColor: '#6256d9',
            backgroundColor: 'rgba(98,86,217,0.12)',
            fill: true,
            tension: 0.4
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});
</script>

</body>
</html>
