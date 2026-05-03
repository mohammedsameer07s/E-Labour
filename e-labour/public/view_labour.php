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

// Fetch Labour Details including image
$query_labour = "SELECT full_name, email, phone, service_offered, address, city, profile_image FROM labours WHERE labour_id = $labour_id";
$result_labour = mysqli_query($db, $query_labour);

if (mysqli_num_rows($result_labour) != 1) {
    echo "<div class='alert alert-danger'>Labour not found.</div>";
    include('../includes/footer.php');
    exit();
}
$labour = mysqli_fetch_assoc($result_labour);

// Fetch Feedback for this Labour from both job_reviews and feedback tables
$query_feedback = "SELECT jr.rating, jr.comment, jr.review_date AS created_at, p.full_name as public_name
                   FROM job_reviews jr
                   JOIN publics p ON jr.reviewer_id = p.public_id
                   WHERE jr.reviewee_id = $labour_id
                   UNION ALL
                   SELECT f.rating, f.comment, f.feedback_date AS created_at, p.full_name as public_name
                   FROM feedback f
                   JOIN publics p ON f.public_id = p.public_id
                   WHERE f.labour_id = $labour_id
                   ORDER BY created_at DESC";
$result_feedback = mysqli_query($db, $query_feedback);
$feedbacks = [];
if ($result_feedback) {
    while($row = mysqli_fetch_assoc($result_feedback)) {
        $feedbacks[] = $row;
    }
}

?>
<div class="row">
    <div class="col-md-8">
        <h2>Labour Details: <?php echo htmlspecialchars($labour['full_name']); ?></h2>

        <div class="card mb-4">
            <div class="card-header">Contact Information & Service</div>
             <div class="card-body">
                 <div class="row">
                     <div class="col-md-4 text-center">
                        <?php
                        // Display image or placeholder
                        if (!empty($labour['profile_image']) && file_exists(UPLOAD_PATH . $labour['profile_image'])) {
                            echo "<img src='" . UPLOAD_URL . htmlspecialchars($labour['profile_image']) . "' alt='" . htmlspecialchars($labour['full_name']) . "' class='img-thumbnail rounded profile-img-detail'>";
                        } else {
                             echo "<img src='/e-labour/images/placeholder.svg' alt='Default Profile Image' class='img-thumbnail rounded profile-img-detail'>"; // Placeholder
                        }
                        ?>
                     </div>
                     <div class="col-md-8">
                        <p><strong>Service Offered:</strong> <?php echo htmlspecialchars($labour['service_offered']); ?></p>
                        <p><strong>City:</strong> <?php echo htmlspecialchars($labour['city']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($labour['phone']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($labour['email']); ?></p>
                        <?php if (!empty($labour['address'])): ?>
                          <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($labour['address'])); ?></p>
                        <?php endif; ?>
                        <a href="book_labour.php?id=<?php echo $labour_id; ?>" class="btn btn-primary">Book Now</a>
                     </div>
                 </div>
             </div>
        </div>

        <h3>Submit Feedback</h3>
        <?php
        // Display feedback message if redirected here after submission
        if (isset($_SESSION['feedback_message'])) {
            echo $_SESSION['feedback_message'];
            unset($_SESSION['feedback_message']); // Clear message after displaying
        }
        ?>
        <form action="feedback_handler.php" method="post" class="needs-validation" novalidate>
            <input type="hidden" name="labour_id" value="<?php echo $labour_id; ?>">
            <input type="hidden" name="public_id" value="<?php echo $_SESSION['user_id']; ?>">

            <div class="form-group">
                <label for="rating">Rating:</label>
                <div class="star-rating" aria-label="Star rating">
                    <input type="radio" id="fb_star5" name="rating" value="5" required>
                    <label for="fb_star5" title="5 stars">★</label>
                    <input type="radio" id="fb_star4" name="rating" value="4">
                    <label for="fb_star4" title="4 stars">★</label>
                    <input type="radio" id="fb_star3" name="rating" value="3">
                    <label for="fb_star3" title="3 stars">★</label>
                    <input type="radio" id="fb_star2" name="rating" value="2">
                    <label for="fb_star2" title="2 stars">★</label>
                    <input type="radio" id="fb_star1" name="rating" value="1">
                    <label for="fb_star1" title="1 star">★</label>
                </div>
                 <div class="invalid-feedback">Please select a rating.</div>
            </div>
            <div class="form-group">
                <label for="comment">Comment:</label>
                <textarea class="form-control" id="comment" name="comment" rows="4" required></textarea>
                 <div class="invalid-feedback">Please provide a comment.</div>
            </div>
            <button type="submit" class="btn btn-success">Submit Feedback</button>
            <a href="dashboard.php" class="btn btn-secondary">Back to Search</a>
        </form>
    </div>

    <div class="col-md-4">
        <h3>Feedback History</h3>
        <?php if (!empty($feedbacks)): ?>
            <div class="list-group">
                <?php foreach ($feedbacks as $fb): ?>
                    <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div class="star-display" aria-label="Rating">
                                <?php echo str_repeat('★', max(0, min(5, intval($fb['rating'])))); ?>
                                <?php echo str_repeat('<span class="star-empty">★</span>', 5 - max(0, min(5, intval($fb['rating'])))); ?>
                            </div>
                            <small><?php echo date("M d, Y", strtotime($fb['created_at'])); ?></small>
                        </div>
                        <p class="mb-1"><?php echo nl2br(htmlspecialchars($fb['comment'])); ?></p>
                        <small>By: <?php echo htmlspecialchars($fb['public_name']); ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="alert alert-info">No feedback submitted for this labourer yet.</p>
        <?php endif; ?>
    </div>
</div>

<script>
// Basic Bootstrap validation script for feedback form
(function() {
  'use strict';
  window.addEventListener('load', function() {
    var forms = document.getElementsByClassName('needs-validation');
    var validation = Array.prototype.filter.call(forms, function(form) {
      form.addEventListener('submit', function(event) {
        if (form.checkValidity() === false) {
          event.preventDefault();
          event.stopPropagation();
        }
        form.classList.add('was-validated');
      }, false);
    });
  }, false);
})();
</script>


<?php include('../includes/footer.php'); ?>