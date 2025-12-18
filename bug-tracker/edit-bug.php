<?php
require_once 'config/db.php';

// Get bug ID
if(!isset($_GET['id'])) {
    header('Location: bugs-list.php');
    exit();
}

$bug_id = intval($_GET['id']);

// Handle form submission BEFORE any output
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $priority = sanitize($_POST['priority']);
    $status = sanitize($_POST['status']);
    $assigned_to = !empty($_POST['assigned_to']) ? intval($_POST['assigned_to']) : NULL;
    $project_id = !empty($_POST['project_id']) ? intval($_POST['project_id']) : NULL;
    
    // Use prepared statement for security
    $stmt = $conn->prepare("UPDATE bugs SET title = ?, description = ?, priority = ?, status = ?, assigned_to = ?, project_id = ? WHERE id = ?");
    $stmt->bind_param("ssssiii", $title, $description, $priority, $status, $assigned_to, $project_id, $bug_id);
    
    if($stmt->execute()) {
        $stmt->close();
        header('Location: bugs-list.php?success=updated');
        exit();
    } else {
        $error = "Error updating bug: " . $conn->error;
        $stmt->close();
    }
}

// Get bug details
$bug_query = "SELECT * FROM bugs WHERE id = $bug_id";
$bug_result = $conn->query($bug_query);

if($bug_result->num_rows == 0) {
    header('Location: bugs-list.php');
    exit();
}

$bug = $bug_result->fetch_assoc();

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
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Edit Bug #<?php echo $bug['id']; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" id="bugForm" novalidate>
                    <div class="mb-3">
                        <label for="title" class="form-label">Bug Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($bug['title']); ?>" required>
                        <div class="invalid-feedback">Please enter a bug title (minimum 5 characters).</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="5" required><?php echo htmlspecialchars($bug['description']); ?></textarea>
                        <div class="invalid-feedback">Please enter a description (minimum 10 characters).</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
                            <select class="form-select" id="priority" name="priority" required>
                                <option value="">Select Priority</option>
                                <option value="Low" <?php echo $bug['priority'] == 'Low' ? 'selected' : ''; ?>>Low</option>
                                <option value="Medium" <?php echo $bug['priority'] == 'Medium' ? 'selected' : ''; ?>>Medium</option>
                                <option value="High" <?php echo $bug['priority'] == 'High' ? 'selected' : ''; ?>>High</option>
                                <option value="Critical" <?php echo $bug['priority'] == 'Critical' ? 'selected' : ''; ?>>Critical</option>
                            </select>
                            <div class="invalid-feedback">Please select a priority level.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="">Select Status</option>
                                <option value="Open" <?php echo $bug['status'] == 'Open' ? 'selected' : ''; ?>>Open</option>
                                <option value="In Progress" <?php echo $bug['status'] == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="Resolved" <?php echo $bug['status'] == 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                                <option value="Closed" <?php echo $bug['status'] == 'Closed' ? 'selected' : ''; ?>>Closed</option>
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
                                        $selected = ($bug['project_id'] == $project['id']) ? 'selected' : '';
                                        echo '<option value="' . $project['id'] . '" ' . $selected . '>' . htmlspecialchars($project['name']) . '</option>';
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
                                        $selected = ($bug['assigned_to'] == $developer['id']) ? 'selected' : '';
                                        echo '<option value="' . $developer['id'] . '" data-project="' . $developer['project_id'] . '" ' . $selected . '>' . htmlspecialchars($developer['name']) . '</option>';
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
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle"></i> Update Bug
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
    
    // Initialize filtering on page load
    document.getElementById('project_id').dispatchEvent(new Event('change'));
})();
</script>

<?php include 'includes/footer.php'; ?>