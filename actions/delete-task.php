<?php

require_once '../includes/db.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    $id = intval($_GET['id']); 

    $sql = "DELETE FROM tasks WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: ../index.php?status=deleted");
            exit;
        }
    }
}

header("Location: ../index.php?error=delete_failed");
exit;