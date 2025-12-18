<?php
// edit-project.php - full working, safe version
// Processing happens BEFORE any HTML output to avoid "headers already sent" errors.

require_once 'config/db.php';
require_once 'includes/data-consistency.php';
require_once 'includes/notifications.php';

// 1) Validate & get project ID (redirect immediately if missing)
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: projects-list.php');
    exit();
}
$project_id = intval($_GET['id']);

// 2) Handle form submission (do this BEFORE including header / any HTML)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Basic sanitization
    $name        = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $status      = isset($_POST['status']) ? trim($_POST['status']) : '';
    $start_date  = isset($_POST['start_date']) ? trim($_POST['start_date']) : '';
    $end_date    = isset($_POST['end_date']) ? trim($_POST['end_date']) : '';

    // Use centralized validation
    $project_data = [
        'name' => $name,
        'description' => $description,
        'status' => $status,
        'start_date' => $start_date,
        'end_date' => $end_date
    ];
    $errors = validateProjectData($project_data);

    if (empty($errors)) {
        // Prepare update statement
        $stmt = $conn->prepare("
            UPDATE projects
            SET name = ?, description = ?, status = ?, start_date = ?, end_date = ?
            WHERE id = ?
        ");
        if ($stmt === false) {
            $errors[] = "Prepare failed: " . $conn->error;
        } else {
            $stmt->bind_param("sssssi", $name, $description, $status, $start_date, $end_date, $project_id);
            if ($stmt->execute()) {
                // Update related data consistency
                updateProjectRelatedData($conn, $project_id, 'update');
                
                // Log the update
                logDataChange($conn, 'projects', 'UPDATE', $project_id, "Updated project: {$name}");
                
                // Success -> show SweetAlert then redirect (JS). This output is safe here
                ?>
                <!DOCTYPE html>
                <html>
                <head>
                    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                </head>
                <body>
                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Project updated',
                        text: 'Project updated successfully! Changes reflected across the system.',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(function() {
                        window.location.href = 'projects-list.php?success=updated';
                    });
                });
                </script>
                </body>
                </html>
                <?php
                exit(); // important: stop further output
            } else {
                $errors[] = "Execute failed: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    // If there are errors, we'll show them later inside the HTML after header include.
}

// 3) Fetch project details to populate form (done before HTML output)
$stmt = $conn->prepare("SELECT id, name, description, status, start_date, end_date FROM projects WHERE id = ?");
if ($stmt === false) {
    // If prepare fails, redirect back with error (no HTML sent yet)
    header("Location: projects-list.php?error=db");
    exit();
}
$stmt->bind_param("i", $project_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    // No such project
    header("Location: projects-list.php");
    exit();
}
$project = $result->fetch_assoc();
$stmt->close();

// 4) Include header (safe now because all processing & possible redirects are done)
include 'includes/header.php';
?>

<!-- HTML / Form (output) -->
<div class="mb-4">
    <h2 class="page-title"><i class="bi bi-pencil"></i> Edit Project</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="projects-list.php">Projects</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<?php
// Show errors (if any)
if (!empty($errors)) {
    echo '<div class="alert alert-danger"><ul class="mb-0">';
    foreach ($errors as $e) {
        echo '<li>' . htmlspecialchars($e) . '</li>';
    }
    echo '</ul></div>';
}
?>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Project Details</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="mb-3">
                <label for="name" class="form-label">Project Name <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control"
                       value="<?php echo htmlspecialchars($project['name'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                <textarea id="description" name="description" class="form-control" rows="4" required><?php
                    echo htmlspecialchars($project['description'] ?? '');
                ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-select" required>
                        <?php
                        $statuses = ['Active','On Hold','Completed','Cancelled'];
                        foreach ($statuses as $s) {
                            $sel = ($project['status'] === $s) ? 'selected' : '';
                            echo "<option value=\"" . htmlspecialchars($s) . "\" $sel>" . htmlspecialchars($s) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" id="start_date" name="start_date" class="form-control"
                           value="<?php echo htmlspecialchars($project['start_date'] ?? ''); ?>" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label for="end_date" class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="date" id="end_date" name="end_date" class="form-control"
                           value="<?php echo htmlspecialchars($project['end_date'] ?? ''); ?>" required>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Update Project</button>
                <a href="projects-list.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>