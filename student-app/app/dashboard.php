<?php
include 'db.php';

// Fetch total students
$totalQuery = "SELECT COUNT(*) AS total FROM students";
$totalResult = $conn->query($totalQuery);
$totalStudents = $totalResult->fetch_assoc()['total'] ?? 0;

// Recent Enrollments
$recentQuery = "SELECT COUNT(*) AS recent FROM students WHERE dob >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
$recentResult = $conn->query($recentQuery);
$recentStudents = $recentResult->fetch_assoc()['recent'] ?? 0;

// Total unique emails
$emailQuery = "SELECT COUNT(DISTINCT email) AS emails FROM students";
$emailResult = $conn->query($emailQuery);
$totalEmails = $emailResult->fetch_assoc()['emails'] ?? 0;

// Last 5 added students
$latestQuery = "SELECT * FROM students ORDER BY studentid DESC LIMIT 5";
$latestResult = $conn->query($latestQuery);

// Students by month (for chart)
$chartQuery = "
  SELECT MONTH(dob) AS month, COUNT(*) AS count 
  FROM students 
  WHERE YEAR(dob) = YEAR(CURDATE()) 
  GROUP BY MONTH(dob)";
$chartResult = $conn->query($chartQuery);

// Fetch enrolled students
$enrolledQuery = "SELECT COUNT(*) AS enrolled FROM students WHERE enrolled = 1";
$enrolledResult = $conn->query($enrolledQuery);
$enrolledStudents = $enrolledResult->fetch_assoc()['enrolled'] ?? 0;

$months = [];
$counts = [];
while ($row = $chartResult->fetch_assoc()) {
    $months[] = date("F", mktime(0, 0, 0, $row['month'], 10));
    $counts[] = $row['count'];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- FullCalendar -->
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">

  <style>
    body { background: #f8f9fa; }
    .navbar-custom { background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%); }
    .card-custom {
      border-radius: 14px;
      border: none;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card-custom:hover { transform: translateY(-5px); box-shadow: 0 8px 24px rgba(0,0,0,0.15); }
    #calendar { max-width: 100%; margin: 0 auto; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">🎓 Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="dashboard.php" class="nav-link active">Dashboard</a></li>
        <li class="nav-item"><a href="add-student.php" class="nav-link">Add Student</a></li>
        <li class="nav-item"><a href="fetch_all_students.php" class="nav-link">All Students</a></li>
        <li class="nav-item"><a href="fetch_studentid.php" class="nav-link">Search</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Dashboard -->
<div class="container py-5">
  <h2 class="mb-4 text-center">📊 Admin Dashboard</h2>

  <!-- Stats Row -->
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card card-custom p-4 text-center bg-primary text-white">
        <i class="bi bi-people-fill fs-1 mb-2"></i>
        <h5>Total Students</h5>
        <h3><?= $totalStudents ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-custom p-4 text-center bg-success text-white">
        <i class="bi bi-calendar-check fs-1 mb-2"></i>
        <h5>Recent Enrollments </h5>
        <h3><?= $enrolledStudents ?></h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-custom p-4 text-center bg-warning text-dark">
        <i class="bi bi-envelope-at fs-1 mb-2"></i>
        <h5>Total Emails</h5>
        <h3><?= $totalEmails ?></h3>
      </div>
    </div>
  </div>

  <!-- Latest Students -->
  <div class="mt-5">
    <div class="card card-custom">
      <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">🆕 Latest Added Students</h5>
        <a href="fetch_all_students.php" class="btn btn-sm btn-light">View All</a>
      </div>
      <div class="card-body table-responsive">
        <?php if ($latestResult->num_rows > 0) { ?>
          <table class="table table-hover table-striped align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
              </tr>
            </thead>
            <tbody>
              <?php while ($row = $latestResult->fetch_assoc()) { ?>
                <tr>
                  <td><span class="badge bg-primary"><?= htmlspecialchars($row['studentid']) ?></span></td>
                  <td><?= htmlspecialchars($row['name']) ?></td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td><?= htmlspecialchars($row['contact']) ?></td>
                  <td>
                      <?php if ($row['enrolled'] == 1): ?>
                      <span class="badge bg-success">Enrolled</span>
                      <?php else: ?>
                      <a href="enroll_student.php?id=<?= $row['studentid'] ?>" class="btn btn-sm btn-outline-success">
                      Enroll
                      </a>
                      <?php endif; ?>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        <?php } else { ?>
          <p class="text-muted">No recent students added.</p>
        <?php } ?>
      </div>
    </div>
  </div>

  <!-- Graph + Calendar Row -->
  <div class="row mt-5 g-4">
    <div class="col-lg-6">
      <div class="card card-custom p-3">
        <h5 class="text-center mb-3">📈 Student Enrollments by Month</h5>
        <canvas id="enrollChart" height="250"></canvas>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card card-custom p-3">
        <h5 class="text-center mb-3">🗓 Academic Calendar</h5>
        <div id="calendar"></div>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="index.php" class="btn btn-outline-primary">🏠 Back to Home</a>
  </div>
</div>

<!-- Footer -->
<footer class="text-center py-3 bg-light border-top mt-5">
  <small class="text-muted">© <?= date('Y') ?> Student Management System</small>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

<script>
// Chart.js
const ctx = document.getElementById('enrollChart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($months) ?>,
    datasets: [{
      label: 'Enrollments',
      data: <?= json_encode($counts) ?>,
      backgroundColor: 'rgba(54, 162, 235, 0.6)',
      borderColor: 'rgba(54, 162, 235, 1)',
      borderWidth: 1,
      borderRadius: 6
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true } }
  }
});

// FullCalendar
document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar');
  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    height: 400,
    events: [
      { title: 'Exams', start: '<?= date("Y-m-15") ?>' },
      { title: 'Project Submission', start: '<?= date("Y-m-25") ?>' }
    ]
  });
  calendar.render();
});
</script>
</body>
</html>
