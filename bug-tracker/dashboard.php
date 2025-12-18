<?php 
include 'includes/header.php';
require_once 'includes/stats-helper.php';

// Get statistics using centralized functions
$project_stats = getProjectStats($conn);
$bug_stats = getBugStats($conn);
?>

<!-- Project Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card border-start border-primary border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Projects</h6>
                        <h2 class="mb-0" data-stat="total_projects"><?php echo $project_stats['total_projects']; ?></h2>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-folder-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card border-start border-success border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Active Projects</h6>
                        <h2 class="mb-0" data-stat="active_projects"><?php echo $project_stats['active_projects']; ?></h2>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-play-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card border-start border-info border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Completed</h6>
                        <h2 class="mb-0" data-stat="completed_projects"><?php echo $project_stats['completed_projects']; ?></h2>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card border-start border-warning border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">On Hold</h6>
                        <h2 class="mb-0" data-stat="onhold_projects"><?php echo $project_stats['onhold_projects']; ?></h2>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-pause-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bug Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card border-start border-primary border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Bugs</h6>
                        <h2 class="mb-0" data-stat="total_bugs"><?php echo $bug_stats['total_bugs']; ?></h2>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-bug-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card border-start border-info border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Open Bugs</h6>
                        <h2 class="mb-0" data-stat="open_bugs"><?php echo $bug_stats['open_bugs']; ?></h2>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card border-start border-warning border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">In Progress</h6>
                        <h2 class="mb-0" data-stat="in_progress_bugs"><?php echo $bug_stats['in_progress_bugs']; ?></h2>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card border-start border-success border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Resolved</h6>
                        <h2 class="mb-0" data-stat="resolved_bugs"><?php echo $bug_stats['resolved_bugs']; ?></h2>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card stat-card border-start border-danger border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Critical Bugs (Active)</h6>
                        <h2 class="mb-0 text-danger" data-stat="critical_bugs"><?php echo $bug_stats['critical_bugs']; ?></h2>
                    </div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card stat-card border-start border-dark border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Closed Bugs</h6>
                        <h2 class="mb-0" data-stat="closed_bugs"><?php echo $bug_stats['closed_bugs']; ?></h2>
                    </div>
                    <div class="stat-icon bg-dark bg-opacity-10 text-dark">
                        <i class="bi bi-archive-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Projects and Bugs -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0"><i class="bi bi-folder"></i> Recent Projects</h5>
                <a href="projects-list.php" class="btn btn-primary btn-sm">
                    <i class="bi bi-eye"></i> View All
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Start Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent_projects_query = "SELECT * FROM projects ORDER BY id DESC LIMIT 5";
                        $recent_projects_result = $conn->query($recent_projects_query);
                        
                        if($recent_projects_result->num_rows > 0) {
                            $fake_id = 1;
                            while($project = $recent_projects_result->fetch_assoc()) {
                                $status_class = getProjectStatusBadge($project['status']);
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($project['name']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $status_class; ?>">
                                            <?php echo $project['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($project['start_date'])); ?></td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="3" class="text-center text-muted">No projects found</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Bugs</h5>
                <a href="bugs-list.php" class="btn btn-primary btn-sm">
                    <i class="bi bi-eye"></i> View All
                </a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Priority</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent_bugs_query = "SELECT * FROM bugs ORDER BY id DESC LIMIT 5";
                        $recent_bugs_result = $conn->query($recent_bugs_query);
                        
                        if($recent_bugs_result->num_rows > 0) {
                            $fake_id = 1;
                            while($bug = $recent_bugs_result->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($bug['title']); ?></td>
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
                                </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="3" class="text-center text-muted">No bugs found</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-refresh statistics every 30 seconds
function refreshStats() {
    fetch('api/get-stats.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update project stats
                document.querySelector('[data-stat="total_projects"]').textContent = data.stats.total_projects;
                document.querySelector('[data-stat="active_projects"]').textContent = data.stats.active_projects;
                document.querySelector('[data-stat="completed_projects"]').textContent = data.stats.completed_projects;
                document.querySelector('[data-stat="onhold_projects"]').textContent = data.stats.onhold_projects;
                
                // Update bug stats
                document.querySelector('[data-stat="total_bugs"]').textContent = data.stats.total_bugs;
                document.querySelector('[data-stat="open_bugs"]').textContent = data.stats.open_bugs;
                document.querySelector('[data-stat="in_progress_bugs"]').textContent = data.stats.in_progress_bugs;
                document.querySelector('[data-stat="resolved_bugs"]').textContent = data.stats.resolved_bugs;
                document.querySelector('[data-stat="critical_bugs"]').textContent = data.stats.critical_bugs;
                document.querySelector('[data-stat="closed_bugs"]').textContent = data.stats.closed_bugs;
            }
        })
        .catch(error => console.log('Stats refresh error:', error));
}

// Refresh stats every 30 seconds
setInterval(refreshStats, 30000);

// Refresh when page becomes visible again
document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
        refreshStats();
    }
});
</script>

<?php include 'includes/footer.php'; ?>