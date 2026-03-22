<?php
require_once 'includes/bootstrap.php';
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_condition = '';
$params = [$user_id];

if (!empty($search)) {
    $search_condition = "AND name LIKE ?";
    $params[] = "%$search%";
}

// Fetch user's plants with search condition
$stmt = $pdo->prepare("SELECT id, name, last_watered FROM plants WHERE user_id = ? $search_condition ORDER BY name ASC");
$stmt->execute($params);
$plants = $stmt->fetchAll();

// Helper function to calculate time ago
if (!function_exists('time_ago')) {
    function time_ago($date) {
        if (empty($date)) {
            return 'Not recorded';
        }
        $timestamp = strtotime($date);
        $current_time = time();
        $time_difference = $current_time - $timestamp;
        $seconds = $time_difference;
        $minutes = round($seconds / 60);
        $hours = round($seconds / 3600);
        $days = round($seconds / 86400);
        $weeks = round($seconds / 604800);
        $months = round($seconds / 2629440);
        $years = round($seconds / 31553280);

        if ($seconds <= 60) {
            return "Just now";
        } elseif ($minutes <= 60) {
            return ($minutes == 1) ? "1 minute ago" : "$minutes minutes ago";
        } elseif ($hours <= 24) {
            return ($hours == 1) ? "1 hour ago" : "$hours hours ago";
        } elseif ($days <= 7) {
            return ($days == 1) ? "Yesterday" : "$days days ago";
        } elseif ($weeks <= 4.3) {
            return ($weeks == 1) ? "1 week ago" : "$weeks weeks ago";
        } elseif ($months <= 12) {
            return ($months == 1) ? "1 month ago" : "$months months ago";
        } else {
            return ($years == 1) ? "1 year ago" : "$years years ago";
        }
    }
}

include 'includes/header.php';
?>

<main class="flex-grow container mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6">
        <div>
            <h1 class="text-4xl font-extrabold text-slate-900 mb-2">My Green Collection</h1>
            <p class="text-slate-500">Track and manage all your plants in one place.</p>
        </div>
        <div class="w-full md:w-auto flex gap-4">
            <a href="home.php#upload-section" class="bg-green-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-green-700 transition shadow-lg shadow-green-100 flex items-center gap-2">
                <i class="fas fa-plus"></i> Add New Plant
            </a>
        </div>
    </div>

    <!-- Search Section -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 mb-10">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="relative flex-grow">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                       class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 focus:border-green-500 focus:outline-none transition" 
                       placeholder="Search by plant name...">
            </div>
            <button type="submit" class="bg-slate-900 text-white px-8 py-3 rounded-xl font-bold hover:bg-slate-800 transition">
                Search
            </button>
            <?php if (!empty($search)): ?>
                <a href="my_plants.php" class="bg-slate-100 text-slate-600 px-6 py-3 rounded-xl font-bold hover:bg-slate-200 transition text-center">
                    Clear
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Plants Grid -->
    <?php if (empty($plants)): ?>
        <div class="text-center py-20 bg-white rounded-3xl border-2 border-dashed border-slate-100">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-seedling text-3xl text-slate-300"></i>
            </div>
            <h3 class="text-2xl font-bold text-slate-800 mb-2">No plants found</h3>
            <p class="text-slate-500 mb-8 max-w-sm mx-auto">Start building your garden by identifying your first plant!</p>
            <a href="home.php#upload-section" class="bg-green-600 text-white px-8 py-4 rounded-xl font-bold hover:bg-green-700 transition inline-block">
                Identify a Plant
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php foreach ($plants as $plant): ?>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all group">
                    <div class="h-48 bg-green-50 relative overflow-hidden">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <i class="fas fa-leaf text-5xl text-green-200"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-slate-900 mb-4 truncate"><?php echo htmlspecialchars($plant['name']); ?></h3>
                        <div class="space-y-3 mb-6">
                            <div class="flex items-center text-sm text-slate-500">
                                <i class="fas fa-tint w-6 text-blue-500"></i>
                                <span>Last Watered: <span class="font-semibold text-slate-700"><?php echo time_ago($plant['last_watered']); ?></span></span>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="plant_care.php?id=<?php echo $plant['id']; ?>" class="flex-1 bg-green-50 text-green-600 py-3 rounded-xl font-bold text-sm hover:bg-green-100 transition text-center">
                                Care Info
                            </a>
                            <a href="reminders.php" class="bg-slate-50 text-slate-400 p-3 rounded-xl hover:bg-slate-100 transition">
                                <i class="fas fa-bell"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>
