<?php
require_once 'includes/bootstrap.php';
require_once 'config/database.php';
require_once 'config/api_config.php';

// Redirect to home.php if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit;
}

// Handle regular login
$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: home.php');
        exit;
    } else {
        $login_error = "Invalid email or password";
    }
}

// Handle registration
$register_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $register_error = "Passwords do not match";
    } elseif (strlen($password) < 8) {
        $register_error = "Password must be at least 8 characters long";
    } elseif (!preg_match("/[A-Z]/", $password)) {
        $register_error = "Password must contain at least one uppercase letter";
    } elseif (!preg_match("/[0-9]/", $password)) {
        $register_error = "Password must contain at least one number";
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $register_error = "Email already registered";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashed_password])) {
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['username'] = $username;
                header('Location: home.php');
                exit;
            } else {
                $register_error = "Registration failed";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Grow-Glow - Your Plant Companion</title>
    <!-- Google Identity Services -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2ecc71;
            --primary-dark: #27ae60;
            --secondary: #2c3e50;
            --light-bg: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--light-bg);
            overflow-x: hidden;
        }

        .split-container {
            display: flex;
            min-height: 100vh;
        }

        .intro-side {
            flex: 0.8;
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.9), rgba(39, 174, 96, 0.9)), 
                        url('assets/images/test_plant.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .auth-side {
            flex: 1.2;
            background: white;
            padding: 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: -10px 0 30px rgba(0,0,0,0.05);
            z-index: 10;
        }

        @media (max-width: 992px) {
            .split-container {
                flex-direction: column;
            }
            .intro-side {
                padding: 2rem;
                min-height: 40vh;
                flex: none;
            }
            .auth-side {
                width: 100%;
                padding: 2rem;
                flex: none;
            }
        }

        .logo-container {
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-img {
            width: 50px;
            filter: drop-shadow(0 0 10px rgba(255,255,255,0.5));
        }

        .auth-card {
            display: none;
            animation: slideUp 0.5s ease forwards;
            max-width: 480px;
            margin: 0 auto;
            width: 100%;
        }

        .auth-card.active {
            display: block;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-field {
            margin-bottom: 1.5rem;
            width: 100%;
        }

        .form-control {
            display: block;
            width: 100% !important;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(46, 204, 113, 0.1);
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            transition: color 0.3s ease;
            z-index: 10;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        .btn-primary-custom {
            background-color: var(--primary);
            border: none;
            border-radius: 12px;
            padding: 0.75rem;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.2);
        }

        .google-btn-container {
            margin-top: 1.5rem;
            display: flex;
            justify-content: center;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
            color: #94a3b8;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }

        .divider span {
            padding: 0 1rem;
            font-size: 0.875rem;
        }

        .feature-tag {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(5px);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.875rem;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .intro-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
        }

        .intro-desc {
            font-size: 1.25rem;
            opacity: 0.9;
            max-width: 500px;
            line-height: 1.6;
        }

        .social-proof {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 2rem;
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <div class="split-container">
        <!-- Left Side: Intro -->
        <div class="intro-side">
            <div class="logo-container">
                <img src="assets/images/glowing-leaf-logo.png" alt="Grow-Glow" class="logo-img">
                <span class="text-2xl font-bold">Grow-Glow</span>
            </div>
            
            <div class="feature-tag">
                <i class="fas fa-leaf mr-2"></i> #1 Plant Care App
            </div>
            
            <h1 class="intro-title">Your Personal<br>Plant Expert.</h1>
            <p class="intro-desc">Identify plants instantly, set watering reminders, and get expert care tips to keep your green buddies glowing.</p>
        </div>

        <!-- Right Side: Auth -->
        <div class="auth-side">
            <div id="loginCard" class="auth-card active">
                <h2 class="text-3xl font-bold mb-2">Welcome Back!</h2>
                <p class="text-slate-500 mb-8">Login to manage your garden.</p>

                <?php if ($login_error): ?>
                    <div class="alert alert-danger mb-4 py-2 text-sm rounded-xl"><?php echo $login_error; ?></div>
                <?php endif; ?>

                <!-- Google Login Button -->
                <div id="g_id_onload"
                    data-client_id="<?php echo GOOGLE_CLIENT_ID; ?>"
                    data-context="signin"
                    data-ux_mode="popup"
                    data-callback="handleCredentialResponse"
                    data-auto_prompt="false">
                </div>
                <div class="g_id_signin"
                    data-type="standard"
                    data-shape="rectangular"
                    data-theme="outline"
                    data-text="signin_with"
                    data-size="large"
                    data-logo_alignment="left"
                    data-width="100%">
                </div>

                <div class="divider"><span>or login with email</span></div>

                <form method="POST">
                    <div class="form-field">
                        <label class="block text-sm font-semibold mb-2">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                    <div class="form-field">
                        <label class="block text-sm font-semibold mb-2">Password</label>
                        <div class="password-container">
                            <input type="password" name="password" id="loginPassword" class="form-control" placeholder="••••••••" required>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword('loginPassword')"></i>
                        </div>
                    </div>
                    <button type="submit" name="login" class="btn-primary-custom mt-4">Login</button>
                </form>

                <p class="text-center mt-8 text-slate-500">
                    Don't have an account? 
                    <a href="javascript:void(0)" onclick="toggleAuth()" class="text-green-600 font-bold hover:underline">Sign up</a>
                </p>
            </div>

            <div id="registerCard" class="auth-card">
                <h2 class="text-3xl font-bold mb-2">Join Grow-Glow</h2>
                <p class="text-slate-500 mb-8">Start your plant journey today.</p>

                <?php if ($register_error): ?>
                    <div class="alert alert-danger mb-4 py-2 text-sm rounded-xl"><?php echo $register_error; ?></div>
                <?php endif; ?>

                <!-- Google Signup Button -->
                <div class="g_id_signin"
                    data-type="standard"
                    data-shape="rectangular"
                    data-theme="outline"
                    data-text="signup_with"
                    data-size="large"
                    data-logo_alignment="left"
                    data-width="100%">
                </div>

                <div class="divider"><span>or register with email</span></div>

                <form method="POST">
                    <div class="form-field">
                        <label class="block text-sm font-semibold mb-2">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="johndoe" required>
                    </div>
                    <div class="form-field">
                        <label class="block text-sm font-semibold mb-2">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                    <div class="form-field">
                        <label class="block text-sm font-semibold mb-2">Password</label>
                        <div class="password-container">
                            <input type="password" name="password" id="regPassword" class="form-control" placeholder="••••••••" required>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword('regPassword')"></i>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-1">Min. 8 characters, one uppercase letter, one number.</p>
                    </div>
                    <div class="form-field">
                        <label class="block text-sm font-semibold mb-2">Confirm Password</label>
                        <div class="password-container">
                            <input type="password" name="confirm_password" id="confirmPassword" class="form-control" placeholder="••••••••" required>
                            <i class="fas fa-eye password-toggle" onclick="togglePassword('confirmPassword')"></i>
                        </div>
                    </div>
                    <button type="submit" name="register" class="btn-primary-custom mt-4">Create Account</button>
                </form>

                <p class="text-center mt-8 text-slate-500">
                    Already have an account? 
                    <a href="javascript:void(0)" onclick="toggleAuth()" class="text-green-600 font-bold hover:underline">Login</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function toggleAuth() {
            const loginCard = document.getElementById('loginCard');
            const registerCard = document.getElementById('registerCard');
            
            if (loginCard.classList.contains('active')) {
                loginCard.classList.remove('active');
                registerCard.classList.add('active');
            } else {
                registerCard.classList.remove('active');
                loginCard.classList.add('active');
            }
        }

        function togglePassword(inputId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = passwordInput.nextElementSibling;
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        function handleCredentialResponse(response) {
            // Send the ID token to your server for verification
            console.log("Encoded JWT ID token: " + response.credential);
            
            // In a real implementation, you would send this via fetch/AJAX
            // fetch('google_login.php', {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json' },
            //     body: JSON.stringify({ token: response.credential })
            // })
            // .then(res => res.json())
            // .then(data => { if(data.success) window.location.href = 'home.php'; });

            // For now, let's just simulate success for the UI demo
            alert("Google login successful (Simulation). Redirecting...");
            window.location.href = 'home.php';
        }
    </script>
</body>
</html>
