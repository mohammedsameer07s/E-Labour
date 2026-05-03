<?php include_once('db_connect.php'); // Ensure DB connection and session start ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Labour</title>
    <!-- Bootstrap 4 CSS CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <!-- Optional custom styles -->
    <link rel="stylesheet" href="/e-labour/css/style.css">
    <!-- Bootstrap Icons CDN (Optional, for icons) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* Simple style for profile images */
        .profile-img-list { max-width: 50px; max-height: 50px; margin-right: 10px; }
        .profile-img-detail { max-width: 150px; max-height: 150px; margin-bottom: 15px; }
        .profile-img-dash { max-width: 100px; max-height: 100px; margin-bottom: 10px; }
        body { padding-top: 56px; /* Adjust if using fixed navbar */ } /* Basic padding for fixed navbar */
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
      <?php
        $brand_url = '/e-labour/index.php';
        $brand_text = 'E-Labour';
        if (isset($_SESSION['user_role'])) {
            if ($_SESSION['user_role'] == 'public') {
                $brand_url = '/e-labour/public/dashboard.php';
            } elseif ($_SESSION['user_role'] == 'labour') {
                $brand_url = '/e-labour/labour/dashboard.php';
            } elseif ($_SESSION['user_role'] == 'admin') {
                $brand_url = '/e-labour/admin/dashboard.php';
                $brand_text = 'E-Labour Admin';
            }
        }
      ?>
      <a class="navbar-brand" href="<?php echo $brand_url; ?>"><?php echo $brand_text; ?></a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="#navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mr-auto">
          <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'public'): ?>
            <li class="nav-item"><a class="nav-link" href="/e-labour/index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="/e-labour/public/dashboard.php">Search Labour</a></li>
          <?php elseif (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'labour'): ?>
            <li class="nav-item"><a class="nav-link" href="/e-labour/index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="/e-labour/labour/dashboard.php">My Dashboard</a></li>
          <?php elseif (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="/e-labour/index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="/e-labour/admin/dashboard.php">Admin Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="/e-labour/admin/view_publics.php">View Publics</a></li>
            <li class="nav-item"><a class="nav-link" href="/e-labour/admin/view_labours.php">View Labours</a></li>
          <?php endif; ?>
        </ul>
        <ul class="navbar-nav">
          <?php if (isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><span class="navbar-text mr-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span></li>
            <li class="nav-item"><a class="nav-link" href="/e-labour/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="/e-labour/register_public.php"><i class="bi bi-person-plus"></i> Public Sign Up</a></li>
            <li class="nav-item"><a class="nav-link" href="/e-labour/register_labour.php"><i class="bi bi-briefcase"></i> Labour Sign Up</a></li>
            <li class="nav-item"><a class="nav-link" href="/e-labour/login.php"><i class="bi bi-box-arrow-in-right"></i> Login</a></li>
            <li class="nav-item"><a class="nav-link" href="/e-labour/admin/login.php"><i class="bi bi-gear"></i> Admin</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </nav>

    <div class="container mt-4"> <!-- Main content container -->