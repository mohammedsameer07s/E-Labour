<?php
// Admin has a separate login, place db connect here or include header without nav
include('../includes/db_connect.php');
$error = '';

// Redirect if already logged in as admin
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
    header("Location: dashboard.php");
    exit;
}
// Redirect if logged in as other user type
elseif (isset($_SESSION['user_id'])) {
     header("Location: /e-labour/index.php"); // Or appropriate dashboard
    exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($db, $_POST['username']);
    $password = $_POST['password'];

    // Check in Admins table
    $sql = "SELECT admin_id, username, password FROM admins WHERE username = '$username'";
    $result = mysqli_query($db, $sql);

    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        // Try hashed password first (for newly registered admins)
        $password_match = password_verify($password, $admin['password']);
        
        // Fallback to plain-text comparison (for existing admins - migration)
        if (!$password_match && $admin['password'] === $password) {
            $password_match = true;
            // Upgrade to hashed password
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            mysqli_query($db, "UPDATE admins SET password = '$hashed' WHERE admin_id = {$admin['admin_id']}");
        }
        
        if ($password_match) {
            $_SESSION['user_id'] = $admin['admin_id']; // Use admin_id
            $_SESSION['username'] = $admin['username'];
            $_SESSION['user_role'] = 'admin';
            header("Location: dashboard.php"); // Redirect to admin dashboard
            exit();
        } else {
            $error = "Invalid Admin username or password.";
        }
    } else {
        $error = "Invalid Admin username or password.";
    }
}

