<?php
include('../includes/db_connect.php'); // Includes session start

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if type and id are provided
if (isset($_GET['type']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $type = $_GET['type'];
    $id = intval($_GET['id']);
    $table = '';
    $id_column = '';
    $redirect_page = 'dashboard.php'; // Default redirect
    $image_to_delete = null;

    if ($type == 'public') {
        $table = 'publics';
        $id_column = 'public_id';
        $redirect_page = 'view_publics.php';
        // Optional: Delete related feedback first if ON DELETE CASCADE is not set
        // mysqli_query($db, "DELETE FROM feedback WHERE public_id = $id");
    } elseif ($type == 'labour') {
        $table = 'labours';
        $id_column = 'labour_id';
        $redirect_page = 'view_labours.php';

        // --- Get image filename before deleting the record ---
        $img_query = "SELECT profile_image FROM labours WHERE labour_id = $id LIMIT 1";
        $img_result = mysqli_query($db, $img_query);
        if ($img_result && mysqli_num_rows($img_result) > 0) {
            $img_row = mysqli_fetch_assoc($img_result);
            if (!empty($img_row['profile_image'])) {
                $image_to_delete = UPLOAD_PATH . $img_row['profile_image'];
            }
        }
        // --- End get image filename ---

         // Optional: Delete related feedback first if ON DELETE CASCADE is not set
         // mysqli_query($db, "DELETE FROM feedback WHERE labour_id = $id");
    } else {
         $_SESSION['delete_message'] = "<div class='alert alert-danger'>Invalid user type specified for deletion.</div>";
         header("Location: " . $redirect_page);
         exit();
    }

    // Construct and execute delete query
    // NO SQL INJECTION PROTECTION AS REQUESTED
    $sql = "DELETE FROM $table WHERE $id_column = $id";

    if (mysqli_query($db, $sql)) {
        if (mysqli_affected_rows($db) > 0) {
             $_SESSION['delete_message'] = "<div class='alert alert-success'>User (Type: $type, ID: $id) deleted successfully.</div>";
             // --- Delete the associated image file if it exists ---
             if ($image_to_delete && file_exists($image_to_delete)) {
                 if (!unlink($image_to_delete)) {
                     // Log error or add to message if deletion fails, but don't stop redirect
                      $_SESSION['delete_message'] .= " <span class='text-warning'>(Warning: Could not delete associated image file.)</span>";
                 }
             }
             // --- End delete image ---
        } else {
            $_SESSION['delete_message'] = "<div class='alert alert-warning'>User (Type: $type, ID: $id) not found or already deleted.</div>";
        }
    } else {
        $_SESSION['delete_message'] = "<div class='alert alert-danger'>Error deleting user: " . mysqli_error($db) . "</div>";
    }

} else {
    $_SESSION['delete_message'] = "<div class='alert alert-danger'>Invalid parameters for deletion.</div>";
    $redirect_page = 'dashboard.php'; // Redirect to dashboard if params missing
}

// Redirect back to the appropriate view page
header("Location: " . $redirect_page);
exit();
?>