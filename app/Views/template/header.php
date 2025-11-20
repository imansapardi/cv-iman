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
        .skill-bar {
            transition: width 1s ease-in-out;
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