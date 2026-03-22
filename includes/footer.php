    <footer class="bg-slate-900 text-white py-12 mt-auto">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="assets/images/glowing-leaf-logo.png" alt="Grow-Glow" class="w-10">
                        <h3 class="text-2xl font-black tracking-tight">Grow-Glow</h3>
                    </div>
                    <p class="text-slate-400 text-lg max-w-md">Your ultimate plant care companion. Identify plants instantly, track their health, and get expert reminders to keep your home green and glowing.</p>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-widest text-slate-500 mb-6">Explore</h4>
                    <ul class="space-y-4">
                        <li><a href="home.php" class="text-slate-300 hover:text-white transition group flex items-center gap-2">
                            <span class="w-1 h-1 bg-green-500 rounded-full opacity-0 group-hover:opacity-100 transition-all"></span> Identify Plant
                        </a></li>
                        <li><a href="my_plants.php" class="text-slate-300 hover:text-white transition group flex items-center gap-2">
                            <span class="w-1 h-1 bg-green-500 rounded-full opacity-0 group-hover:opacity-100 transition-all"></span> My Collection
                        </a></li>
                        <li><a href="pest_identification.php" class="text-slate-300 hover:text-white transition group flex items-center gap-2">
                            <span class="w-1 h-1 bg-green-500 rounded-full opacity-0 group-hover:opacity-100 transition-all"></span> Pest Control
                        </a></li>
                        <li><a href="reminders.php" class="text-slate-300 hover:text-white transition group flex items-center gap-2">
                            <span class="w-1 h-1 bg-green-500 rounded-full opacity-0 group-hover:opacity-100 transition-all"></span> Care Guide
                        </a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-widest text-slate-500 mb-6">Get in Touch</h4>
                    <p class="text-slate-300 mb-2">plantcares03@gmail.com</p>
                    <p class="text-slate-300">+91 7380772342</p>
                    <div class="flex gap-4 mt-6">
                        <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center text-slate-400 hover:bg-green-600 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center text-slate-400 hover:bg-green-600 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center text-slate-400 hover:bg-green-600 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-800 mt-12 pt-8 flex flex-col md:row justify-between items-center gap-4 text-slate-500 text-sm">
                <p>&copy; <?php echo date('Y'); ?> Grow-Glow. Built for plant lovers.</p>
                <div class="flex gap-8">
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Common UI enhancements
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.navbar');
            if (window.scrollY > 20) {
                nav.style.boxShadow = '0 10px 30px rgba(0,0,0,0.05)';
                nav.style.padding = '0.5rem 0';
            } else {
                nav.style.boxShadow = 'none';
                nav.style.padding = '0.75rem 0';
            }
        });
    </script>
</body>
</html>