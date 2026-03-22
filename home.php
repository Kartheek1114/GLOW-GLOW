<?php 
require_once 'includes/bootstrap.php';

// Redirect to index.php if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

include 'includes/header.php'; 
?>

<main class="flex-grow">
    <!-- Hero Section -->
    <section class="relative bg-white overflow-hidden py-12 lg:py-20">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-center gap-12">
                <div class="lg:w-1/2 text-center lg:text-left">
                    <h1 class="text-5xl lg:text-6xl font-extrabold text-slate-900 mb-6 leading-tight">
                        Welcome to <span class="text-green-600">Grow-Glow</span>
                    </h1>
                    <p class="text-xl text-slate-600 mb-8 max-w-xl">
                        Your ultimate plant care companion. Identify plants instantly, track their care, and get personalized reminders to keep your green friends thriving.
                    </p>

                    <!-- Plant Search Box -->
                    <div class="max-w-xl mb-8">
                        <form action="search_plants.php" method="GET" class="flex gap-2">
                            <input type="text" 
                                   name="q" 
                                   placeholder="Search for plants..." 
                                   class="flex-1 px-6 py-4 rounded-2xl border-2 border-slate-100 focus:border-green-500 focus:outline-none transition-all text-lg shadow-sm">
                            <button type="submit" class="bg-green-600 text-white px-8 py-4 rounded-2xl hover:bg-green-700 transition-all text-lg font-bold shadow-lg shadow-green-200">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>

                    <div class="flex flex-wrap justify-center lg:justify-start gap-4">
                        <button onclick="scrollToUpload()" class="bg-green-600 text-white px-8 py-4 rounded-2xl font-bold text-lg hover:bg-green-700 transition-all shadow-lg shadow-green-200">
                            Identify Plant Now
                        </button>
                        <a href="my_plants.php" class="bg-white text-slate-700 border-2 border-slate-100 px-8 py-4 rounded-2xl font-bold text-lg hover:bg-slate-50 transition-all">
                            My Collection
                        </a>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-green-100 rounded-full blur-3xl opacity-30"></div>
                        <img src="assets/images/Screenshot 2025-04-22 023508.png" 
                             alt="Grow-Glow Hero" 
                             class="relative rounded-3xl shadow-2xl w-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-16 bg-slate-50">
        <div class="container mx-auto px-4">
            <?php if (isset($_SESSION['error'])): ?>
                <div class="max-w-4xl mx-auto mb-12 bg-red-50 border-l-4 border-red-500 p-6 rounded-2xl">
                    <div class="flex items-center gap-4">
                        <i class="fas fa-exclamation-circle text-red-500 text-2xl"></i>
                        <div>
                            <p class="font-bold text-red-800">Something went wrong</p>
                            <p class="text-red-700"><?php echo htmlspecialchars($_SESSION['error']); ?></p>
                        </div>
                    </div>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <div class="flex flex-col lg:flex-row gap-12">
                <!-- Features List -->
                <div class="lg:w-1/2 space-y-6">
                    <h2 class="text-3xl font-extrabold text-slate-900 mb-8">What can you do?</h2>
                    
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all">
                        <div class="flex gap-4">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-green-600 flex-shrink-0">
                                <i class="fas fa-camera text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-slate-800 mb-2">Instant Identification</h3>
                                <p class="text-slate-600">Snap a photo and let our AI tell you exactly what plant you have and how to care for it.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all">
                        <div class="flex gap-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 flex-shrink-0">
                                <i class="fas fa-tint text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-slate-800 mb-2">Watering Reminders</h3>
                                <p class="text-slate-600">Never let your plants go thirsty again with smart schedules tailored to each species.</p>
                                <a href="reminders.php" class="inline-block mt-3 text-green-600 font-bold hover:underline">Set reminders →</a>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-all">
                        <div class="flex gap-4">
                            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center text-red-600 flex-shrink-0">
                                <i class="fas fa-bug text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-slate-800 mb-2">Pest Diagnosis</h3>
                                <p class="text-slate-600">Identify common plant diseases and pests instantly and get expert treatment advice.</p>
                                <a href="pest_identification.php" class="inline-block mt-3 text-green-600 font-bold hover:underline">Check for pests →</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Upload Section -->
                <div class="lg:w-1/2">
                    <div id="upload-section" class="bg-white p-8 rounded-3xl shadow-xl border border-slate-100">
                        <h2 class="text-3xl font-extrabold text-slate-900 mb-8 text-center">Identify Your Plant</h2>
                        <form action="process_upload.php" method="POST" enctype="multipart/form-data" id="plantForm">
                            <div class="mb-8">
                                <label for="plant_image" class="group flex flex-col items-center justify-center w-full h-80 border-4 border-slate-100 border-dashed rounded-3xl cursor-pointer bg-slate-50 hover:bg-green-50 hover:border-green-200 transition-all relative overflow-hidden">
                                    <div id="upload-prompt" class="flex flex-col items-center justify-center py-10">
                                        <div class="w-20 h-20 bg-white rounded-2xl shadow-sm flex items-center justify-center mb-4 group-hover:scale-110 transition-all">
                                            <i class="fas fa-cloud-upload-alt text-3xl text-green-500"></i>
                                        </div>
                                        <p class="mb-2 text-xl text-slate-700 font-bold">Drop your image here</p>
                                        <p class="text-slate-500">or click to browse from device</p>
                                        <p class="mt-4 text-sm text-slate-400">PNG, JPG or GIF (MAX. 5MB)</p>
                                    </div>
                                    <input id="plant_image" type="file" class="hidden" name="plant_image" accept="image/*" required />
                                    
                                    <!-- Image Preview Container -->
                                    <div id="imagePreviewContainer" class="absolute inset-0 hidden bg-white">
                                        <img id="imagePreview" src="" alt="Preview" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 hover:opacity-100 transition-all">
                                            <p class="text-white font-bold"><i class="fas fa-sync-alt mr-2"></i> Click to change</p>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <button type="submit" class="w-full bg-green-600 text-white py-5 rounded-2xl font-bold text-xl shadow-lg shadow-green-200 hover:bg-green-700 hover:-translate-y-1 transition-all active:translate-y-0" id="identifyBtn">
                                Identify This Plant
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
<script>
    // Image preview functionality
    document.getElementById('plant_image').addEventListener('change', function(e) {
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

    // Add loading state
    document.getElementById('plantForm').addEventListener('submit', function() {
        const btn = document.getElementById('identifyBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Analyzing Plant...';
    });

    function scrollToUpload() {
        document.getElementById('upload-section').scrollIntoView({ 
            behavior: 'smooth',
            block: 'center'
        });
    }
</script>
