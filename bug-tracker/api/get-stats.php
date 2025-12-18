<?php
header('Content-Type: application/json');
require_once '../config/db.php';
require_once '../includes/stats-helper.php';

// Get fresh statistics
$project_stats = getProjectStats($conn);
$bug_stats = getBugStats($conn);

// Combine all stats
$all_stats = array_merge($project_stats, $bug_stats);

// Return JSON response
echo json_encode([
    'success' => true,
    'stats' => $all_stats,
    'timestamp' => date('Y-m-d H:i:s')
]);
?>