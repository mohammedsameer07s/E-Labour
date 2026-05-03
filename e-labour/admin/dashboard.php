<?php
include('../includes/header.php'); // Includes session check via db_connect

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Get counts (optional)
$public_count_result = mysqli_query($db, "SELECT COUNT(*) as count FROM publics");
$public_count = mysqli_fetch_assoc($public_count_result)['count'];

$labour_count_result = mysqli_query($db, "SELECT COUNT(*) as count FROM labours");
$labour_count = mysqli_fetch_assoc($labour_count_result)['count'];

?>

<h2>Admin Dashboard</h2>
<p class="lead">Welcome, Admin <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

<div class="row">
    <div class="col-md-6">
        <div class="card text-white bg-info mb-3">
          <div class="card-header">Manage Public Users</div>
          <div class="card-body">
            <h5 class="card-title">Total Registered: <?php echo $public_count; ?></h5>
            <p class="card-text">View details or remove public user accounts.</p>
            <a href="view_publics.php" class="btn btn-light">View/Manage Publics <i class="bi bi-arrow-right-circle"></i></a>
          </div>
        </div>
    </div>
     <div class="col-md-6">
        <div class="card text-white bg-success mb-3">
          <div class="card-header">Manage Labourers</div>
          <div class="card-body">
             <h5 class="card-title">Total Registered: <?php echo $labour_count; ?></h5>
             <p class="card-text">View details or remove labourer accounts.</p>
             <a href="view_labours.php" class="btn btn-light">View/Manage Labours <i class="bi bi-arrow-right-circle"></i></a>
          </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>