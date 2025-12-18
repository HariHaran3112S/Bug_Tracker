<?php
require_once 'config/db.php';

// Get developer ID
if(!isset($_GET['id'])) {
    header('Location: developers-list.php');
    exit();
}

$developer_id = intval($_GET['id']);

// Handle form submission BEFORE any output
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $role = sanitize($_POST['role']);
    $project_id = !empty($_POST['project_id']) ? intval($_POST['project_id']) : NULL;
    
    // Check if email already exists for other developers
    $check_query = "SELECT id FROM developers WHERE email = '$email' AND id != $developer_id";
    $check_result = $conn->query($check_query);
    
    if($check_result->num_rows > 0) {
        $error = "Another developer with this email already exists!";
    } else {
        // Use prepared statement for security
        $stmt = $conn->prepare("UPDATE developers SET name = ?, email = ?, role = ?, project_id = ? WHERE id = ?");
        $stmt->bind_param("sssii", $name, $email, $role, $project_id, $developer_id);
        
        if($stmt->execute()) {
            $stmt->close();
            header('Location: developers-list.php?success=updated');
            exit();
        } else {
            $error = "Error updating developer: " . $conn->error;
            $stmt->close();
        }
    }
}

// Get developer details
$developer_query = "SELECT * FROM developers WHERE id = $developer_id";
$developer_result = $conn->query($developer_query);

if($developer_result->num_rows == 0) {
    header('Location: developers-list.php');
    exit();
}

$developer = $developer_result->fetch_assoc();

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
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-pencil"></i> Edit Developer #<?php echo $developer['id']; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="" id="developerForm" novalidate>
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($developer['name']); ?>" required>
                        <div class="invalid-feedback">Please enter full name (minimum 3 characters).</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($developer['email']); ?>" required>
                        <small class="text-muted">Must be unique</small>
                        <div class="invalid-feedback">Please enter a valid email address.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="">Select Role</option>
                            <option value="Frontend Developer" <?php echo $developer['role'] == 'Frontend Developer' ? 'selected' : ''; ?>>Frontend Developer</option>
                            <option value="Backend Developer" <?php echo $developer['role'] == 'Backend Developer' ? 'selected' : ''; ?>>Backend Developer</option>
                            <option value="Full Stack Developer" <?php echo $developer['role'] == 'Full Stack Developer' ? 'selected' : ''; ?>>Full Stack Developer</option>
                            <option value="Senior Developer" <?php echo $developer['role'] == 'Senior Developer' ? 'selected' : ''; ?>>Senior Developer</option>
                            <option value="Junior Developer" <?php echo $developer['role'] == 'Junior Developer' ? 'selected' : ''; ?>>Junior Developer</option>
                            <option value="DevOps Engineer" <?php echo $developer['role'] == 'DevOps Engineer' ? 'selected' : ''; ?>>DevOps Engineer</option>
                            <option value="QA Engineer" <?php echo $developer['role'] == 'QA Engineer' ? 'selected' : ''; ?>>QA Engineer</option>
                            <option value="Mobile Developer" <?php echo $developer['role'] == 'Mobile Developer' ? 'selected' : ''; ?>>Mobile Developer</option>
                        </select>
                        <div class="invalid-feedback">Please select a role.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="project_id" class="form-label">Assign to Project</label>
                        <select class="form-select" id="project_id" name="project_id">
                            <option value="">-- No Project --</option>
                            <?php
                            if($projects_result->num_rows > 0) {
                                while($project = $projects_result->fetch_assoc()) {
                                    $selected = ($developer['project_id'] == $project['id']) ? 'selected' : '';
                                    echo '<option value="' . $project['id'] . '" ' . $selected . '>' . htmlspecialchars($project['name']) . '</option>';
                                }
                            }
                            ?>
                        </select>
                        <small class="text-muted">Optional: Assign developer to a specific project</small>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="developers-list.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle"></i> Update Developer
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
    
    const form = document.getElementById('developerForm');
    
    // Email validation regex
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    form.addEventListener('submit', function (event) {
        let isValid = true;
        
        // Name validation
        const name = document.getElementById('name');
        if (name.value.trim().length < 3) {
            name.classList.add('is-invalid');
            isValid = false;
        } else {
            name.classList.remove('is-invalid');
            name.classList.add('is-valid');
        }
        
        // Email validation
        const email = document.getElementById('email');
        if (!emailRegex.test(email.value.trim())) {
            email.classList.add('is-invalid');
            isValid = false;
        } else {
            email.classList.remove('is-invalid');
            email.classList.add('is-valid');
        }
        
        // Role validation
        const role = document.getElementById('role');
        if (role.value === '') {
            role.classList.add('is-invalid');
            isValid = false;
        } else {
            role.classList.remove('is-invalid');
            role.classList.add('is-valid');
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
    document.getElementById('name').addEventListener('input', function() {
        if (this.value.trim().length >= 3) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        }
    });
    
    document.getElementById('email').addEventListener('input', function() {
        if (emailRegex.test(this.value.trim())) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        }
    });
    
    document.getElementById('role').addEventListener('change', function() {
        if (this.value !== '') {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        }
    });
})();
</script>

<?php include 'includes/footer.php'; ?>