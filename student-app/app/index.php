<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom Styles -->
  <style>
    .navbar-custom { 
      background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%); 
    }
    .hero-section {
      padding: 80px 20px;
      background: #f8f9fa;
    }
    .hero-section h1 {
      font-weight: 700;
      color: #343a40;
    }
    .card-custom {
      border: none;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s ease-in-out;
    }
    .card-custom:hover {
      transform: translateY(-5px);
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">🎓 Admin Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="dashboard.php" class="nav-link">Dashboard</a></li>
        <li class="nav-item"><a href="fetch_studentid.php" class="nav-link">Search</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero-section text-center">
  <div class="container">
    <h1 class="display-5">Welcome to the Student Management Admin Panel</h1>
    <p class="lead text-muted">Manage students efficiently with a modern interface.</p>
  </div>
</section>

<!-- Quick Links -->
<div class="container my-5">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card card-custom text-center p-4">
        <h5 class="fw-bold mb-3">📊 Dashboard</h5>
        <p class="text-muted">View overall statistics and insights.</p>
        <a href="dashboard.php" class="btn btn-outline-primary btn-sm">Open</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-custom text-center p-4">
        <h5 class="fw-bold mb-3">➕ Add Student</h5>
        <p class="text-muted">Enroll new students quickly.</p>
        <a href="add-student.php" class="btn btn-outline-primary btn-sm">Open</a>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card card-custom text-center p-4">
        <h5 class="fw-bold mb-3">📋 All Students</h5>
        <p class="text-muted">Browse and manage student records.</p>
        <a href="fetch_all_students.php" class="btn btn-outline-primary btn-sm">Open</a>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="text-center py-3 bg-light border-top">
  <small class="text-muted">© <?php echo date('Y'); ?> Student Management System | Admin Panel</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
