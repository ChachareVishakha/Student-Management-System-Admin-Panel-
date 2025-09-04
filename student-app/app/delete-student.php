<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare statement using mysqli
    $stmt = $conn->prepare("DELETE FROM students WHERE studentid = ?");
    if ($stmt) {
        $stmt->bind_param("s", $id);  // "s" = string
        if ($stmt->execute()) {
            header("Location: fetch_all_students.php?deleted=1");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Failed to delete student.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Failed to prepare the delete statement.</div>";
    }
} else {
    echo "<div class='alert alert-warning'>Invalid student ID.</div>";
}
?>
