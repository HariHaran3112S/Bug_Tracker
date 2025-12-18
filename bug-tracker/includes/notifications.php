<?php
// Notification system for data changes
function showNotification($type, $message) {
    $icon = '';
    $class = '';
    
    switch($type) {
        case 'success':
            $icon = 'bi-check-circle-fill';
            $class = 'alert-success';
            break;
        case 'error':
            $icon = 'bi-exclamation-triangle-fill';
            $class = 'alert-danger';
            break;
        case 'warning':
            $icon = 'bi-exclamation-circle-fill';
            $class = 'alert-warning';
            break;
        case 'info':
            $icon = 'bi-info-circle-fill';
            $class = 'alert-info';
            break;
    }
    
    return "
    <div class='alert {$class} alert-dismissible fade show' role='alert'>
        <i class='{$icon}'></i> {$message}
        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
    </div>";
}

// Handle URL parameters for notifications
function handleNotifications() {
    if (isset($_GET['success'])) {
        switch($_GET['success']) {
            case 'added':
                echo showNotification('success', 'Project added successfully! Dashboard statistics updated.');
                break;
            case 'updated':
                echo showNotification('success', 'Project updated successfully! Changes reflected across the system.');
                break;
            case 'deleted':
                echo showNotification('success', 'Project deleted successfully! All related data updated.');
                break;
        }
    }
    
    if (isset($_GET['error'])) {
        switch($_GET['error']) {
            case 'delete_failed':
                echo showNotification('error', 'Failed to delete project. Please try again.');
                break;
            case 'update_failed':
                echo showNotification('error', 'Failed to update project. Please try again.');
                break;
            case 'add_failed':
                echo showNotification('error', 'Failed to add project. Please try again.');
                break;
        }
    }
}
?>