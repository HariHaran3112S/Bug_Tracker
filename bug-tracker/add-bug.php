<?php
require_once 'config/db.php';

// Handle form submission BEFORE any output
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $priority = sanitize($_POST['priority']);
    $status = sanitize($_POST['status']);
    $assigned_to = !empty($_POST['assigned_to']) ? intval($_POST['assigned_to']) : NULL;
    $project_id = !empty($_POST['project_id']) ? intval($_POST['project_id']) : NULL;
    
    // Use prepared statement for security
    $stmt = $conn->prepare("INSERT INTO bugs (title, description, priority, status, assigned_to, project_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssii", $title, $description, $priority, $status, $assigned_to, $project_id);
    
    if($stmt->execute()) {
        $stmt->close();
        header('Location: bugs-list.php?success=added');
        exit();
    } else {
        $error = "Error adding bug: " . $conn->error;
        $stmt->close();
    }
}

// Get all developers for JavaScript filtering
$developers_query = "SELECT d.id, d.name, d.project_id, p.name as project_name FROM developers d LEFT JOIN projects p ON d.project_id = p.id ORDER BY d.name";
$developers_result = $conn->query($developers_query);

// Get projects for dropdown
$projects_query = "SELECT id, name FROM projects WHERE status != 'Cancelled' ORDER BY name";
$projects_result = $conn->query($projects_query);

// NOW include header after processing
include 'includes/header.php';
?>

<?php if(isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Bug</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" id="bugForm" novalidate>
                    <div class="mb-3">
                        <label for="title" class="form-label">Bug Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required>
                        <div class="invalid-feedback">Please enter a bug title (minimum 5 characters).</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                        <div class="invalid-feedback">Please enter a description (minimum 10 characters).</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
                            <select class="form-select" id="priority" name="priority" required>
                                <option value="">Select Priority</option>
                                <option value="Low">Low</option>
                                <option value="Medium">Medium</option>
                                <option value="High">High</option>
                                <option value="Critical">Critical</option>
                            </select>
                            <div class="invalid-feedback">Please select a priority level.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="Open" selected>Open</option>
                                <option value="In Progress">In Progress</option>
                                <option value="Resolved">Resolved</option>
                                <option value="Closed">Closed</option>
                            </select>
                            <div class="invalid-feedback">Please select a status.</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="project_id" class="form-label">Project</label>
                            <select class="form-select" id="project_id" name="project_id">
                                <option value="">-- No Project --</option>
                                <?php
                                if($projects_result->num_rows > 0) {
                                    while($project = $projects_result->fetch_assoc()) {
                                        echo '<option value="' . $project['id'] . '">' . htmlspecialchars($project['name']) . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="assigned_to" class="form-label">Assign To Developer</label>
                            <select class="form-select" id="assigned_to" name="assigned_to">
                                <option value="">-- Unassigned --</option>
                                <?php
                                if($developers_result->num_rows > 0) {
                                    while($developer = $developers_result->fetch_assoc()) {
                                        echo '<option value="' . $developer['id'] . '" data-project="' . $developer['project_id'] . '">' . htmlspecialchars($developer['name']) . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="bugs-list.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Add Bug
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Form Validation
(function () {
    'use strict';
    
    const form = document.getElementById('bugForm');
    
    form.addEventListener('submit', function (event) {
        let isValid = true;
        
        // Title validation
        const title = document.getElementById('title');
        if (title.value.trim().length < 5) {
            title.classList.add('is-invalid');
            isValid = false;
        } else {
            title.classList.remove('is-invalid');
            title.classList.add('is-valid');
        }
        
        // Description validation
        const description = document.getElementById('description');
        if (description.value.trim().length < 10) {
            description.classList.add('is-invalid');
            isValid = false;
        } else {
            description.classList.remove('is-invalid');
            description.classList.add('is-valid');
        }
        
        // Priority validation
        const priority = document.getElementById('priority');
        if (priority.value === '') {
            priority.classList.add('is-invalid');
            isValid = false;
        } else {
            priority.classList.remove('is-invalid');
            priority.classList.add('is-valid');
        }
        
        // Status validation
        const status = document.getElementById('status');
        if (status.value === '') {
            status.classList.add('is-invalid');
            isValid = false;
        } else {
            status.classList.remove('is-invalid');
            status.classList.add('is-valid');
        }
        
        if (!isValid) {
            event.preventDefault();
            event.stopPropagation();
            
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please fill in all required fields correctly!'
            });
        }
    }, false);
    
    // Real-time validation
    document.getElementById('title').addEventListener('input', function() {
        if (this.value.trim().length >= 5) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        }
    });
    
    document.getElementById('description').addEventListener('input', function() {
        if (this.value.trim().length >= 10) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        }
    });
    
    // Filter developers based on selected project
    document.getElementById('project_id').addEventListener('change', function() {
        const selectedProject = this.value;
        const developerSelect = document.getElementById('assigned_to');
        const allOptions = developerSelect.querySelectorAll('option');
        
        allOptions.forEach(option => {
            if (option.value === '') {
                option.style.display = 'block'; // Always show "Unassigned"
            } else if (selectedProject === '') {
                option.style.display = 'block'; // Show all if no project selected
            } else {
                const optionProject = option.getAttribute('data-project');
                option.style.display = (optionProject === selectedProject || optionProject === null) ? 'block' : 'none';
            }
        });
        
        // Reset developer selection if current selection is now hidden
        const currentSelection = developerSelect.value;
        if (currentSelection && developerSelect.querySelector(`option[value="${currentSelection}"]`).style.display === 'none') {
            developerSelect.value = '';
        }
    });
})();
</script>

<?php include 'includes/footer.php'; ?>