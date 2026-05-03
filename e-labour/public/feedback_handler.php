<?php
include('../includes/db_connect.php'); // Ensure DB connection and session start

// Check if user is logged in and is public
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'public') {
    header("Location: /e-labour/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Basic validation
    if (isset($_POST['labour_id'], $_POST['public_id'], $_POST['rating'], $_POST['comment']) &&
        is_numeric($_POST['labour_id']) && is_numeric($_POST['public_id']) && is_numeric($_POST['rating']) && !empty(trim($_POST['comment'])))
    {
        $labour_id = intval($_POST['labour_id']);
        $public_id = intval($_POST['public_id']);
        $rating = intval($_POST['rating']);
        $comment = mysqli_real_escape_string($db, trim($_POST['comment']));

        if ($public_id != $_SESSION['user_id']) {
             $_SESSION['feedback_message'] = "<div class='alert alert-danger'>Error: User mismatch.</div>";
             header("Location: view_labour.php?id=" . $labour_id);
             exit();
        }

        if ($rating < 1 || $rating > 5) {
             $_SESSION['feedback_message'] = "<div class='alert alert-danger'>Error: Invalid rating value.</div>";
             header("Location: view_labour.php?id=" . $labour_id);
             exit();
        }

        // Insert direct feedback into feedback table (consistent with existing schema)
        $sql = "INSERT INTO feedback (public_id, labour_id, rating, comment) VALUES ($public_id, $labour_id, $rating, '$comment')";

        if (mysqli_query($db, $sql)) {
            $_SESSION['feedback_message'] = "<div class='alert alert-success'>Feedback submitted successfully!</div>";
        } else {
             $_SESSION['feedback_message'] = "<div class='alert alert-danger'>Error submitting feedback: " . mysqli_error($db) . "</div>";
        }

    } else {
         $_SESSION['feedback_message'] = "<div class='alert alert-danger'>Error: Missing or invalid data submitted (Rating and Comment required).</div>";
         // Try redirecting back
         $redirect_id = isset($_POST['labour_id']) && is_numeric($_POST['labour_id']) ? intval($_POST['labour_id']) : 0;
          if ($redirect_id > 0) {
              header("Location: view_labour.php?id=" . $redirect_id);
          } else {
              header("Location: dashboard.php"); // Fallback redirect
          }
          exit();
    }

    // Redirect back to the labour view page
    header("Location: view_labour.php?id=" . $labour_id);
    exit();

} else {
    // If accessed directly via GET, redirect away
    header("Location: dashboard.php");
    exit();
}
?>