<?php
include('includes/header.php'); // Will start session
$error = '';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] == 'public') {
        header("Location: /e-labour/public/dashboard.php"); exit;
    } elseif ($_SESSION['user_role'] == 'labour') {
         header("Location: /e-labour/labour/dashboard.php"); exit;
    } elseif ($_SESSION['user_role'] == 'admin') {
         header("Location: /e-labour/admin/dashboard.php"); exit;
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = $_POST['password'];

    // Check Publics
    $sql_public = "SELECT public_id, username, password FROM publics WHERE username = '$username'";
    $result_public = mysqli_query($db, $sql_public);

    // Check Labours
    $sql_labour = "SELECT labour_id, username, password FROM labours WHERE username = '$username'";
    $result_labour = mysqli_query($db, $sql_labour);

    if (mysqli_num_rows($result_public) == 1) {
        $user = mysqli_fetch_assoc($result_public);
        // Try hashed password first (for newly registered users)
        $password_match = password_verify($password, $user['password']);
        
        // Fallback to plain-text comparison (for existing users - migration)
        if (!$password_match && $user['password'] === $password) {
            $password_match = true;
            // Upgrade to hashed password
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            mysqli_query($db, "UPDATE publics SET password = '$hashed' WHERE public_id = {$user['public_id']}");
        }
        
        if ($password_match) {
            $_SESSION['user_id'] = $user['public_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = 'public';
            header("Location: /e-labour/index.php");
            exit();
        } else {
            $error = "<div class='alert alert-danger'>Invalid username or password. Please try again.</div>";
        }
    } elseif (mysqli_num_rows($result_labour) == 1) {
        $user = mysqli_fetch_assoc($result_labour);
        // Try hashed password first (for newly registered users)
        $password_match = password_verify($password, $user['password']);
        
        // Fallback to plain-text comparison (for existing users - migration)
        if (!$password_match && $user['password'] === $password) {
            $password_match = true;
            // Upgrade to hashed password
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            mysqli_query($db, "UPDATE labours SET password = '$hashed' WHERE labour_id = {$user['labour_id']}");
        }
        
        if ($password_match) {
            $_SESSION['user_id'] = $user['labour_id'];
             $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = 'labour';
            header("Location: /e-labour/labour/dashboard.php");
            exit();
        } else {
            $error = "<div class='alert alert-danger'>Invalid username or password. Please try again.</div>";
        }
    } else {
        $error = "<div class='alert alert-danger'>Invalid username or password. Please try again.</div>";
    }
}
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
             <div class="card-header"><h2>Login</h2></div>
             <div class="card-body">
                <?php echo $error; ?>
                <form action="login.php" method="post">
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="pwd">Password:</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="pwd" name="password" required>
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                </form>
                 <hr>
                 <div class="text-center">
                     <p>Don't have an account?</p>
                     <a href="register_public.php" class="btn btn-secondary btn-sm">Sign up as Public</a>
                     <a href="register_labour.php" class="btn btn-success btn-sm">Sign up as Labour</a>
                     <!-- <p class="mt-3"><a href="admin/login.php">Admin Login</a></p> -->
                 </div>
             </div>
        </div>
    </div>
</div>

<script>
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('pwd');
    const icon = this.querySelector('i');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
});
</script>

<?php include('includes/footer.php'); ?>