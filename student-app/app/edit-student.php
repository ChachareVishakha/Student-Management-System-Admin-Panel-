<?php
include 'db.php';

$message = '';
$student = null;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM students WHERE studentid = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();

    if (!$student) {
        $message = "Student not found.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['studentid'];
    $name = $_POST['name'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    $stmt = $conn->prepare("UPDATE students SET name=?, dob=?, address=?, email=?, contact=? WHERE studentid=?");
    $stmt->bind_param("ssssss", $name, $dob, $address, $email, $contact, $id);
    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>✅ Student updated successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger'>❌ Failed to update student.</div>";
    }

    // Refresh student data
    $stmt = $conn->prepare("SELECT * FROM students WHERE studentid = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
    }
    .card {
      border-radius: 15px;
      border: none;
    }
    .form-label {
      font-weight: 500;
    }
    .btn-success {
      border-radius: 10px;
    }
    .btn-secondary {
      border-radius: 10px;
    }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="card shadow p-4">
        <h3 class="text-center mb-4">✏️ Edit Student</h3>

        <?php if ($student): ?>
        <form method="POST">
          <input type="hidden" name="studentid" value="<?= $student['studentid'] ?>">

          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="<?= $student['name'] ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="dob" class="form-control" value="<?= $student['dob'] ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" value="<?= $student['address'] ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= $student['email'] ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact" class="form-control" value="<?= $student['contact'] ?>" required>
          </div>

          <div class="d-grid gap-2">
            <button class="btn btn-success" type="submit">Save Changes</button>
            <a href="fetch_all_students.php" class="btn btn-secondary">⬅️ Back to Student List</a>
          </div>
        </form>
        <div class="mt-3"><?= $message ?></div>

        <?php else: ?>
          <div class="alert alert-warning text-center"><?= $message ?></div>
          <div class="d-grid mt-3">
            <a href="fetch_all_students.php" class="btn btn-secondary">⬅️ Back to Student List</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
</body>
</html>
