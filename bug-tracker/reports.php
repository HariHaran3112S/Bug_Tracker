<?php 
// Include header which should contain config.php
include 'includes/header.php'; 

// Get statistics for reports
$total_bugs = $conn->query("SELECT COUNT(*) as total FROM bugs")->fetch_assoc()['total'];
$total_developers = $conn->query("SELECT COUNT(*) as total FROM developers")->fetch_assoc()['total'];

// Bugs by Status
$status_query = "SELECT status, COUNT(*) as count FROM bugs GROUP BY status";
$status_result = $conn->query($status_query);
$status_data = [];
while($row = $status_result->fetch_assoc()) {
    $status_data[$row['status']] = $row['count'];
}

// Bugs by Priority
$priority_query = "SELECT priority, COUNT(*) as count FROM bugs GROUP BY priority";
$priority_result = $conn->query($priority_query);
$priority_data = [];
while($row = $priority_result->fetch_assoc()) {
    $priority_data[$row['priority']] = $row['count'];
}

// Developer Performance
$developer_query = "SELECT d.name, d.role,
                    COUNT(CASE WHEN b.status = 'Resolved' THEN 1 END) as resolved,
                    COUNT(CASE WHEN b.status = 'In Progress' THEN 1 END) as in_progress,
                    COUNT(CASE WHEN b.status = 'Open' THEN 1 END) as open_bugs,
                    COUNT(b.id) as total_assigned
                    FROM developers d
                    LEFT JOIN bugs b ON d.id = b.assigned_to
                    GROUP BY d.id, d.name, d.role
                    ORDER BY resolved DESC, total_assigned DESC";
$developer_result = $conn->query($developer_query);

// Recent Activity (Last 10 bugs)
$recent_query = "SELECT b.*, d.name as developer_name, 
                 DATEDIFF(NOW(), b.created_at) as days_old
                 FROM bugs b 
                 LEFT JOIN developers d ON b.assigned_to = d.id 
                 ORDER BY b.id DESC
                 LIMIT 10";
$recent_result = $conn->query($recent_query);
?>

