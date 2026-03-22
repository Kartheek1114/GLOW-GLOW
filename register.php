<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: my_plants.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate input
    $errors = [];
    
    if (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters long";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }

    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }

    // Check if username or email already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = "Username or email already exists";
    }

    if (empty($errors)) {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashed_password]);
            
            $_SESSION['success'] = "Registration successful! Please login.";
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = "Registration failed. Please try again.";
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<style>
    .register-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        max-width: 500px;
        margin: 0 auto;
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }
    
    .btn-plant {
        background-color: #2ecc71;
        color: white;
        transition: all 0.3s ease;
    }
    
    .btn-plant:hover {
        background-color: #27ae60;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(46, 204, 113, 0.2);
    }
</style>

<main class="flex-grow py-20 bg-slate-50">
    <div class="container mx-auto px-4">
        <div class="register-card p-10">
            <div class="text-center mb-10">
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4 text-green-600">
                    <i class="fas fa-user-plus text-2xl"></i>
                </div>
                <h2 class="text-3xl font-black text-slate-900 mb-2">Join Grow-Glow</h2>
                <p class="text-slate-500">Create your account to start growing.</p>
            </div>
            
            <?php if (!empty($errors)): ?>
                <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm font-bold border border-red-100">
                    <ul class="mb-0 space-y-1">
                        <?php foreach ($errors as $error): ?>
                            <li class="flex items-center gap-2">
                                <i class="fas fa-times-circle text-[10px]"></i>
                                <?php echo $error; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php" class="space-y-6">
                <div>
                    <label for="username" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Username</label>
                    <input type="text" id="username" name="username" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none" placeholder="johndoe" required>
                </div>

                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Email Address</label>
                    <input type="email" id="email" name="email" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none" placeholder="name@example.com" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="password" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Password</label>
                        <input type="password" id="password" name="password" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none" placeholder="••••••••" required>
                    </div>

                    <div>
                        <label for="confirm_password" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Confirm</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full btn-plant py-4 rounded-xl font-bold text-lg shadow-lg shadow-green-100">
                        Create My Account
                    </button>
                </div>
            </form>

            <div class="text-center mt-10 pt-8 border-t border-slate-100">
                <p class="text-slate-500 font-medium">Already have an account? <a href="login.php" class="text-green-600 hover:text-green-700 font-bold transition">Sign in instead</a></p>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>