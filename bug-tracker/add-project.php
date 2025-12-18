
<?php
require_once 'config/db.php';
require_once 'includes/data-consistency.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    
    // Validate project data
    $project_data = [
        'name' => $name,
        'description' => $description,
        'status' => $status,
        'start_date' => $start_date,
        'end_date' => $end_date
    ];
    $validation_errors = validateProjectData($project_data);
    
    if (empty($validation_errors)) {
        $stmt = $conn->prepare("INSERT INTO projects (name, description, status, start_date, end_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $description, $status, $start_date, $end_date);
        
        if ($stmt->execute()) {
            $project_id = $conn->insert_id;
            $stmt->close();
            
            // Log the addition
            logDataChange($conn, 'projects', 'INSERT', $project_id, "Added new project: {$name}");
            
            header("Location: projects-list.php?success=added");
            exit();
        } else {
            $error = "Error adding project: " . $conn->error;
            $stmt->close();
        }
    } else {
        $error = implode('<br>', $validation_errors);
    }
}
include 'includes/header.php';
?>

<div class="mb-4">
    <h2 class="page-title"><i class="bi bi-plus-circle"></i> Add New Project</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="projects-list.php">Projects</a></li>
            <li class="breadcrumb-item active">Add New</li>
        </ol>
    </nav>
</div>

<?php if(isset($error)): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Project Details</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="mb-3">
                <label for="name" class="form-label">Project Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="Active" selected>Active</option>
                        <option value="On Hold">On Hold</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="start_date" name="start_date" required>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="end_date" name="end_date" required>
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Project</button>
                <a href="projects-list.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

