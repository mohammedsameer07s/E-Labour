<?php
include('../includes/header.php');

// Check if user is logged in and is public
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'public') {
    header("Location: /e-labour/login.php");
    exit();
}

$search_term = '';
$city = '';
$results = [];
$search_message = '';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['service']) && isset($_GET['city'])) {
    $search_term = mysqli_real_escape_string($db, trim($_GET['service'])); // Trim whitespace
    $city = mysqli_real_escape_string($db, trim($_GET['city']));
    if (!empty($search_term) && !empty($city)) {
        // Use exact match for service selection
        $query = "SELECT labour_id, full_name, service_offered, phone, email, address, city, profile_image
                  FROM labours
                  WHERE service_offered = '$search_term' AND city = '$city'
                  ORDER BY full_name ASC";
        $result = mysqli_query($db, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $results[] = $row;
            }
        } else {
            $search_message = "<div class='alert alert-warning'>No labourers found offering ".htmlspecialchars($search_term)." in ".htmlspecialchars($city).".</div>";
        }
    } else {
         $search_message = "<div class='alert alert-info'>Please enter a service and select a city to search for.</div>";
    }
}
?>

<h2>Search for Labour by Service and City</h2>
<p>Enter the type of service you are looking for and select a city (e.g., Plumbing in Bangalore).</p>

<form action="dashboard.php" method="get" class="form-inline mb-4">
  <div class="form-group mr-2">
    <label for="service" class="sr-only">Service:</label> <!-- Screen reader only label -->
    <select class="form-control" id="service" name="service" required>
        <option value="">Select Service</option>
        <?php
        $serviceOptions = ['plumbing','electrician','carpenter','painter','cleaner','maid','mechanic'];
        foreach ($serviceOptions as $option) {
            $selected = ($search_term === $option) ? 'selected' : '';
            echo "<option value=\"$option\" $selected>" . ucfirst($option) . "</option>";
        }
        ?>
    </select>
  </div>
  <div class="form-group mr-2">
    <label for="city" class="sr-only">City:</label>
    <select class="form-control" id="city" name="city" required>
        <option value="">Select City</option>
        <option value="Bangalore" <?php if($city == 'Bangalore') echo 'selected'; ?>>Bangalore</option>
        <option value="Mysore" <?php if($city == 'Mysore') echo 'selected'; ?>>Mysore</option>
        <option value="Mangalore" <?php if($city == 'Mangalore') echo 'selected'; ?>>Mangalore</option>
        <option value="Hubli-Dharwad" <?php if($city == 'Hubli-Dharwad') echo 'selected'; ?>>Hubli-Dharwad</option>
        <option value="Belgaum" <?php if($city == 'Belgaum') echo 'selected'; ?>>Belgaum</option>
        <option value="Gulbarga" <?php if($city == 'Gulbarga') echo 'selected'; ?>>Gulbarga</option>
        <option value="Davangere" <?php if($city == 'Davangere') echo 'selected'; ?>>Davangere</option>
        <option value="Bellary" <?php if($city == 'Bellary') echo 'selected'; ?>>Bellary</option>
        <option value="Bijapur" <?php if($city == 'Bijapur') echo 'selected'; ?>>Bijapur</option>
        <option value="Shimoga" <?php if($city == 'Shimoga') echo 'selected'; ?>>Shimoga</option>
        <option value="Tumkur" <?php if($city == 'Tumkur') echo 'selected'; ?>>Tumkur</option>
        <option value="Raichur" <?php if($city == 'Raichur') echo 'selected'; ?>>Raichur</option>
        <option value="Bidar" <?php if($city == 'Bidar') echo 'selected'; ?>>Bidar</option>
        <option value="Hospet" <?php if($city == 'Hospet') echo 'selected'; ?>>Hospet</option>
        <option value="Gadag" <?php if($city == 'Gadag') echo 'selected'; ?>>Gadag</option>
        <option value="Hassan" <?php if($city == 'Hassan') echo 'selected'; ?>>Hassan</option>
        <option value="Bhadravati" <?php if($city == 'Bhadravati') echo 'selected'; ?>>Bhadravati</option>
        <option value="Chitradurga" <?php if($city == 'Chitradurga') echo 'selected'; ?>>Chitradurga</option>
        <option value="Udupi" <?php if($city == 'Udupi') echo 'selected'; ?>>Udupi</option>
        <option value="Kolar" <?php if($city == 'Kolar') echo 'selected'; ?>>Kolar</option>
        <option value="Mandya" <?php if($city == 'Mandya') echo 'selected'; ?>>Mandya</option>
        <option value="Chikmagalur" <?php if($city == 'Chikmagalur') echo 'selected'; ?>>Chikmagalur</option>
        <option value="Bagalkot" <?php if($city == 'Bagalkot') echo 'selected'; ?>>Bagalkot</option>
        <option value="Ranebennur" <?php if($city == 'Ranebennur') echo 'selected'; ?>>Ranebennur</option>
        <option value="Sirsi" <?php if($city == 'Sirsi') echo 'selected'; ?>>Sirsi</option>
        <option value="Tiptur" <?php if($city == 'Tiptur') echo 'selected'; ?>>Tiptur</option>
        <option value="Chikkaballapur" <?php if($city == 'Chikkaballapur') echo 'selected'; ?>>Chikkaballapur</option>
        <option value="Mudhol" <?php if($city == 'Mudhol') echo 'selected'; ?>>Mudhol</option>
        <option value="Ilkal" <?php if($city == 'Ilkal') echo 'selected'; ?>>Ilkal</option>
        <option value="Sindhnur" <?php if($city == 'Sindhnur') echo 'selected'; ?>>Sindhnur</option>
        <option value="Manvi" <?php if($city == 'Manvi') echo 'selected'; ?>>Manvi</option>
        <option value="Kosigi" <?php if($city == 'Kosigi') echo 'selected'; ?>>Kosigi</option>
        <option value="Sindgi" <?php if($city == 'Sindgi') echo 'selected'; ?>>Sindgi</option>
        <option value="Afzalpur" <?php if($city == 'Afzalpur') echo 'selected'; ?>>Afzalpur</option>
        <option value="Shorapur" <?php if($city == 'Shorapur') echo 'selected'; ?>>Shorapur</option>
        <option value="Shahabad" <?php if($city == 'Shahabad') echo 'selected'; ?>>Shahabad</option>
        <option value="Wadi" <?php if($city == 'Wadi') echo 'selected'; ?>>Wadi</option>
        <option value="Yadgir" <?php if($city == 'Yadgir') echo 'selected'; ?>>Yadgir</option>
        <option value="Sedam" <?php if($city == 'Sedam') echo 'selected'; ?>>Sedam</option>
        <option value="Chincholi" <?php if($city == 'Chincholi') echo 'selected'; ?>>Chincholi</option>
    </select>
  </div>
  <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
