<?php include 'includes/header.php'; ?>

<?php
// Check for success message
if(isset($_GET['success'])) {
    $message = '';
    switch($_GET['success']) {
        case 'added':
            $message = 'Bug added successfully!';
            break;
        case 'updated':
            $message = 'Bug updated successfully!';
            break;
        case 'deleted':
            $message = 'Bug deleted successfully!';
            break;
    }
    if($message) {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '$message',
                timer: 2000,
                showConfirmButton: false
            });
        </script>";
    }
}
?>

<div class="table-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0"><i class="bi bi-bug"></i> All Bugs</h5>
        <a href="add-bug.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Bug
        </a>
    </div>
    
    <div class="table-responsive">
        <table id="dataTable" class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Project</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Assigned To</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $bugs_query = "SELECT b.*, d.name as developer_name, p.name as project_name 
                              FROM bugs b 
                              LEFT JOIN developers d ON b.assigned_to = d.id 
                              LEFT JOIN projects p ON b.project_id = p.id
                              ORDER BY b.id DESC";
                $bugs_result = $conn->query($bugs_query);
                
                if($bugs_result->num_rows > 0) {
                    $fake_id = 1;
                    while($bug = $bugs_result->fetch_assoc()) {
                        $description = htmlspecialchars($bug['description']);
                        $short_description = strlen($description) > 50 ? substr($description, 0, 50) . '...' : $description;
                        ?>
                        <tr>
                             <td><strong><?php echo $fake_id++; ?></strong></td>
                            <td><?php echo htmlspecialchars($bug['title']); ?></td>
                            <td><?php echo $short_description; ?></td>
                            <td>
                                <?php echo $bug['project_name'] ? '<span class="badge bg-primary">' . htmlspecialchars($bug['project_name']) . '</span>' : '<span class="text-muted">No Project</span>'; ?>
                            </td>
                            <td>
                                <span class="badge <?php echo getPriorityBadge($bug['priority']); ?>">
                                    <?php echo $bug['priority']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo getStatusBadge($bug['status']); ?>">
                                    <?php echo $bug['status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php echo $bug['developer_name'] ? htmlspecialchars($bug['developer_name']) : '<span class="text-muted">Unassigned</span>'; ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($bug['created_at'])); ?></td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="view-bug.php?id=<?php echo $bug['id']; ?>" class="btn btn-info" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="edit-bug.php?id=<?php echo $bug['id']; ?>" class="btn btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?php echo $bug['id']; ?>, 'bug')" class="btn btn-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>