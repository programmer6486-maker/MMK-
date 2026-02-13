<?php
session_start();

/* ---------- DATABASE CONNECTION ---------- */
$host = "localhost";
$db_name = "mmk_db"; // change this
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

/* ---------- REGISTRATION PROCESS ---------- */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST["name"]);
    $email    = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $gender   = trim($_POST["gender"]);
    $role     = trim($_POST["role"]);

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    try {
        // check if email exists
        $check = $conn->prepare("SELECT id FROM registered_user WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $_SESSION["flash_error"] = "Email already registered!";
        } else {
            $sql = "INSERT INTO registered_user (name, email, password, gender, role) 
                    VALUES (:name, :email, :password, :gender, :role)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':name'     => $name,
                ':email'    => $email,
                ':password' => $hashedPassword,
                ':gender'   => $gender,
                ':role'     => $role
            ]);

            $_SESSION["flash_success"] = "Registration successful! Please login.";
            header("Location: login.php");
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION["flash_error"] = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - M.M.K Bicycle Services</title>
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

        .register-wrapper {
            display: flex;
            max-width: 1000px;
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
            width: 300px;
            height: 200px;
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
            width: 200px;
            height: 120px;
            border: 8px solid #FFD166;
            border-radius: 60px 20px 20px 60px;
            border-right: none;
        }

        .bicycle-handlebar {
            position: absolute;
            top: 30%;
            left: 60%;
            width: 60px;
            height: 40px;
            border: 6px solid #333;
            border-radius: 10px;
            transform: rotate(-20deg);
        }

        .bicycle-seat {
            position: absolute;
            top: 25%;
            left: 30%;
            width: 30px;
            height: 15px;
            background: #333;
            border-radius: 5px 5px 0 0;
        }

        .bicycle-wheel {
            width: 80px;
            height: 80px;
            background: transparent;
            border: 8px solid #333;
            border-radius: 50%;
            position: absolute;
            bottom: 10px;
            animation: spin 2s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .bicycle-wheel.left {
            left: 10px;
        }

        .bicycle-wheel.right {
            right: 10px;
        }

        .wheel-spoke {
            position: absolute;
            width: 4px;
            height: 40px;
            background: #666;
            top: 50%;
            left: 50%;
            transform-origin: center;
        }

        .wheel-spoke:nth-child(1) { transform: translate(-50%, -50%) rotate(0deg); }
        .wheel-spoke:nth-child(2) { transform: translate(-50%, -50%) rotate(45deg); }
        .wheel-spoke:nth-child(3) { transform: translate(-50%, -50%) rotate(90deg); }
        .wheel-spoke:nth-child(4) { transform: translate(-50%, -50%) rotate(135deg); }

        .bicycle-pedal {
            position: absolute;
            top: 60%;
            left: 50%;
            width: 40px;
            height: 40px;
            background: #333;
            border-radius: 50%;
            animation: spin 1s linear infinite reverse;
        }

        .welcome-text {
            color: white;
            text-align: center;
            margin-top: 20px;
        }

        .welcome-text h2 {
            font-size: 2rem;
            margin-bottom: 10px;
            animation: fadeIn 1s ease-out;
        }

        .welcome-text p {
            font-size: 1.1rem;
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

        .register-container {
            flex: 1;
            padding: 40px;
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header h1 {
            color: var(--secondary);
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .register-header p {
            color: var(--gray);
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
            animation: slideInRight 0.6s ease-out;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
        .form-group:nth-child(5) { animation-delay: 0.5s; }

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

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            background: var(--light);
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
            outline: none;
            transform: translateY(-2px);
        }

        .submit-btn {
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

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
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

        .flash-message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 10px;
            text-align: center;
            font-weight: 600;
            animation: slideIn 0.5s ease-out;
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

        .flash-error {
            background: #ffe6e6;
            color: var(--danger);
            border: 1px solid #ffcccc;
        }

        .flash-success {
            background: #e6ffe6;
            color: #2e8b57;
            border: 1px solid #ccffcc;
        }

        .password-strength {
            margin-top: 5px;
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s;
            border-radius: 2px;
        }

        .strength-weak { background: var(--danger); width: 33%; }
        .strength-medium { background: var(--warning); width: 66%; }
        .strength-strong { background: #4caf50; width: 100%; }

        .password-requirements {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 5px;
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
            .register-wrapper {
                flex-direction: column;
            }

            .bicycle-section {
                padding: 30px 20px;
            }

            .bicycle-container {
                width: 250px;
                height: 150px;
            }

            .bicycle-frame {
                width: 160px;
                height: 100px;
            }

            .bicycle-wheel {
                width: 60px;
                height: 60px;
            }

            .register-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <div class="bicycle-section">
            <div class="bicycle-container">
                <div class="bicycle">
                    <div class="bicycle-frame"></div>
                    <div class="bicycle-handlebar"></div>
                    <div class="bicycle-seat"></div>
                    <div class="bicycle-pedal"></div>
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
                <h2>Start Your Journey</h2>
                <p>Join M.M.K Bicycle Services and ride with confidence!</p>
            </div>
        </div>

        <div class="register-container">
            <div class="register-header">
                <h1>Create Account</h1>
                <p>Fill in your details to get started</p>
            </div>

            <?php if (isset($_SESSION["flash_error"])): ?>
                <div class="flash-message flash-error">
                    <?= htmlspecialchars($_SESSION["flash_error"]) ?>
                </div>
                <?php unset($_SESSION["flash_error"]); ?>
            <?php endif; ?>

            <form method="POST" id="registrationForm">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required placeholder="Enter your full name">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Create a strong password">
                    <div class="password-strength">
                        <div class="strength-bar" id="passwordStrength"></div>
                    </div>
                    <div class="password-requirements">
                        Must be at least 8 characters with numbers and letters
                    </div>
                </div>

                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="">Select Role</option>
                        <option value="Customer">Customer</option>
                        <option value="Staff">Staff</option>
                        <option value="Mechanic">Mechanic</option>
                    </select>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    <span id="btnText">Create Account</span>
                </button>
            </form>

            <div class="form-footer">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>

    <script>
        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrength');
            
            // Reset classes
            strengthBar.className = 'strength-bar';
            
            if (password.length === 0) {
                strengthBar.style.width = '0%';
                return;
            }
            
            let strength = 0;
            
            // Length check
            if (password.length >= 8) strength += 1;
            
            // Contains numbers
            if (/\d/.test(password)) strength += 1;
            
            // Contains letters
            if (/[a-zA-Z]/.test(password)) strength += 1;
            
            // Contains special characters
            if (/[^a-zA-Z0-9]/.test(password)) strength += 1;
            
            // Update strength bar
            if (strength <= 1) {
                strengthBar.classList.add('strength-weak');
            } else if (strength <= 2) {
                strengthBar.classList.add('strength-medium');
            } else {
                strengthBar.classList.add('strength-strong');
            }
        });

        // Form submission animation
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            
            // Add loading animation
            submitBtn.disabled = true;
            btnText.innerHTML = '<div class="loading"></div> Creating Account...';
            
            // Simulate processing
            setTimeout(() => {
                // This would normally be handled by the form submission
            }, 2000);
        });

        // Input focus animations
        const inputs = document.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    </script>
</body>
</html>