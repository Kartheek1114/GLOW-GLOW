<?php
require_once 'includes/bootstrap.php';
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch all reminders for the user, ordered by date
$stmt = $pdo->prepare("SELECT r.*, p.name as plant_name, 
                             p.last_watered, p.watering_frequency 
                      FROM reminders r 
                      JOIN plants p ON r.plant_id = p.id 
                      WHERE r.user_id = ? 
                      ORDER BY r.reminder_date ASC, r.is_completed ASC");
$stmt->execute([$user_id]);
$reminders = $stmt->fetchAll();

$today = date('Y-m-d');

include 'includes/header.php';
?>

<main class="flex-grow container mx-auto px-4 py-8">
    <div class="mb-10">
        <h1 class="text-4xl font-extrabold text-slate-900 mb-2">Care Reminders</h1>
        <p class="text-slate-500">Keep your plants healthy with timely care tasks.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Reminders List -->
        <div class="lg:col-span-2 space-y-6">
            <?php if (empty($reminders)): ?>
                <div class="text-center py-20 bg-white rounded-3xl border-2 border-dashed border-slate-100">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-bell-slash text-3xl text-slate-300"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800 mb-2">No active reminders</h3>
                    <p class="text-slate-500 mb-8 max-w-sm mx-auto">Add a plant to your collection to start receiving care reminders!</p>
                    <a href="home.php#upload-section" class="bg-green-600 text-white px-8 py-4 rounded-xl font-bold hover:bg-green-700 transition inline-block">
                        Identify a Plant
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($reminders as $reminder): 
                    $is_overdue = $reminder['reminder_date'] < $today && !$reminder['is_completed'];
                    $is_today = $reminder['reminder_date'] == $today && !$reminder['is_completed'];
                    
                    $status_class = $reminder['is_completed'] ? 'border-green-200 bg-green-50' : 
                                   ($is_overdue ? 'border-red-200 bg-red-50' : 
                                   ($is_today ? 'border-amber-200 bg-amber-50' : 'border-slate-100 bg-white'));
                    
                    $icon_class = $reminder['is_completed'] ? 'text-green-500' : 
                                 ($is_overdue ? 'text-red-500' : 
                                 ($is_today ? 'text-amber-500' : 'text-slate-400'));
                ?>
                    <div class="p-6 rounded-2xl border-2 <?php echo $status_class; ?> shadow-sm transition hover:shadow-md flex flex-col md:flex-row justify-between items-center gap-6">
                        <div class="flex items-center gap-6 w-full">
                            <div class="w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center flex-shrink-0">
                                <i class="fas <?php echo $reminder['is_completed'] ? 'fa-check-circle' : 'fa-clock'; ?> text-2xl <?php echo $icon_class; ?>"></i>
                            </div>
                            <div class="flex-grow">
                                <div class="flex items-center gap-3 mb-1">
                                    <h3 class="text-xl font-bold text-slate-900"><?php echo htmlspecialchars($reminder['plant_name']); ?></h3>
                                    <?php if ($is_overdue): ?>
                                        <span class="bg-red-100 text-red-600 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Overdue</span>
                                    <?php elseif ($is_today): ?>
                                        <span class="bg-amber-100 text-amber-600 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Today</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-slate-600"><?php echo htmlspecialchars($reminder['reminder_type']); ?> Reminder</p>
                                <div class="flex items-center gap-4 mt-2 text-sm text-slate-500 font-medium">
                                    <span><i class="far fa-calendar-alt mr-1"></i> <?php echo date('M j, Y', strtotime($reminder['reminder_date'])); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex gap-2 w-full md:w-auto">
                            <?php if (!$reminder['is_completed']): ?>
                                <button class="flex-grow md:flex-none bg-green-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-green-700 transition text-sm">
                                    Mark Done
                                </button>
                            <?php endif; ?>
                            <button class="bg-white text-slate-400 p-3 rounded-xl border border-slate-200 hover:text-red-500 hover:border-red-100 transition">
                                <i class="far fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-8">
            <div class="bg-slate-900 text-white p-8 rounded-3xl shadow-xl relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-2xl font-bold mb-4">Care Tips</h3>
                    <p class="text-slate-300 mb-6 leading-relaxed">Regular watering and proper lighting are the keys to a happy garden. Most indoor plants prefer soil that is moist but not soggy.</p>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-400 mt-1"></i>
                            <span>Check soil moisture before watering</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-400 mt-1"></i>
                            <span>Rotate plants for even growth</span>
                        </li>
                    </ul>
                </div>
                <div class="absolute -right-10 -bottom-10 opacity-20 transform rotate-12">
                    <i class="fas fa-leaf text-9xl"></i>
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="text-xl font-bold text-slate-900 mb-4">Quick Stats</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-50 rounded-2xl">
                        <div class="text-2xl font-bold text-slate-900"><?php echo count($reminders); ?></div>
                        <div class="text-xs text-slate-500 font-bold uppercase">Total</div>
                    </div>
                    <div class="p-4 bg-green-50 rounded-2xl">
                        <div class="text-2xl font-bold text-green-600">
                            <?php 
                            $completed = array_filter($reminders, function($r) { return $r['is_completed']; });
                            echo count($completed);
                            ?>
                        </div>
                        <div class="text-xs text-green-500 font-bold uppercase">Done</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
