<?php
// Statistics Helper Functions
function getProjectStats($conn) {
    $stats = [];
    
    // Total projects
    $result = $conn->query("SELECT COUNT(*) as total FROM projects");
    $stats['total_projects'] = $result->fetch_assoc()['total'];
    
    // Active projects
    $result = $conn->query("SELECT COUNT(*) as total FROM projects WHERE status = 'Active'");
    $stats['active_projects'] = $result->fetch_assoc()['total'];
    
    // Completed projects
    $result = $conn->query("SELECT COUNT(*) as total FROM projects WHERE status = 'Completed'");
    $stats['completed_projects'] = $result->fetch_assoc()['total'];
    
    // On hold projects
    $result = $conn->query("SELECT COUNT(*) as total FROM projects WHERE status = 'On Hold'");
    $stats['onhold_projects'] = $result->fetch_assoc()['total'];
    
    return $stats;
}

function getBugStats($conn) {
    $stats = [];
    
    // Total bugs
    $result = $conn->query("SELECT COUNT(*) as total FROM bugs");
    $stats['total_bugs'] = $result->fetch_assoc()['total'];
    
    // Open bugs
    $result = $conn->query("SELECT COUNT(*) as total FROM bugs WHERE status = 'Open'");
    $stats['open_bugs'] = $result->fetch_assoc()['total'];
    
    // In progress bugs
    $result = $conn->query("SELECT COUNT(*) as total FROM bugs WHERE status = 'In Progress'");
    $stats['in_progress_bugs'] = $result->fetch_assoc()['total'];
    
    // Resolved bugs
    $result = $conn->query("SELECT COUNT(*) as total FROM bugs WHERE status = 'Resolved'");
    $stats['resolved_bugs'] = $result->fetch_assoc()['total'];
    
    // Closed bugs
    $result = $conn->query("SELECT COUNT(*) as total FROM bugs WHERE status = 'Closed'");
    $stats['closed_bugs'] = $result->fetch_assoc()['total'];
    
    // Critical bugs (active)
    $result = $conn->query("SELECT COUNT(*) as total FROM bugs WHERE priority = 'Critical' AND status != 'Closed'");
    $stats['critical_bugs'] = $result->fetch_assoc()['total'];
    
    return $stats;
}

// Check if functions don't already exist
if (!function_exists('getPriorityBadge')) {
    function getPriorityBadge($priority) {
        switch($priority) {
            case 'Critical': return 'bg-danger';
            case 'High': return 'bg-warning';
            case 'Medium': return 'bg-info';
            case 'Low': return 'bg-success';
            default: return 'bg-secondary';
        }
    }
}

if (!function_exists('getStatusBadge')) {
    function getStatusBadge($status) {
        switch($status) {
            case 'Open': return 'bg-danger';
            case 'In Progress': return 'bg-warning';
            case 'Resolved': return 'bg-success';
            case 'Closed': return 'bg-secondary';
            default: return 'bg-secondary';
        }
    }
}

function getProjectStatusBadge($status) {
    switch($status) {
        case 'Active': return 'bg-success';
        case 'On Hold': return 'bg-warning';
        case 'Completed': return 'bg-info';
        case 'Cancelled': return 'bg-danger';
        default: return 'bg-secondary';
    }
}
?>