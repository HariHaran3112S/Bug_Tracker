<?php include 'includes/header.php'; ?>

<?php
// Check for success message
if(isset($_GET['success'])) {
    $message = '';
    $icon = 'success';
    switch($_GET['success']) {
        case 'added':
            $message = 'New developer has been added successfully to the team!';
            break;
        case 'updated':
            $message = 'Developer details have been updated successfully!';
            break;
        case 'deleted':
            $message = 'Developer has been removed from the system!';
            $icon = 'info';
            break;
    }
    if($message) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: '$icon',
                    title: 'Success!',
                    text: '$message',
                    timer: 3000,
                    showConfirmButton: true,
                    confirmButtonText: 'OK'
                });
            });
        </script>";
    }
}
?>

<div class="table-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0"><i class="bi bi-people"></i> All Developers</h5>
        <a href="add-developer.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Developer
        </a>
    </div>
    
    <div class="table-responsive">
        <table id="dataTable" class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Project</th>
                    <th>Assigned Bugs</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $developers_query = "SELECT d.*, p.name as project_name,
                                    (SELECT COUNT(*) FROM bugs WHERE assigned_to = d.id AND status != 'Closed') as active_bugs
                                    FROM developers d 
                                    LEFT JOIN projects p ON d.project_id = p.id
                                    ORDER BY d.id DESC";
                $developers_result = $conn->query($developers_query);
                
                if($developers_result->num_rows > 0) {
                    $fake_id = 1;
                    while($developer = $developers_result->fetch_assoc()) {
                        ?>
                        <tr>
                            <td><strong><?php echo $fake_id++; ?></strong></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                        <strong><?php echo strtoupper(substr($developer['name'], 0, 1)); ?></strong>
                                    </div>
                                    <strong><?php echo htmlspecialchars($developer['name']); ?></strong>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($developer['email']); ?></td>
                            <td><span class="badge bg-info"><?php echo htmlspecialchars($developer['role']); ?></span></td>
                            <td>
                                <?php echo $developer['project_name'] ? '<span class="badge bg-primary">' . htmlspecialchars($developer['project_name']) . '</span>' : '<span class="text-muted">No Project</span>'; ?>
                            </td>
                            <td>
                                <?php if($developer['active_bugs'] > 0): ?>
                                    <span class="badge bg-warning"><?php echo $developer['active_bugs']; ?> Active</span>
                                <?php else: ?>
                                    <span class="text-muted">No active bugs</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($developer['created_at'])); ?></td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="edit-developer.php?id=<?php echo $developer['id']; ?>" class="btn btn-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?php echo $developer['id']; ?>, 'developer')" class="btn btn-danger" title="Delete">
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