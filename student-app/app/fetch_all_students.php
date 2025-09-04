<?php
include 'db.php';

// Fetch all students
$query = "SELECT * FROM students";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Students</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { background: #f8f9fa; }
    .navbar-custom {
      background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
    }
    .table-custom {
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 6px 16px rgba(0,0,0,0.1);
    }
    .search-box {
      max-width: 400px;
    }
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
        <li class="nav-item"><a href="dashboard.php" class="nav-link">Dashboard</a></li>
        <li class="nav-item"><a href="add-student.php" class="nav-link">Add Student</a></li>
        <li class="nav-item"><a href="fetch_all_students.php" class="nav-link active">All Students</a></li>
        <li class="nav-item"><a href="fetch_studentid.php" class="nav-link">Search</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Main Content -->
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">📋 All Students</h2>
    <input type="text" id="searchInput" class="form-control search-box" placeholder="🔍 Search students...">
  </div>

  <?php if ($result->num_rows > 0) { ?>
    <div class="table-responsive table-custom">
      <table class="table table-striped table-hover align-middle mb-0">
        <thead class="table-dark">
          <tr>
            <th>Student ID</th>
            <th>Name</th>
            <th>Date of Birth</th>
            <th>Address</th>
            <th>Email</th>
            <th>Contact</th>
            <th class="text-center">Actions</th>
          </tr>
        </thead>
        <tbody id="studentTable">
          <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
              <td><?= htmlspecialchars($row['studentid']) ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['dob']) ?></td>
              <td><?= htmlspecialchars($row['address']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['contact']) ?></td>
              <td class="text-center">
                <a href="edit-student.php?id=<?= $row['studentid'] ?>" 
                   class="btn btn-sm btn-warning me-2" title="Edit">
                   <i class="bi bi-pencil-square"></i>
                </a>
                <a href="delete-student.php?id=<?= $row['studentid'] ?>" 
                   class="btn btn-sm btn-danger" 
                   onclick="return confirm('Are you sure you want to delete this student?')" 
                   title="Delete">
                   <i class="bi bi-trash"></i>
                </a>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } else { ?>
    <div class="alert alert-info text-center">No students found.</div>
  <?php } ?>

  <div class="text-center">
    <a href="index.php" class="btn btn-outline-primary mt-4">🏠 Back to Home</a>
  </div>
</div>

<!-- Footer -->
<footer class="text-center py-3 bg-light border-top mt-5">
  <small class="text-muted">© <?php echo date('Y'); ?> Student Management System</small>
</footer>

<!-- Bootstrap + Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Simple client-side search
  document.getElementById("searchInput").addEventListener("keyup", function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#studentTable tr");
    rows.forEach(row => {
      row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
    });
  });
</script>
</body>
</html>

<?php $conn->close(); ?>
