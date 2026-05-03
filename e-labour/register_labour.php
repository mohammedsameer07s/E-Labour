<?php
include('includes/header.php'); // Includes db_connect.php which defines UPLOAD_PATH
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = $_POST['password']; // Will be hashed below
    $full_name = mysqli_real_escape_string($db, $_POST['full_name']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $phone = mysqli_real_escape_string($db, $_POST['phone']);
    $service = mysqli_real_escape_string($db, $_POST['service_offered']);
    $address = mysqli_real_escape_string($db, $_POST['address']);
    $city = mysqli_real_escape_string($db, $_POST['city']);
    $profile_image_name = NULL; // Default to NULL

    // Validate password strength
    if (strlen($password) < 6) {
        $message = "<div class='alert alert-danger'>Password must be at least 6 characters long.</div>";
    } else {
        // Basic check if user exists
        $check_sql = "SELECT labour_id FROM labours WHERE username = '$username' OR email = '$email'";
        $check_result = mysqli_query($db, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            $message = "<div class='alert alert-danger'>Username or Email already exists!</div>";
        } else {
            // --- Image Upload Handling ---
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == UPLOAD_ERR_OK) {
                $file = $_FILES['profile_image'];
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
                $max_size = 2 * 1024 * 1024; // 2 MB

                // Validate Type
                if (!in_array($file['type'], $allowed_types)) {
                    $message .= "<div class='alert alert-danger'>Invalid file type. Only JPG, PNG, GIF allowed.</div>";
                }
                // Validate Size
                elseif ($file['size'] > $max_size) {
                     $message .= "<div class='alert alert-danger'>File is too large. Maximum size is 2MB.</div>";
                } else {
                    // Generate unique name
                    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $profile_image_name = uniqid('labour_') . '.' . $ext;
                    $target_file = UPLOAD_PATH . $profile_image_name;

                    // Check if upload dir exists and is writable (basic check)
                    if (!is_dir(UPLOAD_PATH) || !is_writable(UPLOAD_PATH)) {
                         $message .= "<div class='alert alert-danger'>Server error: Upload directory is not writable or does not exist.</div>";
                         $profile_image_name = NULL; // Prevent DB insert of filename if dir fails
                    }
                    // Move the file
                    elseif (move_uploaded_file($file['tmp_name'], $target_file)) {
                        // File uploaded successfully, $profile_image_name is set
                    } else {
                        $message .= "<div class='alert alert-danger'>Failed to upload profile image. Please try again.</div>";
                        $profile_image_name = NULL; // Reset on failure
                    }
                }
            } elseif (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] != UPLOAD_ERR_NO_FILE) {
                // Handle other upload errors
                 $message .= "<div class='alert alert-danger'>Error uploading file: Code " . $_FILES['profile_image']['error'] . "</div>";
            }
            // --- End Image Upload Handling ---


            // Proceed with DB insert only if there were no critical errors so far
            // (specifically, allow registration even if image upload failed, but don't store filename)
            if (!strpos($message, 'already exists') && !strpos($message, 'Upload directory')) { // Allow registration if only file content/move error occured
                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                
                // Insert user with hashed password
                $sql = "INSERT INTO labours (username, password, full_name, email, phone, service_offered, address, city, profile_image)
                        VALUES ('$username', '$hashed_password', '$full_name', '$email', '$phone', '$service', '$address', '$city', ";
                // Add the filename or NULL
                $sql .= ($profile_image_name !== NULL) ? "'$profile_image_name'" : "NULL";
                $sql .= ")";

                if (mysqli_query($db, $sql)) {
                    $message .= "<div class='alert alert-success'>Registration successful! You can now <a href='login.php'>login</a>.</div>";
                } else {
                    $message .= "<div class='alert alert-danger'>Database Error: " . mysqli_error($db) . "</div>";
                     // Optional: If DB insert fails, try to delete the uploaded file
                     if ($profile_image_name && file_exists(UPLOAD_PATH . $profile_image_name)) {
                         @unlink(UPLOAD_PATH . $profile_image_name);
                     }
                }
            }
        }
    }
}
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h2>Labour Registration</h2></div>
            <div class="card-body">
                <?php echo $message; ?>
                <!-- IMPORTANT: Add enctype for file uploads -->
                <form action="register_labour.php" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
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
                     <div class="form-group row">
                        <label for="service_offered" class="col-md-4 col-form-label text-md-right">Service:</label>
                        <div class="col-md-6">
                            <select class="form-control" id="service_offered" name="service_offered" required>
                                <option value="">Select Service</option>
                                <?php
                                $serviceOptions = ['electrician','plumbing','carpenter','painter','cleaner','maid','mechanic'];
                                foreach ($serviceOptions as $option) {
                                    $selected = (isset($service) && $service === $option) ? 'selected' : '';
                                    echo "<option value=\"$option\" $selected>" . ucfirst($option) . "</option>";
                                }
                                ?>
                            </select>
                            <div class="invalid-feedback">Please specify the service you offer.</div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="address" class="col-md-4 col-form-label text-md-right">Address (Optional):</label>
                        <div class="col-md-6">
                            <textarea class="form-control" id="address" name="address" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="city" class="col-md-4 col-form-label text-md-right">City:</label>
                        <div class="col-md-6">
                            <select class="form-control" id="city" name="city" required>
                                <option value="">Select City</option>
                                <option value="Bangalore">Bangalore</option>
                                <option value="Mysore">Mysore</option>
                                <option value="Mangalore">Mangalore</option>
                                <option value="Hubli-Dharwad">Hubli-Dharwad</option>
                                <option value="Belgaum">Belgaum</option>
                                <option value="Gulbarga">Gulbarga</option>
                                <option value="Davangere">Davangere</option>
                                <option value="Bellary">Bellary</option>
                                <option value="Bijapur">Bijapur</option>
                                <option value="Shimoga">Shimoga</option>
                                <option value="Tumkur">Tumkur</option>
                                <option value="Raichur">Raichur</option>
                                <option value="Bidar">Bidar</option>
                                <option value="Hospet">Hospet</option>
                                <option value="Gadag">Gadag</option>
                                <option value="Hassan">Hassan</option>
                                <option value="Bhadravati">Bhadravati</option>
                                <option value="Chitradurga">Chitradurga</option>
                                <option value="Udupi">Udupi</option>
                                <option value="Kolar">Kolar</option>
                                <option value="Mandya">Mandya</option>
                                <option value="Chikmagalur">Chikmagalur</option>
                                <option value="Bagalkot">Bagalkot</option>
                                <option value="Ranebennur">Ranebennur</option>
                                <option value="Sirsi">Sirsi</option>
                                <option value="Tiptur">Tiptur</option>
                                <option value="Chikkaballapur">Chikkaballapur</option>
                                <option value="Mudhol">Mudhol</option>
                                <option value="Ilkal">Ilkal</option>
                                <option value="Sindhnur">Sindhnur</option>
                                <option value="Manvi">Manvi</option>
                                <option value="Kosigi">Kosigi</option>
                                <option value="Sindgi">Sindgi</option>
                                <option value="Afzalpur">Afzalpur</option>
                                <option value="Shorapur">Shorapur</option>
                                <option value="Shahabad">Shahabad</option>
                                <option value="Wadi">Wadi</option>
                                <option value="Yadgir">Yadgir</option>
                                <option value="Sedam">Sedam</option>
                                <option value="Chincholi">Chincholi</option>
                            </select>
                            <div class="invalid-feedback">Please select a city.</div>
                        </div>
                    </div>
                        <div class="col-md-6">
                           <input type="file" class="form-control-file" id="profile_image" name="profile_image" accept="image/png, image/jpeg, image/gif">
                            <small id="fileHelp" class="form-text text-muted">Optional. Max 2MB. Allowed types: JPG, PNG, GIF.</small>
                            <!-- Making it required via HTML: add 'required' to input, remove 'Optional' text -->
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4">
                            <button type="submit" class="btn btn-success">Register as Labour</button>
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