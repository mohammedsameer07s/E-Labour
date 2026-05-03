<?php
include('../includes/header.php');

// Check if user is logged in and is labour
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'labour') {
    header("Location: /e-labour/login.php");
    exit();
}

$labour_id = $_SESSION['user_id'];

// Fetch Labour's Own Details including image
$query_labour = "SELECT full_name, email, phone, service_offered, address, registration_date, profile_image
                 FROM labours
                 WHERE labour_id = $labour_id";
$result_labour = mysqli_query($db, $query_labour);

if (!$result_labour || mysqli_num_rows($result_labour) == 0) {
     // Handle error - labour not found? Should not happen if logged in.
     echo "<div class='alert alert-danger'>Error retrieving your profile.</div>";
     include('../includes/footer.php');
     exit();
}
$labour = mysqli_fetch_assoc($result_labour);

// Fetch Feedback Received by this Labour
$query_feedback = "SELECT jr.rating, jr.comment, jr.review_date, p.full_name as public_name
                   FROM job_reviews jr
                   JOIN publics p ON jr.reviewer_id = p.public_id
                   WHERE jr.reviewee_id = $labour_id
                   ORDER BY jr.review_date DESC";
$result_feedback = mysqli_query($db, $query_feedback);
$feedbacks = [];
if ($result_feedback) {
    while($row = mysqli_fetch_assoc($result_feedback)) {
        $feedbacks[] = $row;
    }
}

// Fetch Bookings for this Labour
$query_bookings = "SELECT b.booking_id, b.job_description, b.job_date, b.status, b.created_at, p.full_name as public_name, p.phone as public_phone
                   FROM bookings b
                   JOIN publics p ON b.public_id = p.public_id
                   WHERE b.labour_id = $labour_id
                   ORDER BY b.created_at DESC";
$result_bookings = mysqli_query($db, $query_bookings);
$bookings = [];
if ($result_bookings) {
    while($row = mysqli_fetch_assoc($result_bookings)) {
        $bookings[] = $row;
    }
}

?>

<h2>Labour Dashboard</h2>
<p>Welcome, <?php echo htmlspecialchars($labour['full_name']); ?>!</p>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
          <div class="card-header">Your Profile Information</div>
           <div class="card-body text-center">
               <?php
                    // Display image or placeholder
                    if (!empty($labour['profile_image']) && file_exists(UPLOAD_PATH . $labour['profile_image'])) {
                        echo "<img src='" . UPLOAD_URL . htmlspecialchars($labour['profile_image']) . "' alt='" . htmlspecialchars($labour['full_name']) . "' class='img-thumbnail rounded-circle profile-img-dash mb-3'>";
                    } else {
                         echo "<img src='/e-labour/images/placeholder.svg' alt='Default Profile Image' class='img-thumbnail rounded-circle profile-img-dash mb-3'>"; // Placeholder
                    }
               ?>
               <h5><?php echo htmlspecialchars($labour['full_name']); ?></h5>
               <p class="text-muted"><?php echo htmlspecialchars($labour['service_offered']); ?></p>
               <ul class="list-unstyled text-left">
                    <li><strong><i class="bi bi-person"></i> Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></li>
                    <li><strong><i class="bi bi-envelope"></i> Email:</strong> <?php echo htmlspecialchars($labour['email']); ?></li>
                    <li><strong><i class="bi bi-telephone"></i> Phone:</strong> <?php echo htmlspecialchars($labour['phone']); ?></li>
                    <?php if (!empty($labour['address'])): ?>
                        <li><strong><i class="bi bi-geo-alt"></i> Address:</strong> <?php echo nl2br(htmlspecialchars($labour['address'])); ?></li>
                    <?php endif; ?>
                     <li><strong><i class="bi bi-calendar-check"></i> Registered On:</strong> <?php echo date("Y-m-d", strtotime($labour['registration_date'])); ?></li>
               </ul>

              <!-- Add Edit Profile link/button here if desired -->
              <!-- <a href="edit_profile.php" class="btn btn-secondary btn-sm">Edit Profile</a> -->
          </div>
        </div>
    </div>

     <div class="col-md-6">
        <h3>Feedback Received</h3>
        <?php if (!empty($feedbacks)): ?>
            <div class="list-group">
                <?php foreach ($feedbacks as $fb): ?>
                     <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                             <h5 class="mb-1">Rating: <?php echo $fb['rating']; ?>/5</h5>
                            <small><?php echo date("M d, Y", strtotime($fb['review_date'])); ?></small>
                        </div>
                        <p class="mb-1"><?php echo nl2br(htmlspecialchars($fb['comment'])); ?></p>
                        <small>By: <?php echo htmlspecialchars($fb['public_name']); ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="alert alert-info">You have not received any feedback yet.</p>
        <?php endif; ?>
    </div>
</div>

<h3>Booking Requests</h3>
<?php
$pending_bookings = array_filter($bookings, function($b) { return $b['status'] == 'pending'; });
if (!empty($pending_bookings)): ?>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Phone</th>
                    <th>Job Description</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pending_bookings as $booking): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking['public_name']); ?></td>
                        <td><?php echo htmlspecialchars($booking['public_phone']); ?></td>
                        <td><?php echo htmlspecialchars($booking['job_description']); ?></td>
                        <td><?php echo htmlspecialchars($booking['job_date']); ?></td>
                        <td>
                            <a href="update_booking.php?booking_id=<?php echo $booking['booking_id']; ?>&action=accept" class="btn btn-sm btn-success">Accept</a>
                            <a href="update_booking.php?booking_id=<?php echo $booking['booking_id']; ?>&action=reject" class="btn btn-sm btn-danger">Reject</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p class="alert alert-info">No pending booking requests.</p>
<?php endif; ?>

<h3>Job History</h3>
<?php if (!empty($bookings)): ?>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Job Description</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking['public_name']); ?></td>
                        <td><?php echo htmlspecialchars($booking['job_description']); ?></td>
                        <td><?php echo htmlspecialchars($booking['job_date']); ?></td>
                        <td><?php echo htmlspecialchars($booking['status']); ?></td>
                        <td>
                            <?php if ($booking['status'] == 'accepted'): ?>
                                <a href="update_booking.php?booking_id=<?php echo $booking['booking_id']; ?>&action=start" class="btn btn-sm btn-primary">Start Job</a>
                            <?php elseif ($booking['status'] == 'in_progress'): ?>
                                <a href="update_booking.php?booking_id=<?php echo $booking['booking_id']; ?>&action=complete" class="btn btn-sm btn-success">Mark Complete</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <p class="alert alert-info">No job history yet.</p>
<?php endif; ?>

<?php include('../includes/footer.php'); ?>