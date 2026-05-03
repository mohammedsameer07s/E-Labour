<?php include('includes/header.php'); ?>

<div class="jumbotron text-center">
  <h1 class="display-4">Welcome to E-Labour!</h1>
  <p class="lead">Find skilled labour for your needs, or register as labour to offer your services.</p>
  <hr class="my-4">
    <?php if (!isset($_SESSION['user_id'])): ?>
     <p>Get started today!</p>
     <a href="register_public.php" class="btn btn-success btn-lg mr-2" role="button">Sign up as Public</a>
     <a href="register_labour.php" class="btn btn-success btn-lg" role="button">Sign up as Labour</a>
    <?php elseif ($_SESSION['user_role'] == 'public'): ?>
      <a href="/e-labour/public/dashboard.php" class="btn btn-primary btn-lg">Search for Labour Now</a>
    <?php elseif ($_SESSION['user_role'] == 'labour'): ?>
       <a href="/e-labour/labour/dashboard.php" class="btn btn-info btn-lg">Go to Your Dashboard</a>
    <?php endif; ?>
</div>

<div class="row">
    <div class="col-md-10 offset-md-1">
        <h2>Recently Registered Labourers</h2>
        <?php
        // Fetch recently registered labourers including image
        $query = "SELECT labour_id, full_name, service_offered, phone, profile_image FROM labours ORDER BY registration_date DESC LIMIT 5";
        $result = mysqli_query($db, $query);

        if (mysqli_num_rows($result) > 0) {
            echo "<ul class='list-group'>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<li class='list-group-item d-flex justify-content-between align-items-center'>";
                echo "<div>";
                // Display image or placeholder
                if (!empty($row['profile_image']) && file_exists(UPLOAD_PATH . $row['profile_image'])) {
                    echo "<img src='" . UPLOAD_URL . htmlspecialchars($row['profile_image']) . "' alt='" . htmlspecialchars($row['full_name']) . "' class='img-thumbnail rounded-circle profile-img-list'>";
                } else {
                    echo "<img src='/e-labour/images/placeholder.svg' alt='Default' class='img-thumbnail rounded-circle profile-img-list'>"; // Optional: Add a placeholder image
                }
                echo " <strong class='ml-2'>" . htmlspecialchars($row['full_name']) . "</strong>";
                echo " - Service: " . htmlspecialchars($row['service_offered']);
                echo " | Contact: " . htmlspecialchars($row['phone']);
                echo "</div>";
                 // Link to view full details if logged in as public
                 if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'public') {
                     echo "<a href='/e-labour/public/view_labour.php?id=" . $row['labour_id'] . "' class='btn btn-sm btn-info'>View Details</a>";
                 }
                echo "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p class='alert alert-info'>No labourers registered yet.</p>";
        }
        ?>
    </div>
</div>

<div class="row mt-4">
     <div class="col-md-10 offset-md-1">
         <h2>Available Services (Examples)</h2>
         <p>We connect you with professionals in various fields including:</p>
         <ul class="list-inline">
             <li class="list-inline-item"><span class="badge badge-secondary p-2">Plumbing</span></li>
             <li class="list-inline-item"><span class="badge badge-secondary p-2">Carpentry</span></li>
             <li class="list-inline-item"><span class="badge badge-secondary p-2">Electrician</span></li>
             <li class="list-inline-item"><span class="badge badge-secondary p-2">Painting</span></li>
             <li class="list-inline-item"><span class="badge badge-secondary p-2">Cleaning</span></li>
             <li class="list-inline-item"><span class="badge badge-secondary p-2">Gardening</span></li>
             <li class="list-inline-item"><span class="badge badge-secondary p-2">More...</span></li>
         </ul>
     </div>
</div>


<?php include('includes/footer.php'); ?>