<!-- Summary Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body text-center">
                <i class="bi bi-bug-fill" style="font-size: 48px;"></i>
                <h2 class="mt-3"><?php echo $total_bugs; ?></h2>
                <p class="mb-0">Total Bugs</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white">
            <div class="card-body text-center">
                <i class="bi bi-check-circle-fill" style="font-size: 48px;"></i>
                <h2 class="mt-3"><?php echo isset($status_data['Resolved']) ? $status_data['Resolved'] : 0; ?></h2>
                <p class="mb-0">Resolved Bugs</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-white">
            <div class="card-body text-center">
                <i class="bi bi-hourglass-split" style="font-size: 48px;"></i>
                <h2 class="mt-3"><?php echo isset($status_data['In Progress']) ? $status_data['In Progress'] : 0; ?></h2>
                <p class="mb-0">In Progress</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card bg-info text-white">
            <div class="card-body text-center">
                <i class="bi bi-people-fill" style="font-size: 48px;"></i>
                <h2 class="mt-3"><?php echo $total_developers; ?></h2>
                <p class="mb-0">Total Developers</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <!-- Bugs by Status Chart -->
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Bugs by Status</h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Bugs by Priority Chart -->
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Bugs by Priority</h5>
            </div>
            <div class="card-body">
                <canvas id="priorityChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Developer Performance Table -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="bi bi-trophy"></i> Developer Performance</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Developer</th>
                        <th>Role</th>
                        <th><span class="badge bg-success">Resolved</span></th>
                        <th><span class="badge bg-warning">In Progress</span></th>
                        <th><span class="badge bg-primary">Open</span></th>
                        <th>Total Assigned</th>
                        <th>Resolution Rate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if($developer_result && $developer_result->num_rows > 0) {
                        while($dev = $developer_result->fetch_assoc()) {
                            $resolution_rate = $dev['total_assigned'] > 0 ? round(($dev['resolved'] / $dev['total_assigned']) * 100) : 0;
                            ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($dev['name']); ?></strong></td>
                                <td><span class="badge bg-info"><?php echo htmlspecialchars($dev['role']); ?></span></td>
                                <td><?php echo $dev['resolved']; ?></td>
                                <td><?php echo $dev['in_progress']; ?></td>
                                <td><?php echo $dev['open_bugs']; ?></td>
                                <td><strong><?php echo $dev['total_assigned']; ?></strong></td>
                                <td>
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar <?php echo $resolution_rate >= 50 ? 'bg-success' : 'bg-warning'; ?>" 
                                             role="progressbar" 
                                             style="width: <?php echo $resolution_rate; ?>%;" 
                                             aria-valuenow="<?php echo $resolution_rate; ?>" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                            <?php echo $resolution_rate; ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="7" class="text-center text-muted">No developers found</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="card">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Bug Activity</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Bug ID</th>
                        <th>Title</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th>Age</th>
                        <th>Created Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if($recent_result && $recent_result->num_rows > 0) {
                        $fake_id = 1;
                        while($bug = $recent_result->fetch_assoc()) {
                            // Priority badge function
                            $priority_badges = [
                                'Low' => 'bg-secondary',
                                'Medium' => 'bg-info',
                                'High' => 'bg-warning',
                                'Critical' => 'bg-danger'
                            ];
                            $priority_badge = $priority_badges[$bug['priority']] ?? 'bg-secondary';
                            
                            // Status badge function
                            $status_badges = [
                                'Open' => 'bg-primary',
                                'In Progress' => 'bg-warning',
                                'Resolved' => 'bg-success',
                                'Closed' => 'bg-dark'
                            ];
                            $status_badge = $status_badges[$bug['status']] ?? 'bg-secondary';
                            ?>
                            <tr>
                                <td><strong><?php echo $fake_id++; ?></strong></td>
                                <td><?php echo htmlspecialchars($bug['title']); ?></td>
                                <td><span class="badge <?php echo $priority_badge; ?>"><?php echo $bug['priority']; ?></span></td>
                                <td><span class="badge <?php echo $status_badge; ?>"><?php echo $bug['status']; ?></span></td>
                                <td><?php echo $bug['developer_name'] ? htmlspecialchars($bug['developer_name']) : '<span class="text-muted">Unassigned</span>'; ?></td>
                                <td>
                                    <?php 
                                    if($bug['days_old'] == 0) echo '<span class="badge bg-success">Today</span>';
                                    elseif($bug['days_old'] == 1) echo '<span class="badge bg-info">1 day</span>';
                                    elseif($bug['days_old'] <= 7) echo '<span class="badge bg-warning">' . $bug['days_old'] . ' days</span>';
                                    else echo '<span class="badge bg-danger">' . $bug['days_old'] . ' days</span>';
                                    ?>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($bug['created_at'])); ?></td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="7" class="text-center text-muted">No recent activity</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>

<script>
// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    
    // Status Chart Data
    const statusData = {
        labels: ['Open', 'In Progress', 'Resolved', 'Closed'],
        datasets: [{
            data: [
                <?php echo isset($status_data['Open']) ? $status_data['Open'] : 0; ?>,
                <?php echo isset($status_data['In Progress']) ? $status_data['In Progress'] : 0; ?>,
                <?php echo isset($status_data['Resolved']) ? $status_data['Resolved'] : 0; ?>,
                <?php echo isset($status_data['Closed']) ? $status_data['Closed'] : 0; ?>
            ],
            backgroundColor: [
                'rgba(13, 110, 253, 0.8)',   // Blue - Open
                'rgba(255, 193, 7, 0.8)',     // Yellow - In Progress
                'rgba(25, 135, 84, 0.8)',     // Green - Resolved
                'rgba(52, 58, 64, 0.8)'       // Dark - Closed
            ],
            borderColor: [
                'rgb(13, 110, 253)',
                'rgb(255, 193, 7)',
                'rgb(25, 135, 84)',
                'rgb(52, 58, 64)'
            ],
            borderWidth: 2
        }]
    };

    // Priority Chart Data
    const priorityData = {
        labels: ['Low', 'Medium', 'High', 'Critical'],
        datasets: [{
            label: 'Number of Bugs',
            data: [
                <?php echo isset($priority_data['Low']) ? $priority_data['Low'] : 0; ?>,
                <?php echo isset($priority_data['Medium']) ? $priority_data['Medium'] : 0; ?>,
                <?php echo isset($priority_data['High']) ? $priority_data['High'] : 0; ?>,
                <?php echo isset($priority_data['Critical']) ? $priority_data['Critical'] : 0; ?>
            ],
            backgroundColor: [
                'rgba(108, 117, 125, 0.8)',   // Gray - Low
                'rgba(13, 202, 240, 0.8)',    // Cyan - Medium
                'rgba(255, 193, 7, 0.8)',     // Yellow - High
                'rgba(220, 53, 69, 0.8)'      // Red - Critical
            ],
            borderColor: [
                'rgb(108, 117, 125)',
                'rgb(13, 202, 240)',
                'rgb(255, 193, 7)',
                'rgb(220, 53, 69)'
            ],
            borderWidth: 2
        }]
    };

    // Create Status Chart (Pie Chart)
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'pie',
            data: statusData,
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += context.parsed + ' bugs';
                                return label;
                            }
                        }
                    }
                }
            }
        });
    }

    // Create Priority Chart (Bar Chart)
    const priorityCtx = document.getElementById('priorityChart');
    if (priorityCtx) {
        new Chart(priorityCtx, {
            type: 'bar',
            data: priorityData,
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Bugs: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        },
                        title: {
                            display: true,
                            text: 'Number of Bugs'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Priority Level'
                        }
                    }
                }
            }
        });
    }
    
    console.log('Charts initialized successfully!');
});
</script>

<?php include 'includes/footer.php'; ?>