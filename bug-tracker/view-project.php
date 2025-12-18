<?php include 'includes/header.php'; ?>

<?php
// Get project ID
$project_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get project details
$project_query = "SELECT * FROM projects WHERE id = ?";
$stmt = $conn->prepare($project_query);
$stmt->bind_param("i", $project_id);
$stmt->execute();
$project_result = $stmt->get_result();

if ($project_result->num_rows == 0) {
    header("Location: projects-list.php");
    exit();
}
$project = $project_result->fetch_assoc();

// Get bugs for this project
$bugs_query = "SELECT b.*, d.name as developer_name 
               FROM bugs b 
               LEFT JOIN developers d ON b.assigned_to = d.id 
               WHERE b.project_id = ? 
               ORDER BY b.id DESC";
$stmt = $conn->prepare($bugs_query);
$stmt->bind_param("i", $project_id);
$stmt->execute();
$bugs_result = $stmt->get_result();

// Get statistics
$stats_query = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'Open' THEN 1 ELSE 0 END) as open_count,
                SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) as resolved,
                SUM(CASE WHEN status = 'Closed' THEN 1 ELSE 0 END) as closed
                FROM bugs WHERE project_id = ?";
$stmt = $conn->prepare($stats_query);
$stmt->bind_param("i", $project_id);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
?>

<div class="mb-4">
    <h2 class="page-title"><i class="bi bi-folder"></i> <?php echo htmlspecialchars($project['name']); ?></h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="projects-list.php">Projects</a></li>
            <li class="breadcrumb-item active"><?php echo htmlspecialchars($project['name']); ?></li>
        </ol>
    </nav>
</div>

<!-- Project Details Card -->
<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Project Details</h5>
            </div>
            <div class="card-body">
                <p class="lead"><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
                
                <div class="row mt-4">
                    <div class="col-md-6">
                        <p><strong>Start Date:</strong> <?php echo date('M d, Y', strtotime($project['start_date'])); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>End Date:</strong> <?php echo date('M d, Y', strtotime($project['end_date'])); ?></p>
                    </div>
                </div>
                
                <div class="mt-3">
                    <a href="edit-project.php?id=<?php echo $project_id; ?>" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit Project
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Project Status</h5>
            </div>
            <div class="card-body text-center">
                <?php
                $status_colors = [
                    'Active' => 'success',
                    'On Hold' => 'warning',
                    'Completed' => 'info',
                    'Cancelled' => 'danger'
                ];
                $status_color = $status_colors[$project['status']] ?? 'secondary';
                ?>
                <span class="badge bg-<?php echo $status_color; ?> fs-4 mb-3"><?php echo $project['status']; ?></span>
                
                <h3 class="mb-0"><?php echo $stats['total']; ?></h3>
                <p class="text-muted">Total Bugs</p>
            </div>
        </div>
    </div>
</div>

<!-- Bug Statistics -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h2><?php echo $stats['open_count']; ?></h2>
                <p class="mb-0">Open</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h2><?php echo $stats['in_progress']; ?></h2>
                <p class="mb-0">In Progress</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h2><?php echo $stats['resolved']; ?></h2>
                <p class="mb-0">Resolved</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-dark text-white">
            <div class="card-body text-center">
                <h2><?php echo $stats['closed']; ?></h2>
                <p class="mb-0">Closed</p>
            </div>
        </div>
    </div>
</div>

<!-- Bugs List -->
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Project Bugs</h5>
        <a href="add-bug.php?project_id=<?php echo $project_id; ?>" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle"></i> Add Bug
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($bugs_result && $bugs_result->num_rows > 0): ?>
                        <?php while($bug = $bugs_result->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo $bug['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($bug['title']); ?></td>
                            <td><span class="badge <?php echo getPriorityBadge($bug['priority']); ?>"><?php echo $bug['priority']; ?></span></td>
                            <td><span class="badge <?php echo getStatusBadge($bug['status']); ?>"><?php echo $bug['status']; ?></span></td>
                            <td><?php echo htmlspecialchars($bug['developer_name'] ?? 'Unassigned'); ?></td>
                            <td><?php echo date('M d, Y', strtotime($bug['created_at'])); ?></td>
                            <td>
                                <a href="view-bug.php?id=<?php echo $bug['id']; ?>" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="edit-bug.php?id=<?php echo $bug['id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center text-muted">No bugs found for this project</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
