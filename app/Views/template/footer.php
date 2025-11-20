    <!-- Footer -->
    <footer id="contact" class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">Iman Sapardy</h3>
                    <p class="text-gray-300">Frontend Developer & Mahasiswa Teknik Informatika</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <div class="space-y-2">
                        <p class="flex items-center text-gray-300">
                            <i class="fas fa-envelope mr-3"></i>
                            <?= $biodata['email'] ?? 'imansapardy@email.com' ?>
                        </p>
                        <p class="flex items-center text-gray-300">
                            <i class="fas fa-phone mr-3"></i>
                            <?= $biodata['telepon'] ?? '+62 812-3456-7890' ?>
                        </p>
                        <p class="flex items-center text-gray-300">
                            <i class="fas fa-map-marker-alt mr-3"></i>
                            <?= $biodata['alamat'] ?? 'Sukabumi, Jawa Barat' ?>
                        </p>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Sosial Media</h4>
                    <div class="flex space-x-4">
                        <a href="<?= $biodata['github_url'] ?? 'https://github.com/imansapardy' ?>" 
                           class="text-gray-300 hover:text-white transition-colors">
                            <i class="fab fa-github text-2xl"></i>
                        </a>
                        <a href="<?= $biodata['linkedin_url'] ?? 'https://linkedin.com/in/imansapardy' ?>" 
                           class="text-gray-300 hover:text-white transition-colors">
                            <i class="fab fa-linkedin text-2xl"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Iman Sapardy Lumban Gaol. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            alert('Menu mobile akan ditambahkan dengan JavaScript lebih lanjut');
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>