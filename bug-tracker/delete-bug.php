<?php
require_once 'config/db.php';

// Check if ID is provided
if(!isset($_GET['id'])) {
    header('Location: bugs-list.php');
    exit();
}

$bug_id = intval($_GET['id']);

// Delete bug
$delete_query = "DELETE FROM bugs WHERE id = $bug_id";

if($conn->query($delete_query)) {
    // Success - redirect with sweet alert trigger
    echo "<!DOCTYPE html>
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'The bug has been deleted successfully.',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            }).then((result) => {
                window.location.href = 'bugs-list.php?success=deleted';
            });
        </script>
    </body>
    </html>";
} else {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Unable to delete the bug. Please try again.',
                confirmButtonColor: '#d33'
            }).then((result) => {
                window.location.href = 'bugs-list.php';
            });
        </script>
    </body>
    </html>";
}

exit();
?>