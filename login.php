<?php
session_start();
require_once "includes/db.php";

$error = "";

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT * FROM registered_user WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            
            // Check if account is active
            if ($user['status'] !== 'active') {
                $error = "Your account is not active. Contact admin.";
            } else {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = strtolower($user['role']);

                // Update last login
                $stmt = $conn->prepare("UPDATE registered_user SET last_login = NOW() WHERE id = ?");
                $stmt->execute([$user['id']]);

                // Redirect to correct dashboard
                switch ($_SESSION['user_role']) {
                    case 'admin': header("Location: admin/index.php"); break;
                    case 'staff': header("Location: staff/index.php"); break;
                    case 'mechanic': header("Location: mechanic/index.php"); break;
                    case 'customer': header("Location: customer/index.php"); break;
                }
                exit();
            }

        } else {
            $error = "Invalid email or password.";
        }

    } else {
        $error = "Please enter both email and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - M.M.K Bicycle Services</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #4361ee;
            --secondary: #3a0ca3;
            --accent: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4cc9f0;
            --warning: #ffd166;
            --danger: #ef476f;
            --gray: #adb5bd;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--dark);
            line-height: 1.6;
        }

        .login-wrapper {
            display: flex;
            max-width: 900px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .bicycle-section {
            flex: 1;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .bicycle-container {
            position: relative;
            width: 250px;
            height: 180px;
            margin-bottom: 30px;
        }

        .bicycle {
            position: absolute;
            width: 100%;
            height: 100%;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(1deg); }
        }

        .bicycle-frame {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 180px;
            height: 100px;
            border: 6px solid #FFD166;
            border-radius: 50px 15px 15px 50px;
            border-right: none;
        }

        .bicycle-handlebar {
            position: absolute;
            top: 30%;
            left: 60%;
            width: 50px;
            height: 30px;
            border: 5px solid #333;
            border-radius: 8px;
            transform: rotate(-20deg);
        }

        .bicycle-seat {
            position: absolute;
            top: 25%;
            left: 30%;
            width: 25px;
            height: 12px;
            background: #333;
            border-radius: 4px 4px 0 0;
        }

        .bicycle-wheel {
            width: 70px;
            height: 70px;
            background: transparent;
            border: 6px solid #333;
            border-radius: 50%;
            position: absolute;
            bottom: 5px;
            animation: spin 3s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .bicycle-wheel.left {
            left: 5px;
        }

        .bicycle-wheel.right {
            right: 5px;
        }

        .wheel-spoke {
            position: absolute;
            width: 3px;
            height: 35px;
            background: #666;
            top: 50%;
            left: 50%;
            transform-origin: center;
        }

        .wheel-spoke:nth-child(1) { transform: translate(-50%, -50%) rotate(0deg); }
        .wheel-spoke:nth-child(2) { transform: translate(-50%, -50%) rotate(45deg); }
        .wheel-spoke:nth-child(3) { transform: translate(-50%, -50%) rotate(90deg); }
        .wheel-spoke:nth-child(4) { transform: translate(-50%, -50%) rotate(135deg); }

        .welcome-text {
            color: white;
            text-align: center;
        }

        .welcome-text h2 {
            font-size: 1.8rem;
            margin-bottom: 10px;
            animation: fadeIn 1s ease-out;
        }

        .welcome-text p {
            font-size: 1rem;
            opacity: 0.9;
            animation: fadeIn 1s ease-out 0.3s both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-container {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-image: ;
            background-position:center;
            background-size:cover;
            margin:10px;
            filter:drop-shadow(10px 10px 20px white);
            box-shadow: 15px 10px 20px gray, -10px -10px 20px gray;
            border-radius: 10px;
            animation: animated 5s ease-in infinite;
        }
        @keyframes animated {
          
            100%{
                filter:hue-rotate(360deg);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
            
        }

        .login-header h1 {
            color: var(--secondary);
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .login-header p {
            color: var(--gray);
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
            animation: slideInRight 0.6s ease-out;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--secondary);
            font-size: 0.9rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            background: var(--light);
        }

        .form-group input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
            transform: translateY(-2px);
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .input-icon input {
            padding-left: 45px;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--accent), #e51276);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .login-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .login-btn:hover::before {
            left: 100%;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(247, 37, 133, 0.4);
        }

        .form-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }

        .form-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .form-footer a:hover {
            color: var(--accent);
        }

        .error-message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            text-align: center;
            font-weight: 600;
            animation: slideIn 0.5s ease-out;
            background: #ffe6e6;
            color: var(--danger);
            border: 1px solid #ffcccc;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .forgot-password {
            text-align: right;
            margin-bottom: 20px;
        }

        .forgot-password a {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .forgot-password a:hover {
            color: var(--accent);
        }

        /* Loading animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
            }

            .bicycle-section {
                padding: 30px 20px;
            }

            .bicycle-container {
                width: 200px;
                height: 150px;
            }

            .bicycle-frame {
                width: 150px;
                height: 80px;
            }

            .bicycle-wheel {
                width: 60px;
                height: 60px;
            }

            .login-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="bicycle-section">
            <div class="bicycle-container">
                <div class="bicycle">
                    <div class="bicycle-frame"></div>
                    <div class="bicycle-handlebar"></div>
                    <div class="bicycle-seat"></div>
                    <div class="bicycle-wheel left">
                        <div class="wheel-spoke"></div>
                        <div class="wheel-spoke"></div>
                        <div class="wheel-spoke"></div>
                        <div class="wheel-spoke"></div>
                    </div>
                    <div class="bicycle-wheel right">
                        <div class="wheel-spoke"></div>
                        <div class="wheel-spoke"></div>
                        <div class="wheel-spoke"></div>
                        <div class="wheel-spoke"></div>
                    </div>
                </div>
            </div>
            
            <div class="welcome-text">
                <h2>Welcome Back!</h2>
                <p>Sign in to continue your cycling journey</p>
            </div>
        </div>

        <div class="login-container">
            <div class="login-header">
                <h1>Sign In</h1>
                <p>Enter your credentials to access your account</p>
            </div>

            <?php if ($error): ?>
                <div class="error-message"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" id="loginForm">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                </div>

                <div class="forgot-password">
                    <a href="forgot-password.php">Forgot Password?</a>
                </div>

                <button type="submit" class="login-btn" id="loginBtn">
                    <span id="btnText">Sign In</span>
                </button>
            </form>

            <div class="form-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
            </div>
        </div>
    </div>

    <script>
        // Form submission animation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const loginBtn = document.getElementById('loginBtn');
            const btnText = document.getElementById('btnText');
            
            // Add loading animation
            loginBtn.disabled = true;
            btnText.innerHTML = '<div class="loading"></div> Signing In...';
            
            // Simulate processing
            setTimeout(() => {
                // This would normally be handled by the form submission
            }, 2000);
        });

        // Input focus animations
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>