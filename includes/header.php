<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grow-Glow - Your Plant Care Companion</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        :root {
            --primary: #2ecc71;
            --primary-dark: #27ae60;
            --secondary: #2c3e50;
            --text-main: #1e293b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            background-color: #f8fafc;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(12px);
            padding: 0.75rem 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            z-index: 1000;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--secondary) !important;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-img {
            width: 40px;
            height: auto;
            transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .nav-link {
            color: #64748b !important;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.5rem 1.25rem !important;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary) !important;
        }

        .active {
            color: var(--primary) !important;
        }

        .user-profile-nav {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: #f1f5f9;
            padding: 0.4rem 0.4rem 0.4rem 1rem;
            border-radius: 50px;
            border: 1px solid #e2e8f0;
            text-decoration: none !important;
            transition: all 0.3s ease;
        }

        .user-profile-nav:hover {
            background: #e2e8f0;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="home.php">
                <img src="assets/images/glowing-leaf-logo.png" alt="Grow-Glow" class="logo-img">
                <span class="tracking-tight">Grow-Glow</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'home.php' ? 'active' : ''; ?>" href="home.php">
                            <i class="fas fa-camera mr-2"></i>Identify
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'my_plants.php' ? 'active' : ''; ?>" href="my_plants.php">
                            <i class="fas fa-seedling mr-2"></i>Garden
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reminders.php' ? 'active' : ''; ?>" href="reminders.php">
                            <i class="fas fa-calendar-check mr-2"></i>Care
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pest_identification.php' ? 'active' : ''; ?>" href="pest_identification.php">
                            <i class="fas fa-bug mr-2"></i>Pests
                        </a>
                    </li>
                </ul>
                
                <div class="navbar-nav align-items-center">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="dropdown">
                            <a class="user-profile-nav dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="font-bold text-slate-700"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 overflow-hidden">
                                    <?php 
                                    require_once 'config/database.php';
                                    $stmt_nav = $pdo->prepare("SELECT profile_pic FROM users WHERE id = ?");
                                    $stmt_nav->execute([$_SESSION['user_id']]);
                                    $user_nav = $stmt_nav->fetch();
                                    if ($user_nav && $user_nav['profile_pic']): ?>
                                        <img src="<?php echo htmlspecialchars($user_nav['profile_pic']); ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <i class="fas fa-user text-sm"></i>
                                    <?php endif; ?>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-2xl p-2 mt-3" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item rounded-xl py-2 px-4 hover:bg-green-50 hover:text-green-600 transition" href="profile.php"><i class="fas fa-cog mr-3 text-slate-400"></i> Settings</a></li>
                                <li><hr class="dropdown-divider opacity-50"></li>
                                <li><a class="dropdown-item text-red-500 rounded-xl py-2 px-4 hover:bg-red-50 transition" href="logout.php"><i class="fas fa-sign-out-alt mr-3"></i> Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a class="nav-link font-bold mr-4" href="index.php">Sign In</a>
                        <a class="bg-green-500 text-white px-6 py-2 rounded-full font-bold hover:bg-green-600 transition shadow-lg shadow-green-100" href="index.php">Get Started</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
