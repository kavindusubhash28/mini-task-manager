<?php
require_once 'includes/db.php';

$query = "SELECT * FROM tasks ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Task Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Task Management Dashboard</span>
        </div>
    </nav>

    <div class="container">
        
        <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Task added successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['status']) && $_GET['status'] === 'updated'): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong>Updated!</strong> Task status changed to Completed.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['status']) && $_GET['status'] === 'deleted'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Deleted!</strong> The task has been permanently removed.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_title'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> Title must be at least 3 characters long.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>


        <div class="row g-4">
            
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Add New Task</h5>
                    </div>
                    <div class="card-body">
                        <form action="actions/add-task.php" method="POST" id="taskForm">
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Task Title*</label>
                                <input type="text" name="title" id="title" class="form-control" placeholder="Enter task title">
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" class="form-control" rows="3" placeholder="Enter task details"></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="priority" class="form-label">Priority</label>
                                <select name="priority" id="priority" class="form-select">
                                    <option value="Low">Low</option>
                                    <option value="Medium" selected>Medium</option>
                                    <option value="High">High</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Add Task</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="mb-0">Task Entries</h5>
                        <input type="text" id="taskSearch" class="form-control form-control-sm w-50" placeholder="Search tasks by title...">
                    </div>
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="taskTableBody">
                                <?php if (mysqli_num_rows($result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                        <tr class="task-row">
                                            <td class="fw-bold task-title"><?php echo htmlspecialchars($row['title']); ?></td>
                                            <td class="text-muted text-truncate" style="max-width: 200px;"><?php echo htmlspecialchars($row['description']); ?></td>
                                            <td>
                                                <?php 
                                                    $priorityBadgeClass = 'badge-priority-low';
                                                    if ($row['priority'] === 'High') {
                                                        $priorityBadgeClass = 'badge-priority-high';
                                                    } elseif ($row['priority'] === 'Medium') {
                                                        $priorityBadgeClass = 'badge-priority-medium';
                                                    }
                                                ?>
                                                <span class="badge <?php echo $priorityBadgeClass; ?>"><?php echo $row['priority']; ?></span>
                                            </td>
                                            <td>
                                                <span class="badge <?php echo $row['status'] === 'Completed' ? 'status-completed' : 'status-pending'; ?>">
                                                    <?php echo $row['status']; ?>
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <?php if ($row['status'] === 'Pending'): ?>
                                                        <a href="actions/update-task.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-success">✓ Complete</a>
                                                    <?php endif; ?>
                                                    
                                                    <a href="actions/delete-task.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this task?');">Delete</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No tasks found. Add your first task!</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/app.js"></script>
</body>
</html>