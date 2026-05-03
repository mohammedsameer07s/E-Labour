<?php
include('includes/header.php');
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // --- Same PHP logic as before ---
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = $_POST['password']; // Will be hashed below
    $full_name = mysqli_real_escape_string($db, $_POST['full_name']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $phone = mysqli_real_escape_string($db, $_POST['phone']);

    // Validate password strength
    if (strlen($password) < 6) {
        $message = "<div class='alert alert-danger'>Password must be at least 6 characters long.</div>";
    } else {
        $check_sql = "SELECT public_id FROM publics WHERE username = '$username' OR email = '$email'";
        $check_result = mysqli_query($db, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            $message = "<div class='alert alert-danger'>Username or Email already exists!</div>";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            
            $sql = "INSERT INTO publics (username, password, full_name, email, phone) VALUES ('$username', '$hashed_password', '$full_name', '$email', '$phone')";
            if (mysqli_query($db, $sql)) {
                $message = "<div class='alert alert-success'>Registration successful! You can now <a href='login.php'>login</a>.</div>";
            } else {
                $message = "<div class='alert alert-danger'>Error: " . mysqli_error($db) . "</div>";
            }
        }
    }
}
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h2>Public User Registration</h2></div>
            <div class="card-body">
                <?php echo $message; ?>
                <form action="register_public.php" method="post" class="needs-validation" novalidate>
                    <div class="form-group row">
                        <label for="username" class="col-md-4 col-form-label text-md-right">Username:</label>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="username" name="username" required>
                            <div class="invalid-feedback">Please enter a username.</div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="pwd" class="col-md-4 col-form-label text-md-right">Password:</label>
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="password" class="form-control" id="pwd" name="password" required>
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                             <div class="invalid-feedback">Please enter a password.</div>
                        </div>
                    </div>
                     <div class="form-group row">
                        <label for="full_name" class="col-md-4 col-form-label text-md-right">Full Name:</label>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                             <div class="invalid-feedback">Please enter your full name.</div>
                        </div>
                    </div>
                     <div class="form-group row">
                        <label for="email" class="col-md-4 col-form-label text-md-right">Email:</label>
                        <div class="col-md-6">
                            <input type="email" class="form-control" id="email" name="email" required>
                             <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>
                    </div>
                     <div class="form-group row">
                        <label for="phone" class="col-md-4 col-form-label text-md-right">Phone:</label>
                        <div class="col-md-6">
                            <input type="tel" class="form-control" id="phone" name="phone" required pattern="[0-9]{10,15}">
                            <div class="invalid-feedback">Please enter a valid phone number (10-15 digits).</div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4">
                            <button type="submit" class="btn btn-primary">Register</button>
                             <a href="login.php" class="btn btn-link">Already registered? Login</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Basic Bootstrap validation script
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