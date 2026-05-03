<?php
include('../includes/header.php');

// Check if user is logged in and is public
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'public') {
    header("Location: /e-labour/login.php");
    exit();
}

// Get Booking ID from URL
if (!isset($_GET['booking_id']) || !is_numeric($_GET['booking_id'])) {
     echo "<div class='alert alert-danger'>Invalid Booking ID specified.</div>";
     include('../includes/footer.php');
     exit();
}
$booking_id = intval($_GET['booking_id']);

// Verify the booking belongs to the user and is completed
$query_booking = "SELECT b.booking_id, b.public_id, b.labour_id, b.status, l.full_name as labour_name
                  FROM bookings b
                  JOIN labours l ON b.labour_id = l.labour_id
                  WHERE b.booking_id = $booking_id AND b.public_id = {$_SESSION['user_id']} AND b.status = 'completed'";
$result_booking = mysqli_query($db, $query_booking);

if (mysqli_num_rows($result_booking) != 1) {
    echo "<div class='alert alert-danger'>Booking not found or not eligible for review.</div>";
    include('../includes/footer.php');
    exit();
}
$booking = mysqli_fetch_assoc($result_booking);

// Check if review already exists
$query_review = "SELECT review_id FROM job_reviews WHERE booking_id = $booking_id";
$result_review = mysqli_query($db, $query_review);
if (mysqli_num_rows($result_review) > 0) {
    echo "<div class='alert alert-info'>You have already submitted a review for this job.</div>";
    include('../includes/footer.php');
    exit();
}

$message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rating = intval($_POST['rating']);
    $comment = mysqli_real_escape_string($db, trim($_POST['comment']));

    if ($rating >= 1 && $rating <= 5 && !empty($comment)) {
        $query = "INSERT INTO job_reviews (booking_id, reviewer_id, reviewee_id, rating, comment) VALUES ($booking_id, {$_SESSION['user_id']}, {$booking['labour_id']}, $rating, '$comment')";
        if (mysqli_query($db, $query)) {
            $message = "<div class='alert alert-success'>Review submitted successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error submitting review: " . mysqli_error($db) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Please provide a valid rating and comment.</div>";
    }
}
?>

<h2>Submit Review for Job with <?php echo htmlspecialchars($booking['labour_name']); ?></h2>

<?php echo $message; ?>

<form action="submit_review.php?booking_id=<?php echo $booking_id; ?>" method="post">
    <div class="form-group">
        <label for="rating">Rating:</label>
        <div class="star-rating" aria-label="Star rating">
            <input type="radio" id="star5" name="rating" value="5" required>
            <label for="star5" title="5 stars">★</label>
            <input type="radio" id="star4" name="rating" value="4">
            <label for="star4" title="4 stars">★</label>
            <input type="radio" id="star3" name="rating" value="3">
            <label for="star3" title="3 stars">★</label>
            <input type="radio" id="star2" name="rating" value="2">
            <label for="star2" title="2 stars">★</label>
            <input type="radio" id="star1" name="rating" value="1">
            <label for="star1" title="1 star">★</label>
        </div>
    </div>
    <div class="form-group">
        <label for="comment">Comment:</label>
        <textarea class="form-control" id="comment" name="comment" rows="4" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Submit Review</button>
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</form>

<?php include('../includes/footer.php'); ?>