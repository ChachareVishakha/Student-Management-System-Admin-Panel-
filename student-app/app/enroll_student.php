<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("UPDATE students SET enrolled = 1 WHERE studentid = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
}

header("Location: dashboard.php");
exit;
?>
