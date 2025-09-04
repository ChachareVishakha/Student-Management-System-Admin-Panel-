<?php
include 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $studentid = $conn->real_escape_string($_POST['studentid']);
    $name      = $conn->real_escape_string($_POST['name']);
    $dob       = $conn->real_escape_string($_POST['dob']);
    $address   = $conn->real_escape_string($_POST['address']);
    $email     = $conn->real_escape_string($_POST['email']);
    $contact   = $conn->real_escape_string($_POST['contact']);

    $query = "INSERT INTO students (studentid, name, dob, address, email, contact)
              VALUES ('$studentid', '$name', '$dob', '$address', '$email', '$contact')";

    if ($conn->query($query) === TRUE) {
        $message = "<div class='alert alert-success text-center'>✅ Student added successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger text-center'>❌ Error: " . $conn->error . "</div>";
    }
}

// Fetch all students
$students = $conn->query("SELECT * FROM students ORDER BY studentid DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Student</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { background: #f8f9fa; }
    .card { border-radius: 15px; border: none; box-shadow: 0 6px 18px rgba(0,0,0,0.1); }
    .form-label { font-weight: 500; }
    .btn-success, .btn-outline-primary { border-radius: 10px; }
    footer { margin-top: 50px; }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">🎓 Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="dashboard.php" class="nav-link">Dashboard</a></li>
        <li class="nav-item"><a href="add-student.php" class="nav-link active">Add Student</a></li>
        <li class="nav-item"><a href="fetch_all_students.php" class="nav-link">All Students</a></li>
        <li class="nav-item"><a href="fetch_studentid.php" class="nav-link">Search</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Add Student Form -->
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
      <div class="card p-4 mb-5">
        <h3 class="text-center mb-4">Add New Student</h3>

        <!-- Show success/error message -->
        <?php if (!empty($message)) echo $message; ?>

        <form method="POST" action="add-student.php" novalidate>
          <div class="mb-3">
            <label class="form-label">Student ID</label>
            <input type="text" name="studentid" class="form-control" placeholder="Enter Student ID" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter Full Name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="dob" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" placeholder="Enter Address" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact" class="form-control" placeholder="Enter Contact Number" required>
          </div>
          <div class="d-grid">
            <button type="submit" class="btn btn-success btn-lg">Save Student</button>
          </div>
        </form>
      </div>
    </div>
  </div>

<!-- Footer -->
<footer class="text-center py-3 bg-light border-top">
  <small class="text-muted">© <?= date('Y'); ?> Student Management System</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
