<?php

require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $priority = isset($_POST['priority']) ? trim($_POST['priority']) : 'Medium';
    
    if (empty($title) || strlen($title) < 3) {
        header("Location: ../index.php?error=invalid_title");
        exit;
    }

    $sql = "INSERT INTO tasks (title, description, priority, status) VALUES (?, ?, ?, 'Pending')";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $title, $description, $priority);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: ../index.php?status=success");
            exit;
        } else {
            header("Location: ../index.php?error=db_error");
            exit;
        }
    }
} else {
    header("Location: ../index.php");
    exit;
}