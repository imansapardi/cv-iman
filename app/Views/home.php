<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'CV Iman Sapardy' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .profile-image {
            background: linear-gradient(45deg, #4F46E5, #7E22CE);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }
        .profile-image-inner {
            background: linear-gradient(135deg, #6366F1, #8B5CF6);
            box-shadow: inset 0 0 30px rgba(255, 255, 255, 0.2);
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes shimmer {
            0% { transform: translateX(-100%) skewX(-12deg); }
            100% { transform: translateX(200%) skewX(-12deg); }
        }
        .animate-shimmer {
            animation: shimmer 2s infinite;
        }
        
        /* Hover effects */
        .profile-image:hover {
            transform: scale(1.05);
            transition: transform 0.3s ease;
        }
        
        /* Glass morphism effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="text-2xl font-bold text-blue-600">
                    Iman Sapardy
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Home</a>
                    <a href="#pendidikan" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Pendidikan</a>
                    <a href="#pengalaman" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Pengalaman</a>
                    <a href="#keahlian" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Keahlian</a>
                    <a href="#portofolio" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Portofolio</a>
                    <a href="#contact" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Kontak</a>
                </div>
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section dengan Foto Profil -->
    <section id="home" class="gradient-bg text-white py-20">
        <div class="container mx-auto px-6 text-center">
            <!-- ========== BAGIAN FOTO PROFIL - EDIT DISINI ========== -->
            <div class="relative mb-8 mx-auto">
                <div class="w-48 h-48 mx-auto profile-image rounded-full p-2">
                    <?php if(isset($biodata['foto'])): ?>
                        <?php if(filter_var($biodata['foto'], FILTER_VALIDATE_URL)): ?>
                            <!-- JIKA FOTO DARI URL EXTERNAL -->
                            <img 
                                src="<?= $biodata['foto'] ?>" 
                                alt="<?= $biodata['nama'] ?>" 
                                class="w-full h-full rounded-full object-cover border-4 border-white/20"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            >
                            <div class="w-full h-full profile-image-inner rounded-full flex items-center justify-center relative overflow-hidden" style="display: none;">
                                <div class="text-white text-6xl font-bold tracking-wider">
                                    IS
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 transform translate-x-[-100%] animate-shimmer"></div>
                            </div>
                        <?php elseif(file_exists(ROOTPATH . 'public/uploads/profiles/' . $biodata['foto'])): ?>
                            <!-- JIKA ADA FILE FOTO LOKAL -->
                            <img 
                                src="/uploads/profiles/<?= $biodata['foto'] ?>" 
                                alt="<?= $biodata['nama'] ?>" 
                                class="w-full h-full rounded-full object-cover border-4 border-white/20"
                            >
                        <?php else: ?>
                            <!-- FALLBACK KE AVATAR JIKA FILE TIDAK DITEMUKAN -->
                            <div class="w-full h-full profile-image-inner rounded-full flex items-center justify-center relative overflow-hidden">
                                <div class="text-white text-6xl font-bold tracking-wider">
                                    IS
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 transform translate-x-[-100%] animate-shimmer"></div>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- DEFAULT AVATAR JIKA TIDAK ADA FOTO -->
                        <div class="w-full h-full profile-image-inner rounded-full flex items-center justify-center relative overflow-hidden">
                            <div class="text-white text-6xl font-bold tracking-wider">
                                IS
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 transform translate-x-[-100%] animate-shimmer"></div>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- Status online -->
                <div class="absolute bottom-6 right-6 w-6 h-6 bg-green-500 border-4 border-white rounded-full"></div>
            </div>
            <!-- ========== END BAGIAN FOTO PROFIL ========== -->

            <h1 class="text-5xl font-bold mb-4"><?= $biodata['nama'] ?></h1>
            <p class="text-xl mb-6 opacity-90"><?= $biodata['profesi'] ?></p>
            <p class="text-lg max-w-2xl mx-auto opacity-80 leading-relaxed">
                <?= $biodata['deskripsi'] ?>
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#contact" class="bg-white text-blue-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition-colors duration-300 inline-flex items-center justify-center">
                    <i class="fas fa-envelope mr-2"></i> Hubungi Saya
                </a>
                <a href="#portofolio" class="border-2 border-white text-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-blue-600 transition-colors duration-300 inline-flex items-center justify-center">
                    <i class="fas fa-briefcase mr-2"></i> Lihat Portofolio
                </a>
                   
                </a>
            </div>
        </div>
    </section>

    <!-- Pendidikan Section -->
    <section id="pendidikan" class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Riwayat Pendidikan</h2>
            
            <div class="max-w-4xl mx-auto">
                <div class="space-y-8">
                    <?php foreach($pendidikan as $edu): ?>
                    <div class="bg-gray-50 rounded-lg shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition-shadow duration-300">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-start">
                            <div class="flex-1">
                                <h3 class="text-2xl font-semibold text-gray-800 mb-2">
                                    <?= $edu['institusi'] ?>
                                </h3>
                                <p class="text-lg text-gray-600 mb-2">
                                    <?= $edu['jenjang'] ?><?= $edu['jurusan'] ? ' - ' . $edu['jurusan'] : '' ?>
                                </p>
                                <p class="text-gray-500 mb-4">
                                    <?= $edu['tahun_mulai'] ?> - <?= $edu['tahun_selesai'] ?? 'Sekarang' ?>
                                </p>
                                <?php if($edu['deskripsi']): ?>
                                    <p class="text-gray-700"><?= $edu['deskripsi'] ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="mt-4 md:mt-0 md:ml-6">
                                <span class="inline-block bg-blue-500 text-white px-4 py-2 rounded-full text-sm font-semibold">
                                    <?= $edu['tahun_selesai'] ? 'Lulus' : 'Sedang Berjalan' ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Pengalaman Section -->
    <section id="pengalaman" class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Pengalaman</h2>
            
            <div class="max-w-4xl mx-auto">
                <div class="space-y-8">
                    <?php foreach($pengalaman as $exp): ?>
                    <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-shadow duration-300">
                        <div class="flex flex-col md:flex-row md:justify-between md:items-start">
                            <div class="flex-1">
                                <h3 class="text-2xl font-semibold text-gray-800 mb-2">
                                    <?= $exp['posisi'] ?>
                                </h3>
                                <p class="text-lg text-gray-600 mb-2">
                                    <?= $exp['perusahaan'] ?>
                                </p>
                                <p class="text-gray-500 mb-4">
                                    <?= $exp['tahun_mulai'] ?> - <?= $exp['tahun_selesai'] ?? 'Sekarang' ?>
                                </p>
                                <?php if($exp['deskripsi']): ?>
                                    <p class="text-gray-700"><?= $exp['deskripsi'] ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Keahlian Section -->
    <section id="keahlian" class="py-16 bg-white">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Keahlian & Skills</h2>
            
            <div class="max-w-6xl mx-auto">
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach($keahlian as $skill): ?>
                    <div class="bg-gray-50 rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">
                            <?= $skill['nama_keahlian'] ?>
                        </h3>
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 rounded-full text-sm font-medium 
                                <?= $skill['tingkat'] == 'Pemula' ? 'bg-yellow-100 text-yellow-800' : '' ?>
                                <?= $skill['tingkat'] == 'Menengah' ? 'bg-blue-100 text-blue-800' : '' ?>
                                <?= $skill['tingkat'] == 'Lanjutan' ? 'bg-green-100 text-green-800' : '' ?>
                                <?= $skill['tingkat'] == 'Expert' ? 'bg-purple-100 text-purple-800' : '' ?>">
                                <?= $skill['tingkat'] ?>
                            </span>
                            <?php if($skill['kategori']): ?>
                                <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded">
                                    <?= $skill['kategori'] ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="h-2 rounded-full 
                                <?= $skill['tingkat'] == 'Pemula' ? 'bg-yellow-500 w-1/4' : '' ?>
                                <?= $skill['tingkat'] == 'Menengah' ? 'bg-blue-500 w-1/2' : '' ?>
                                <?= $skill['tingkat'] == 'Lanjutan' ? 'bg-green-500 w-3/4' : '' ?>
                                <?= $skill['tingkat'] == 'Expert' ? 'bg-purple-500 w-full' : '' ?>">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Portofolio Section -->
    <section id="portofolio" class="py-16 bg-gray-50">
        <div class="container mx-auto px-6">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Portofolio</h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach($portofolio as $portfolio): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <div class="h-48 bg-gradient-to-r from-blue-400 to-purple-500 flex items-center justify-center">
                        <i class="fas fa-laptop-code text-6xl text-white/80"></i>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3"><?= $portfolio['judul'] ?></h3>
                        <p class="text-gray-600 mb-4"><?= $portfolio['deskripsi'] ?></p>
                        
                        <?php if($portfolio['teknologi']): ?>
                            <div class="mb-4">
                                <span class="text-sm font-medium text-gray-500">Teknologi:</span>
                                <p class="text-sm text-gray-700"><?= $portfolio['teknologi'] ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="flex space-x-4">
                            <?php if($portfolio['link_demo'] && $portfolio['link_demo'] != '#'): ?>
                                <a href="<?= $portfolio['link_demo'] ?>" 
                                   class="flex-1 bg-blue-500 text-white text-center py-2 rounded-lg hover:bg-blue-600 transition-colors">
                                    <i class="fas fa-external-link-alt mr-2"></i>Demo
                                </a>
                            <?php endif; ?>
                            
                            <?php if($portfolio['link_github']): ?>
                                <a href="<?= $portfolio['link_github'] ?>" 
                                   class="flex-1 bg-gray-800 text-white text-center py-2 rounded-lg hover:bg-gray-900 transition-colors">
                                    <i class="fab fa-github mr-2"></i>GitHub
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-gray-800 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">Iman Sapardy</h3>
                    <p class="text-gray-300">Frontend Developer & Mahasiswa Teknik Informatika</p>
                    <div class="mt-4">
                        <a href="/upload-photo" class="text-blue-400 hover:text-blue-300 text-sm inline-flex items-center">
                          
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <div class="space-y-2">
                        <p class="flex items-center text-gray-300">
                            <i class="fas fa-envelope mr-3"></i>
                            <?= $biodata['email'] ?>
                        </p>
                        <p class="flex items-center text-gray-300">
                            <i class="fas fa-phone mr-3"></i>
                            <?= $biodata['telepon'] ?>
                        </p>
                        <p class="flex items-center text-gray-300">
                            <i class="fas fa-map-marker-alt mr-3"></i>
                            <?= $biodata['alamat'] ?>
                        </p>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Sosial Media</h4>
                    <div class="flex space-x-4">
                        <a href="<?= $biodata['github_url'] ?>" 
                           class="text-gray-300 hover:text-white transition-colors">
                            <i class="fab fa-github text-2xl"></i>
                        </a>
                        <a href="<?= $biodata['linkedin_url'] ?>" 
                           class="text-gray-300 hover:text-white transition-colors">
                            <i class="fab fa-linkedin text-2xl"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <div class="space-y-2">
                        <a href="#home" class="block text-gray-300 hover:text-white transition-colors">Home</a>
                        <a href="#pendidikan" class="block text-gray-300 hover:text-white transition-colors">Pendidikan</a>
                        <a href="#portofolio" class="block text-gray-300 hover:text-white transition-colors">Portofolio</a>
                        
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Iman Sapardy Lumban Gaol. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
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

        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const nav = document.querySelector('nav .hidden.md\\:flex');
            if (nav) {
                nav.classList.toggle('hidden');
                nav.classList.toggle('flex');
                nav.classList.toggle('flex-col');
                nav.classList.toggle('absolute');
                nav.classList.toggle('top-16');
                nav.classList.toggle('left-0');
                nav.classList.toggle('right-0');
                nav.classList.toggle('bg-white');
                nav.classList.toggle('p-4');
                nav.classList.toggle('space-y-4');
                nav.classList.toggle('shadow-lg');
            }
        });

        // Animasi shimmer untuk foto profil
        const shimmer = document.querySelector('.animate-shimmer');
        if (shimmer) {
            setInterval(() => {
                shimmer.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    shimmer.style.transition = 'none';
                    shimmer.style.transform = 'translateX(-100%)';
                    setTimeout(() => {
                        shimmer.style.transition = 'transform 2s ease-in-out';
                        shimmer.style.transform = 'translateX(100%)';
                    }, 50);
                }, 2000);
            }, 4000);
        }
    </script>
</body>
</html>