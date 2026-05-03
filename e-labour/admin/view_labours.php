<?php
include('../includes/header.php'); // Includes session check via db_connect

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle deletion message
$message = '';
if (isset($_SESSION['delete_message'])) {
    $message = $_SESSION['delete_message'];
    unset($_SESSION['delete_message']);
}

// Fetch all labour users including image
$query = "SELECT labour_id, username, full_name, email, phone, service_offered, city, registration_date, profile_image FROM labours ORDER BY registration_date DESC";
$result = mysqli_query($db, $query);
$labours = [];
if ($result) {
     while($row = mysqli_fetch_assoc($result)) {
        $labours[] = $row;
    }
}
?>

<h2>View Registered Labourers</h2>
<a href="dashboard.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left-circle"></i> Back to Admin Dashboard</a>

<?php echo $message; // Display delete messages ?>

<div class="card">
    <div class="card-header">Labourer List</div>
     <div class="card-body">
        <?php if (!empty($labours)): ?>
             <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Username</th>
                            <th>Full Name</th>
                             <th>Service</th>
                             <th>City</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Registered On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($labours as $labour): ?>
                            <tr>
                                <td><?php echo $labour['labour_id']; ?></td>
                                <td>
                                    <?php
                                        if (!empty($labour['profile_image']) && file_exists(UPLOAD_PATH . $labour['profile_image'])) {
                                            echo "<img src='" . UPLOAD_URL . htmlspecialchars($labour['profile_image']) . "' alt='" . htmlspecialchars($labour['full_name']) . "' class='img-thumbnail profile-img-list'>";
                                        } else {
                                             echo "<img src='/e-labour/images/placeholder.svg' alt='Default' class='img-thumbnail profile-img-list'>";
                                        }
                                     ?>
                                </td>
                                <td><?php echo htmlspecialchars($labour['username']); ?></td>
                                <td><?php echo htmlspecialchars($labour['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($labour['service_offered']); ?></td>
                                <td><?php echo htmlspecialchars($labour['city']); ?></td>
                                <td><?php echo htmlspecialchars($labour['email']); ?></td>
                                <td><?php echo htmlspecialchars($labour['phone']); ?></td>
                                <td><?php echo date("Y-m-d H:i", strtotime($labour['registration_date'])); ?></td>
                                <td>
                                    <a href="delete_user.php?type=labour&id=<?php echo $labour['labour_id']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete this labourer? This action cannot be undone.');">
                                       <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="alert alert-info">No labourers registered yet.</p>
        <?php endif; ?>
    </div>
</div>


<?php include('../includes/footer.php'); ?>