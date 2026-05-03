<?php
include('../includes/header.php');

// Check if user is logged in and is public
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'public') {
    header("Location: /e-labour/login.php");
    exit();
}

// Get Labour ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
     echo "<div class='alert alert-danger'>Invalid Labour ID specified.</div>";
     include('../includes/footer.php');
     exit();
}
$labour_id = intval($_GET['id']);

// Fetch Labour Details
$query_labour = "SELECT full_name, service_offered, city FROM labours WHERE labour_id = $labour_id";
$result_labour = mysqli_query($db, $query_labour);

if (mysqli_num_rows($result_labour) != 1) {
    echo "<div class='alert alert-danger'>Labour not found.</div>";
    include('../includes/footer.php');
    exit();
}
$labour = mysqli_fetch_assoc($result_labour);

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $job_description = mysqli_real_escape_string($db, trim($_POST['job_description']));
    $job_date = mysqli_real_escape_string($db, $_POST['job_date']);
    $public_id = $_SESSION['user_id'];

    if (!empty($job_description) && !empty($job_date)) {
        $query = "INSERT INTO bookings (public_id, labour_id, job_description, job_date) VALUES ($public_id, $labour_id, '$job_description', '$job_date')";
        if (mysqli_query($db, $query)) {
            $message = "<div class='alert alert-success'>Booking request submitted successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error submitting booking: " . mysqli_error($db) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Please fill in all fields.</div>";
    }
}
?>

<h2>Book Labour: <?php echo htmlspecialchars($labour['full_name']); ?></h2>
<p>Service: <?php echo htmlspecialchars($labour['service_offered']); ?> | City: <?php echo htmlspecialchars($labour['city']); ?></p>

<?php echo $message; ?>

<form action="book_labour.php?id=<?php echo $labour_id; ?>" method="post">
    <div class="form-group">
        <label for="job_description">Job Description:</label>
        <textarea class="form-control" id="job_description" name="job_description" rows="4" required></textarea>
    </div>
    <div class="form-group">
        <label for="job_date">Preferred Date:</label>
        <input type="date" class="form-control" id="job_date" name="job_date" required>
    </div>
    <button type="submit" class="btn btn-primary">Submit Booking</button>
    <a href="view_labour.php?id=<?php echo $labour_id; ?>" class="btn btn-secondary">Back</a>
</form>

<?php include('../includes/footer.php'); ?>