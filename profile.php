<?php
require_once 'includes/bootstrap.php';
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle Profile Picture Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    $file = $_FILES['profile_pic'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($file['type'], $allowed_types)) {
            $upload_dir = __DIR__ . '/uploads/profiles/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'profile_' . $user_id . '_' . time() . '.' . $ext;
            $upload_path = $upload_dir . $filename;
            $db_path = 'uploads/profiles/' . $filename;

            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                $stmt = $pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
                $stmt->execute([$db_path, $user_id]);
                $_SESSION['success'] = "Profile picture updated!";
            }
        }
    }
}

$stmt = $pdo->prepare("SELECT username, email, created_at, profile_pic FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: index.php?error=invalid_session');
    exit;
}

include 'includes/header.php';
?>

<main class="flex-grow">
    <div class="bg-green-600 h-64 w-full"></div>
    
    <div class="container mx-auto px-4 -mt-32 pb-20">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
                <!-- Header with Avatar -->
                <div class="p-8 text-center border-b border-slate-50 relative">
                    <div class="relative inline-block">
                        <div class="w-32 h-32 rounded-full border-4 border-white shadow-lg overflow-hidden bg-slate-100 mx-auto">
                            <?php if ($user['profile_pic']): ?>
                                <img src="<?php echo htmlspecialchars($user['profile_pic']); ?>" alt="Profile" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-slate-300">
                                    <i class="fas fa-user text-5xl"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <form id="profilePicForm" method="POST" enctype="multipart/form-data" class="absolute bottom-0 right-0">
                            <label for="profile_pic_input" class="w-10 h-10 bg-white rounded-full flex items-center justify-center cursor-pointer shadow-md border border-slate-200 hover:text-green-600 transition group">
                                <i class="fas fa-camera text-sm"></i>
                            </label>
                            <input type="file" id="profile_pic_input" name="profile_pic" class="hidden" accept="image/*" onchange="document.getElementById('profilePicForm').submit()">
                        </form>
                    </div>
                    
                    <h2 class="text-3xl font-extrabold text-slate-900 mt-6"><?php echo htmlspecialchars($user['username']); ?></h2>
                    <p class="text-slate-500 font-medium"><?php echo htmlspecialchars($user['email']); ?></p>
                    
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="mt-4 bg-green-50 text-green-700 py-2 px-4 rounded-full text-sm font-bold inline-block border border-green-100">
                            <i class="fas fa-check-circle mr-2"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Info Grid -->
                <div class="p-10">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 hover:border-green-200 transition-all">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Username</label>
                            <p class="text-lg font-bold text-slate-800"><?php echo htmlspecialchars($user['username']); ?></p>
                        </div>
                        <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 hover:border-green-200 transition-all">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Email Address</label>
                            <p class="text-lg font-bold text-slate-800"><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                        <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 hover:border-green-200 transition-all">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Member Since</label>
                            <p class="text-lg font-bold text-slate-800"><?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                        </div>
                        <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 hover:border-green-200 transition-all">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Account Status</label>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                <p class="text-lg font-bold text-slate-800">Active Gardener</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="home.php" class="bg-green-600 text-white px-10 py-4 rounded-2xl font-bold hover:bg-green-700 transition shadow-lg shadow-green-100">
                            Return to Garden
                        </a>
                        <a href="logout.php" class="bg-white text-red-500 border-2 border-red-50 px-10 py-4 rounded-2xl font-bold hover:bg-red-50 transition">
                            Log Out
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
