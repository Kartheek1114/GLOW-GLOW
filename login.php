<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    header('Location: my_plants.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: my_plants.php');
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>
<?php include 'includes/header.php'; ?>

<style>
    .login-card {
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
        <div class="login-card p-10">
            <div class="text-center mb-10">
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4 text-green-600">
                    <i class="fas fa-leaf text-2xl"></i>
                </div>
                <h2 class="text-3xl font-black text-slate-900 mb-2">Welcome Back</h2>
                <p class="text-slate-500">Login to manage your garden.</p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm font-bold border border-red-100 flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Email Address</label>
                    <input type="email" id="email" name="email" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none" placeholder="name@example.com" required>
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Password</label>
                    <input type="password" id="password" name="password" class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all outline-none" placeholder="••••••••" required>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full btn-plant py-4 rounded-xl font-bold text-lg shadow-lg shadow-green-100">
                        Login to Grow-Glow
                    </button>
                </div>
                
                <div class="text-center">
                    <a href="forgot_password.php" class="text-slate-400 hover:text-slate-600 transition font-medium">
                        Forgot your password?
                    </a>
                </div>
            </form>

            <div class="text-center mt-10 pt-8 border-t border-slate-100">
                <p class="text-slate-500 font-medium">Don't have an account? <a href="register.php" class="text-green-600 hover:text-green-700 font-bold transition">Create an account</a></p>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>