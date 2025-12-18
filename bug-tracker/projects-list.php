<?php 
include 'includes/header.php';
require_once 'includes/stats-helper.php';
require_once 'includes/notifications.php';
// Get all projects with bug counts
$projects_query = "SELECT p.*, 
                   COUNT(b.id) as total_bugs,
                   SUM(CASE WHEN b.status = 'Open' THEN 1 ELSE 0 END) as open_bugs,
                   SUM(CASE WHEN b.status = 'Resolved' THEN 1 ELSE 0 END) as resolved_bugs
                   FROM projects p
                   LEFT JOIN bugs b ON p.id = b.project_id
                   GROUP BY p.id
                   ORDER BY p.id DESC";
$projects = $conn->query($projects_query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="page-title mb-0"><i class="bi bi-folder"></i> Projects</h2>
    <a href="add-project.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add New Project</a>
</div>

<?php handleNotifications(); ?>

<div class="row g-4">
    <?php if($projects && $projects->num_rows > 0): ?>
        <?php while($project = $projects->fetch_assoc()): ?>
            <?php
            $status_badge = getProjectStatusBadge($project['status']);
            $status_color = str_replace('bg-', '', $status_badge);
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-<?php echo $status_color; ?> text-white">
                        <h5 class="mb-0"><i class="bi bi-folder-fill"></i> <?php echo htmlspecialchars($project['name']); ?></h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted"><?php echo htmlspecialchars(substr($project['description'], 0, 100)); ?>...</p>
                        
                        <div class="mb-3">
                            <span class="badge bg-<?php echo $status_color; ?> mb-2"><?php echo $project['status']; ?></span>
                        </div>
                        
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <div class="border rounded p-2">
                                    <h4 class="text-primary mb-0"><?php echo $project['total_bugs']; ?></h4>
                                    <small class="text-muted">Total Bugs</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border rounded p-2">
                                    <h4 class="text-danger mb-0"><?php echo $project['open_bugs']; ?></h4>
                                    <small class="text-muted">Open</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border rounded p-2">
                                    <h4 class="text-success mb-0"><?php echo $project['resolved_bugs']; ?></h4>
                                    <small class="text-muted">Resolved</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-2">
                            <small class="text-muted"><i class="bi bi-calendar"></i> Start: <?php echo date('M d, Y', strtotime($project['start_date'])); ?></small>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted"><i class="bi bi-calendar-check"></i> End: <?php echo date('M d, Y', strtotime($project['end_date'])); ?></small>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="view-project.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-info">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <a href="edit-project.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button onclick="deleteProject(<?php echo $project['id']; ?>)" class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">No projects found. <a href="add-project.php">Create your first project</a></div>
        </div>
    <?php endif; ?>
</div>

<script>
function deleteProject(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This will unassign all bugs from this project!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'delete-project.php?id=' + id;
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>

