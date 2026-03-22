<?php
require_once 'includes/bootstrap.php';
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

include 'includes/header.php';
?>

<main class="flex-grow container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Pest & Disease Control</h1>
            <p class="text-lg text-slate-500 max-w-2xl mx-auto">Identify plant problems instantly and get expert treatment advice to keep your garden healthy.</p>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-6 rounded-2xl mb-8">
                <div class="flex items-center gap-4 text-red-700">
                    <i class="fas fa-exclamation-circle text-2xl"></i>
                    <p class="font-bold"><?php echo htmlspecialchars($_SESSION['error']); ?></p>
                </div>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Identification Form -->
        <div class="bg-white p-8 rounded-3xl shadow-xl border border-slate-100 mb-12">
            <div class="flex items-center gap-4 mb-8">
                <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center text-red-600">
                    <i class="fas fa-bug text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-slate-900">Identify a Problem</h2>
            </div>

            <form action="process_pest_identification.php" method="POST" enctype="multipart/form-data" id="pestForm">
                <div class="mb-8">
                    <label for="pest_image" class="group flex flex-col items-center justify-center w-full h-80 border-4 border-slate-100 border-dashed rounded-3xl cursor-pointer bg-slate-50 hover:bg-red-50 hover:border-red-200 transition-all relative overflow-hidden">
                        <div id="upload-prompt" class="flex flex-col items-center justify-center py-10">
                            <div class="w-20 h-20 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-4 group-hover:scale-110 transition-all">
                                <i class="fas fa-camera text-3xl text-red-500"></i>
                            </div>
                            <p class="mb-2 text-xl text-slate-700 font-bold">Upload a photo of the issue</p>
                            <p class="text-slate-500">Focus on the affected leaves or stems</p>
                            <p class="mt-4 text-sm text-slate-400">PNG, JPG or GIF (MAX. 5MB)</p>
                        </div>
                        <input id="pest_image" type="file" class="hidden" name="pest_image" accept="image/*" required />
                        
                        <!-- Image Preview Container -->
                        <div id="imagePreviewContainer" class="absolute inset-0 hidden bg-white">
                            <img id="imagePreview" src="" alt="Preview" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 hover:opacity-100 transition-all">
                                <p class="text-white font-bold"><i class="fas fa-sync-alt mr-2"></i> Click to change</p>
                            </div>
                        </div>
                    </label>
                </div>
                <button type="submit" class="w-full bg-red-600 text-white py-5 rounded-2xl font-bold text-xl shadow-lg shadow-red-200 hover:bg-red-700 hover:-translate-y-1 transition-all" id="identifyBtn">
                    Diagnose Problem
                </button>
            </form>
        </div>

        <!-- Recent Identifications -->
        <div class="space-y-6">
            <h2 class="text-2xl font-bold text-slate-900 flex items-center gap-3">
                <i class="fas fa-history text-slate-400"></i> Recent Diagnoses
            </h2>
            
            <div class="text-center py-12 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                <p class="text-slate-500">Your recent pest identifications will appear here.</p>
            </div>
        </div>
    </div>
</main>

<script>
    document.getElementById('pest_image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const previewContainer = document.getElementById('imagePreviewContainer');
        const preview = document.getElementById('imagePreview');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                previewContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('pestForm').addEventListener('submit', function() {
        const btn = document.getElementById('identifyBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Diagnosing Issue...';
    });
</script>

<?php include 'includes/footer.php'; ?>
