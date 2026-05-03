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

// Fetch all public users
$query = "SELECT public_id, username, full_name, email, phone, registration_date FROM publics ORDER BY registration_date DESC";
$result = mysqli_query($db, $query);
$publics = [];
if ($result) {
     while($row = mysqli_fetch_assoc($result)) {
        $publics[] = $row;
    }
}
?>

<h2>View Registered Public Users</h2>
<a href="dashboard.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left-circle"></i> Back to Admin Dashboard</a>

<?php echo $message; // Display delete messages ?>

<div class="card">
    <div class="card-header">Public User List</div>
    <div class="card-body">
        <?php if (!empty($publics)): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Registered On</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($publics as $public): ?>
                            <tr>
                                <td><?php echo $public['public_id']; ?></td>
                                <td><?php echo htmlspecialchars($public['username']); ?></td>
                                <td><?php echo htmlspecialchars($public['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($public['email']); ?></td>
                                <td><?php echo htmlspecialchars($public['phone']); ?></td>
                                <td><?php echo date("Y-m-d H:i", strtotime($public['registration_date'])); ?></td>
                                <td>
                                    <a href="delete_user.php?type=public&id=<?php echo $public['public_id']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete this public user? This action cannot be undone.');">
                                       <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="alert alert-info">No public users registered yet.</p>
        <?php endif; ?>
    </div>
</div>


<?php include('../includes/footer.php'); ?>