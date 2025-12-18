<?php include 'includes/header.php'; ?>

<?php
// Get bug ID
if(!isset($_GET['id'])) {
    header('Location: bugs-list.php');
    exit();
}

$bug_id = intval($_GET['id']);

// Get bug details with developer and project info
$bug_query = "SELECT b.*, d.name as developer_name, d.email as developer_email, d.role as developer_role, p.name as project_name, p.status as project_status
              FROM bugs b 
              LEFT JOIN developers d ON b.assigned_to = d.id 
              LEFT JOIN projects p ON b.project_id = p.id
              WHERE b.id = $bug_id";
              
// Get fake ID by counting bugs with higher or equal IDs
$fake_id_query = "SELECT COUNT(*) as fake_id FROM bugs WHERE id >= $bug_id ORDER BY id DESC";
$fake_id_result = $conn->query($fake_id_query);
$fake_id = $fake_id_result->fetch_assoc()['fake_id'];
$bug_result = $conn->query($bug_query);

if($bug_result->num_rows == 0) {
    header('Location: bugs-list.php');
    exit();
}

$bug = $bug_result->fetch_assoc();
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-eye"></i> Bug Details #<?php echo $fake_id; ?></h5>
                    <div>
                        <a href="edit-bug.php?id=<?php echo $bug['id']; ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="bugs-list.php" class="btn btn-light btn-sm">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <h3 class="mb-3"><?php echo htmlspecialchars($bug['title']); ?></h3>
                        
                        <div class="mb-3">
                            <span class="badge <?php echo getPriorityBadge($bug['priority']); ?> me-2">
                                <i class="bi bi-flag-fill"></i> <?php echo $bug['priority']; ?> Priority
                            </span>
                            <span class="badge <?php echo getStatusBadge($bug['status']); ?>">
                                <i class="bi bi-circle-fill"></i> <?php echo $bug['status']; ?>
                            </span>
                        </div>
                        
                        <div class="border-start border-4 border-info ps-3 mb-4">
                            <h6 class="text-muted mb-2">Description</h6>
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($bug['description'])); ?></p>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title"><i class="bi bi-info-circle"></i> Bug Information</h6>
                                <hr>
                                
                                <div class="mb-3">
                                    <small class="text-muted d-block">Bug ID</small>
                                    <strong>#<?php echo $fake_id; ?></strong>
                                </div>
                                
                                <div class="mb-3">
                                    <small class="text-muted d-block">Created Date</small>
                                    <strong><?php echo date('F d, Y', strtotime($bug['created_at'])); ?></strong><br>
                                    <small class="text-muted"><?php echo date('h:i A', strtotime($bug['created_at'])); ?></small>
                                </div>
                                
                                <div class="mb-3">
                                    <small class="text-muted d-block">Last Updated</small>
                                    <strong><?php echo date('F d, Y', strtotime($bug['updated_at'])); ?></strong><br>
                                    <small class="text-muted"><?php echo date('h:i A', strtotime($bug['updated_at'])); ?></small>
                                </div>
                                
                                <div class="mb-3">
                                    <small class="text-muted d-block"><i class="bi bi-folder"></i> Project</small>
                                    <?php if($bug['project_name']): ?>
                                        <span class="badge bg-primary"><?php echo htmlspecialchars($bug['project_name']); ?></span>
                                        <br><small class="text-muted">Status: <?php echo $bug['project_status']; ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">No project assigned</span>
                                    <?php endif; ?>
                                </div>
                                
                                <hr>
                                
                                <div class="mb-0">
                                    <small class="text-muted d-block mb-2"><i class="bi bi-person"></i> Assigned Developer</small>
                                    <?php if($bug['developer_name']): ?>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                                <strong><?php echo strtoupper(substr($bug['developer_name'], 0, 1)); ?></strong>
                                            </div>
                                            <div>
                                                <strong class="d-block"><?php echo htmlspecialchars($bug['developer_name']); ?></strong>
                                                <small class="text-muted"><?php echo htmlspecialchars($bug['developer_role']); ?></small><br>
                                                <small class="text-muted"><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($bug['developer_email']); ?></small>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-warning mb-0" role="alert">
                                            <small><i class="bi bi-exclamation-triangle"></i> No developer assigned yet</small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="bugs-list.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                    <div>
                        <a href="edit-bug.php?id=<?php echo $bug['id']; ?>" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit Bug
                        </a>
                        <button onclick="confirmDelete(<?php echo $bug['id']; ?>, 'bug')" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete Bug
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>