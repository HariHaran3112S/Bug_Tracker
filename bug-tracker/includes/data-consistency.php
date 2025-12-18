<?php
// Data consistency functions
function updateProjectRelatedData($conn, $project_id, $action = 'update') {
    $success = true;
    $errors = [];
    
    try {
        $conn->begin_transaction();
        
        switch($action) {
            case 'delete':
                // Unassign bugs from deleted project
                $stmt = $conn->prepare("UPDATE bugs SET project_id = NULL WHERE project_id = ?");
                $stmt->bind_param("i", $project_id);
                if (!$stmt->execute()) {
                    $errors[] = "Failed to unassign bugs from project";
                    $success = false;
                }
                $stmt->close();
                break;
                
            case 'update':
                // Check for orphaned bugs and reassign if needed
                $stmt = $conn->prepare("
                    SELECT COUNT(*) as count 
                    FROM bugs b 
                    LEFT JOIN projects p ON b.project_id = p.id 
                    WHERE b.project_id IS NOT NULL AND p.id IS NULL
                ");
                $stmt->execute();
                $result = $stmt->get_result();
                $orphaned = $result->fetch_assoc()['count'];
                $stmt->close();
                
                if ($orphaned > 0) {
                    // Fix orphaned bugs
                    $stmt = $conn->prepare("
                        UPDATE bugs 
                        SET project_id = NULL 
                        WHERE project_id NOT IN (SELECT id FROM projects)
                    ");
                    if (!$stmt->execute()) {
                        $errors[] = "Failed to fix orphaned bugs";
                        $success = false;
                    }
                    $stmt->close();
                }
                break;
        }
        
        if ($success) {
            $conn->commit();
        } else {
            $conn->rollback();
        }
        
    } catch (Exception $e) {
        $conn->rollback();
        $errors[] = $e->getMessage();
        $success = false;
    }
    
    return ['success' => $success, 'errors' => $errors];
}

function validateProjectData($data) {
    $errors = [];
    
    if (empty($data['name']) || strlen(trim($data['name'])) < 2) {
        $errors[] = "Project name must be at least 2 characters long";
    }
    
    if (empty($data['description'])) {
        $errors[] = "Project description is required";
    }
    
    $valid_statuses = ['Active', 'On Hold', 'Completed', 'Cancelled'];
    if (!in_array($data['status'], $valid_statuses)) {
        $errors[] = "Invalid project status";
    }
    
    if (!empty($data['start_date']) && !empty($data['end_date'])) {
        if (strtotime($data['start_date']) > strtotime($data['end_date'])) {
            $errors[] = "End date must be after start date";
        }
    }
    
    return $errors;
}

if (!function_exists('logDataChange')) {
    function logDataChange($conn, $table, $action, $record_id, $details = '') {
        $stmt = $conn->prepare("
            INSERT INTO activity_log (table_name, action, record_id, details, timestamp) 
            VALUES (?, ?, ?, ?, NOW())
        ");
        
        if ($stmt) {
            $stmt->bind_param("ssis", $table, $action, $record_id, $details);
            $stmt->execute();
            $stmt->close();
        }
    }
}
?>