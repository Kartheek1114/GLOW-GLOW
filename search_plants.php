<?php
session_start();
require_once 'config/database.php';

$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$plants = [];

if (!empty($search)) {
    $stmt = $pdo->prepare("SELECT * FROM common_plants 
                          WHERE name LIKE :search 
                          OR scientific_name LIKE :search 
                          OR description LIKE :search 
                          LIMIT 10");
    $stmt->execute(['search' => "%$search%"]);
    $plants = $stmt->fetchAll();
}

include 'includes/header.php';
?>

<main class="flex-grow py-12">
    <div class="container mx-auto px-4">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">
                <i class="fas fa-search text-green-600"></i> Search Results
            </h1>
            <p class="text-gray-600">
                <?php if (!empty($search)): ?>
                    Showing results for "<?php echo htmlspecialchars($search); ?>"
                <?php else: ?>
                    Enter a plant name to search
                <?php endif; ?>
            </p>
        </div>

        <!-- Search Box -->
        <div class="max-w-xl mx-auto mb-8">
            <form action="" method="GET" class="flex gap-2">
                <input type="text" 
                       name="q" 
                       value="<?php echo htmlspecialchars($search); ?>" 
                       placeholder="Search for plants..." 
                       class="flex-1 px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition">
                    <i class="fas fa-search mr-2"></i> Search
                </button>
            </form>
        </div>

        <!-- Results -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($search)): ?>
                <div class="col-span-full text-center py-8">
                    <div class="bg-white p-8 rounded-lg shadow-sm max-w-md mx-auto">
                        <i class="fas fa-leaf text-5xl text-green-500 mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Start Your Search</h3>
                        <p class="text-gray-600">Enter a plant name to learn more about it</p>
                    </div>
                </div>
            <?php elseif (empty($plants)): ?>
                <div class="col-span-full text-center py-8">
                    <div class="bg-white p-8 rounded-lg shadow-sm max-w-md mx-auto">
                        <i class="fas fa-search text-5xl text-gray-400 mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">No Results Found</h3>
                        <p class="text-gray-600">Try searching with a different term</p>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($plants as $plant): ?>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition-all border-l-4 border-green-500">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            <?php echo htmlspecialchars($plant['name']); ?>
                            <?php if (!empty($plant['scientific_name'])): ?>
                                <span class="text-sm text-gray-500 italic">
                                    (<?php echo htmlspecialchars($plant['scientific_name']); ?>)
                                </span>
                            <?php endif; ?>
                        </h3>
                        <p class="text-gray-600 mb-4 line-clamp-2"><?php echo htmlspecialchars($plant['description']); ?></p>
                        
                        <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                            <div>
                                <p class="font-semibold text-gray-700">Light:</p>
                                <p class="text-gray-600"><?php echo htmlspecialchars($plant['light_requirements']); ?></p>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-700">Water:</p>
                                <p class="text-gray-600"><?php echo htmlspecialchars($plant['water_requirements']); ?></p>
                            </div>
                        </div>
                        
                        <button class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition" 
                                onclick='showPlantDetails(<?php echo json_encode($plant); ?>)'>
                            <i class="fas fa-info-circle mr-2"></i> View Details
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<!-- Plant Details Modal -->
<div id="plantModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-[2000] p-4">
    <div class="bg-white rounded-2xl p-8 max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-start mb-6">
            <h2 id="modalTitle" class="text-3xl font-extrabold text-gray-900"></h2>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <div id="modalContent" class="space-y-6 text-slate-600"></div>
    </div>
</div>

<script>
    function showPlantDetails(plant) {
        const modal = document.getElementById('plantModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalContent = document.getElementById('modalContent');
        
        modalTitle.innerHTML = `${plant.name} <span class="text-sm text-slate-400 font-normal italic">(${plant.scientific_name})</span>`;
        
        modalContent.innerHTML = `
            <div class="space-y-6">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">Description</h3>
                    <p class="text-lg">${plant.description}</p>
                </div>
                <div class="grid grid-cols-2 gap-6 bg-slate-50 p-6 rounded-2xl">
                    <div>
                        <h3 class="font-bold text-slate-900 mb-1">Light</h3>
                        <p>${plant.light_requirements}</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 mb-1">Water</h3>
                        <p>${plant.water_requirements}</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 mb-1">Temperature</h3>
                        <p>${plant.temperature_range}</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 mb-1">Growth</h3>
                        <p>${plant.growth_rate}</p>
                    </div>
                </div>
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">Care Guide</h3>
                    <p class="bg-green-50 text-green-800 p-4 rounded-xl border border-green-100">${plant.care_instructions}</p>
                </div>
            </div>
        `;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    
    function closeModal() {
        const modal = document.getElementById('plantModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto';
    }
    
    // Close modal when clicking outside
    document.getElementById('plantModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
</script>

<?php include 'includes/footer.php'; ?>