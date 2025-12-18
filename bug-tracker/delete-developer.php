<?php
require_once 'config/db.php';

// Check if ID is provided
if(!isset($_GET['id'])) {
    header('Location: developers-list.php');
    exit();
}

$developer_id = intval($_GET['id']);

// Delete developer (bugs will be set to NULL due to ON DELETE SET NULL)
$delete_query = "DELETE FROM developers WHERE id = $developer_id";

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
                text: 'The developer has been removed successfully.',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            }).then((result) => {
                window.location.href = 'developers-list.php?success=deleted';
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
                text: 'Unable to delete the developer. Please try again.',
                confirmButtonColor: '#d33'
            }).then((result) => {
                window.location.href = 'developers-list.php';
            });
        </script>
    </body>
    </html>";
}

exit();
?>