// Simple header for login page using CDN
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - E-Labour</title>
    <!-- Bootstrap 4 CSS CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            transition: all 0.3s ease;
        }

        /* ===== PAGE SETUP ===== */
        
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        body {
            animation: fadeIn 0.8s ease;
            background: linear-gradient(135deg, #f5f9ff 0%, #e8f4ff 50%, #f0e8ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ===== ANIMATED BACKGROUND ELEMENTS ===== */

        body::before {
            content: '';
            position: fixed;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            top: -100px;
            left: -100px;
            animation: float 8s ease-in-out infinite;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(40, 167, 69, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
            animation: float 10s ease-in-out infinite reverse;
            z-index: 0;
        }

        /* ===== KEYFRAME ANIMATIONS ===== */

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(40px);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(60px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes bounceIcon {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        @keyframes shake {
            0%, 100% {
                transform: translateX(0);
            }
            25% {
                transform: translateX(-10px);
            }
            75% {
                transform: translateX(10px);
            }
        }

        @keyframes shimmer {
            0% {
                left: -100%;
            }
            100% {
                left: 100%;
            }
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.6;
            }
        }

        @keyframes glow {
            0%, 100% {
                box-shadow: 0 0 10px rgba(102, 126, 234, 0.4);
            }
            50% {
                box-shadow: 0 0 25px rgba(102, 126, 234, 0.8);
            }
        }

        /* ===== LOGIN CONTAINER ===== */

        .login-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 450px;
            padding: 0 20px;
            animation: slideInUp 0.8s ease;
        }

        /* ===== CARD STYLING ===== */

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(102, 126, 234, 0.2);
            overflow: hidden;
            backdrop-filter: blur(10px);
            animation: slideInUp 0.8s ease;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            background: white;
        }

        .card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 70px rgba(102, 126, 234, 0.3);
        }

        /* ===== CARD HEADER ===== */

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            border: none;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            animation: shimmer 3s infinite;
        }

        .card-header h3 {
            animation: slideInDown 0.8s ease 0.2s both;
            margin: 0;
            font-weight: 700;
            font-size: 1.8rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }

        .login-icon {
            animation: bounceIcon 0.8s ease infinite;
            font-size: 3.5rem;
            margin-bottom: 1rem;
            color: white;
            position: relative;
            z-index: 1;
            transition: all 0.3s ease;
        }

        .card-header:hover .login-icon {
            transform: scale(1.15) rotate(10deg);
            animation: none;
            filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));
        }

        /* ===== CARD BODY ===== */

        .card-body {
            padding: 2.5rem 2rem;
            animation: fadeIn 0.8s ease 0.3s both;
            background: white;
        }

        /* ===== ALERT STYLING ===== */

        .alert {
            animation: shake 0.5s ease;
            border: none;
            border-radius: 12px;
            border-left: 5px solid;
            padding: 1.2rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .alert-danger {
            background: linear-gradient(135deg, #fff5f5 0%, #ffe8e8 100%);
            border-left-color: #dc3545;
            color: #721c24;
        }

        .alert::before {
            content: '⚠️';
            font-size: 1.3rem;
        }

        .alert:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.2);
        }

        /* ===== FORM GROUP STYLING ===== */

        .form-group {
            animation: fadeIn 0.6s ease;
            margin-bottom: 1.8rem;
            position: relative;
        }

        .form-group:nth-child(1) {
            animation-delay: 0.4s;
        }

        .form-group:nth-child(2) {
            animation-delay: 0.5s;
        }

        .form-group label {
            font-weight: 600;
            margin-bottom: 0.8rem;
            color: #333;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group label i {
            color: #667eea;
            transition: all 0.3s ease;
        }

        .form-group:hover label {
            color: #667eea;
            transform: translateX(3px);
        }

        .form-group:hover label i {
            transform: scale(1.2);
        }

        /* ===== FORM CONTROL STYLING ===== */

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 0.95rem 1.3rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            color: #333;
            font-weight: 500;
        }

        .form-control::placeholder {
            color: #999;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            background-color: white;
            box-shadow: 0 0 0 5px rgba(102, 126, 234, 0.15);
            transform: translateY(-2px);
            color: #333;
        }

        input#password.form-control,
        button#togglePassword {
            height: calc(2.25rem + 2px);
            box-sizing: border-box;
            padding: 0.75rem 1rem;
            line-height: 1.5;
        }

        .form-control:focus::placeholder {
            color: #667eea;
            opacity: 0.7;
        }

        .form-group:hover .form-control {
            border-color: #667eea;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.12);
        }

        .form-control:hover {
            border-color: #667eea;
        }

        /* ===== INPUT WITH ICON ANIMATION ===== */

        .form-group input {
            padding-left: 2.8rem;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="1"></circle></svg>');
            background-repeat: no-repeat;
            background-position: 10px center;
            background-size: 20px;
            background-color: #f8f9fa;
        }

        .form-group input[type="text"] {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="%23667eea" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>');
        }

        .form-group input[type="password"] {
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="%23667eea" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>');
        }

        /* ===== BUTTON STYLING ===== */

        .btn {
            border-radius: 12px;
            font-weight: 700;
            padding: 0.9rem 1.5rem;
            font-size: 1.05rem;
            position: relative;
            overflow: hidden;
            border: none;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            animation: slideInUp 0.8s ease 0.6s both;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.35);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
            z-index: 0;
            pointer-events: none;
        }

        .btn:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            width: 100%;
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(40, 167, 69, 0.5);
        }

        .btn-success:active {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
        }

        .btn-success:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-success.loading {
            pointer-events: none;
        }

        .btn-success.loading::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            top: 50%;
            left: 50%;
            margin-left: -8px;
            margin-top: -8px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
            z-index: 1;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* ===== BACK LINK ===== */

        .back-link {
            animation: fadeIn 0.8s ease 0.7s both;
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e0e0e0;
        }

        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-link a::before {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transition: width 0.3s ease;
        }

        .back-link a:hover {
            color: #764ba2;
            transform: translateX(-5px);
        }

        .back-link a:hover::before {
            width: 100%;
        }

        .back-link a i {
            transition: all 0.3s ease;
        }

        .back-link a:hover i {
            transform: translateX(-5px);
        }

        /* ===== RESPONSIVE ===== */

        @media (max-width: 768px) {
            .login-wrapper {
                max-width: 100%;
                padding: 0 15px;
            }

            .card-header {
                padding: 2rem 1.5rem;
            }

            .card-body {
                padding: 2rem 1.5rem;
            }

            .card-header h3 {
                font-size: 1.5rem;
            }

            .login-icon {
                font-size: 2.5rem;
            }

            .form-control {
                font-size: 16px;
            }

            body::before {
                width: 400px;
                height: 400px;
            }

            body::after {
                width: 300px;
                height: 300px;
            }
        }

        /* ===== SCROLLBAR STYLING ===== */

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(102, 126, 234, 0.1);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(102, 126, 234, 0.5);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(102, 126, 234, 0.8);
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="card">
        <div class="card-header">
            <div class="login-icon">
                <i class="fas fa-lock"></i>
            </div>
            <h3>Admin Login</h3>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>
            
            <form action="login.php" method="POST" id="loginForm">
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Username
                    </label>
                    <input 
                        class="form-control" 
                        placeholder="Enter your username" 
                        name="username" 
                        type="text" 
                        id="username" 
                        required 
                        autofocus
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-key"></i> Password
                    </label>
                    <div class="input-group">
                        <input 
                            class="form-control" 
                            placeholder="Enter your password" 
                            name="password" 
                            type="password" 
                            id="password" 
                            required
                        >
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <button class="btn btn-success btn-lg" type="submit" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i> Login to Dashboard
                </button>
            </form>
            
            <div class="back-link">
                <a href="../index.php">
                    <i class="fas fa-arrow-left"></i> Back to Main Site
                </a>
            </div>
        </div>
    </div>
</div>

<!-- jQuery CDN -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<!-- Bootstrap 4 Bundle JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

<script>
    // Add loading state to button on form submit
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('loginBtn');
        btn.classList.add('loading');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
    });

    // Auto-remove error message after 6 seconds
    const errorMsg = document.querySelector('.alert');
    if (errorMsg) {
        setTimeout(function() {
            errorMsg.style.animation = 'fadeOut 0.5s ease forwards';
            setTimeout(() => errorMsg.remove(), 500);
        }, 6000);
    }

    // Add focus animation to inputs
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });

    // Smooth scroll behavior
    document.documentElement.style.scrollBehavior = 'smooth';
</script>

<script>
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const icon = this.querySelector('i');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});
</script>
</body>
</html>