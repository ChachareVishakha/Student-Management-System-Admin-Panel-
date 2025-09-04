<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Search Student</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow-lg p-4">
    <h2 class="text-center mb-4">🔍 Search Student</h2>
    
    <form method="GET">
      <div class="row g-3 align-items-center">
        <div class="col-md-8">
          <input type="text" name="id" class="form-control" placeholder="Enter Student ID" required>
        </div>
        <div class="col-md-4">
          <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
      </div>
    </form>
    
    <?php
    if (isset($_GET['id'])) {
      $id = $_GET['id'];
      $stmt = $conn->prepare("SELECT * FROM students WHERE studentid = ?");
      $stmt->bind_param("s", $id);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
        echo '<div class="table-responsive mt-4">';
        echo '<table class="table table-bordered table-hover shadow-sm bg-white">';
        echo '<thead class="table-dark"><tr><th>ID</th><th>Name</th><th>DOB</th><th>Address</th><th>Email</th><th>Contact</th></tr></thead>';
        echo '<tbody>';
        while ($row = $result->fetch_assoc()) {
          echo '<tr>';
          echo '<td>' . htmlspecialchars($row['studentid']) . '</td>';
          echo '<td>' . htmlspecialchars($row['name']) . '</td>';
          echo '<td>' . htmlspecialchars($row['dob']) . '</td>';
          echo '<td>' . htmlspecialchars($row['address']) . '</td>';
          echo '<td>' . htmlspecialchars($row['email']) . '</td>';
          echo '<td>' . htmlspecialchars($row['contact']) . '</td>';
          echo '</tr>';
        }
        echo '</tbody></table></div>';
      } else {
        echo '<div class="alert alert-danger mt-4 text-center">❌ No student found with that ID.</div>';
      }
      $stmt->close();
    }
    $conn->close();
    ?>
    
    <div class="text-center mt-3">
      <a href="index.php" class="btn btn-secondary">🏠 Back to Home</a>
    </div>
  </div>
</div>

</body>
</html>
