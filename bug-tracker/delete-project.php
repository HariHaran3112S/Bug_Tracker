<?php
require_once 'config/db.php';
require_once 'includes/data-consistency.php';

$project_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($project_id > 0) {
    // Get project name for logging
    $stmt = $conn->prepare("SELECT name FROM projects WHERE id = ?");
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $project_name = $result->num_rows > 0 ? $result->fetch_assoc()['name'] : 'Unknown';
    $stmt->close();
    
    // Handle related data updates
    $consistency_result = updateProjectRelatedData($conn, $project_id, 'delete');
    
    if ($consistency_result['success']) {
        // Delete the project
        $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->bind_param("i", $project_id);
        
        if ($stmt->execute()) {
            $stmt->close();
            // Log the deletion
            logDataChange($conn, 'projects', 'DELETE', $project_id, "Deleted project: {$project_name}");
            header("Location: projects-list.php?success=deleted");
        } else {
            $stmt->close();
            header("Location: projects-list.php?error=delete_failed");
        }
    } else {
        header("Location: projects-list.php?error=delete_failed");
    }
} else {
    header("Location: projects-list.php");
}
exit();
?>