</form>

<?php echo $search_message; ?>

<?php if (!empty($results)): ?>
    <h3>Search Results for "<?php echo htmlspecialchars($search_term); ?>" in <?php echo htmlspecialchars($city); ?></h3>
    <div class="list-group">
        <?php foreach ($results as $labour): ?>
            <div class="list-group-item list-group-item-action">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1">
                         <?php
                            // Display image or placeholder
                            if (!empty($labour['profile_image']) && file_exists(UPLOAD_PATH . $labour['profile_image'])) {
                                echo "<img src='" . UPLOAD_URL . htmlspecialchars($labour['profile_image']) . "' alt='" . htmlspecialchars($labour['full_name']) . "' class='img-thumbnail rounded-circle profile-img-list'>";
                            } else {
                                 echo "<img src='/e-labour/images/placeholder.svg' alt='Default' class='img-thumbnail rounded-circle profile-img-list'>"; // Placeholder
                            }
                         ?>
                        <span class="ml-2"><?php echo htmlspecialchars($labour['full_name']); ?></span>
                    </h5>
                    <a href="view_labour.php?id=<?php echo $labour['labour_id']; ?>" class="btn btn-info btn-sm">View Details & Feedback</a>
                </div>
                <p class="mb-1">
                    <strong>Service:</strong> <?php echo htmlspecialchars($labour['service_offered']); ?><br>
                    <strong>City:</strong> <?php echo htmlspecialchars($labour['city']); ?><br>
                    <strong>Phone:</strong> <?php echo htmlspecialchars($labour['phone']); ?><br>
                    <strong>Email:</strong> <?php echo htmlspecialchars($labour['email']); ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
<?php elseif ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['service']) && !empty($search_term) && empty($search_message)): ?>
    <!-- Show only if a search was performed but yielded no results (covered by $search_message now) -->
<?php endif; ?>

<?php
// Fetch Job History for Public
$public_id = $_SESSION['user_id'];
$query_bookings = "SELECT b.booking_id, b.job_description, b.job_date, b.status, b.created_at, l.full_name as labour_name, l.service_offered
                   FROM bookings b
                   JOIN labours l ON b.labour_id = l.labour_id
                   WHERE b.public_id = $public_id
                   ORDER BY b.created_at DESC";
$result_bookings = mysqli_query($db, $query_bookings);
$bookings = [];
if ($result_bookings) {
    while($row = mysqli_fetch_assoc($result_bookings)) {
        $bookings[] = $row;
    }
}
?>

<?php if (!empty($bookings)): ?>
    <h3>Your Job History</h3>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Labour</th>
                    <th>Service</th>
                    <th>Job Description</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking['labour_name']); ?></td>
                        <td><?php echo htmlspecialchars($booking['service_offered']); ?></td>
                        <td><?php echo htmlspecialchars($booking['job_description']); ?></td>
                        <td><?php echo htmlspecialchars($booking['job_date']); ?></td>
                        <td><?php echo htmlspecialchars($booking['status']); ?></td>
                        <td>
                            <?php if ($booking['status'] == 'completed'): ?>
                                <a href="submit_review.php?booking_id=<?php echo $booking['booking_id']; ?>" class="btn btn-sm btn-success">Submit Review</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include('../includes/footer.php'); ?>