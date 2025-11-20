<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Foto Profil - CV Iman Sapardy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">Upload Foto Profil</h2>
        
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($errors)): ?>
            <?php foreach($errors as $error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?= $error ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <form action="/upload-photo" method="post" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="foto">
                    Pilih Foto
                </label>
                <input 
                    type="file" 
                    name="foto" 
                    id="foto"
                    accept="image/*"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                >
                <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, WebP (Maks. 2MB)</p>
            </div>
            
            <div class="flex items-center justify-between">
                <a href="/" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    <i class="fas fa-upload mr-2"></i>Upload Foto
                </button>
            </div>
        </form>
        
        <!-- Preview Image -->
        <div class="mt-6 text-center">
            <img id="preview" class="hidden mx-auto w-32 h-32 rounded-full object-cover border-4 border-gray-200" src="#" alt="Preview">
        </div>
        
        <!-- Current Photo Info -->
        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Info:</h3>
            <p class="text-xs text-gray-600">
                • Foto akan disimpan sebagai <code>foto-iman.jpg</code><br>
                • Ukuran optimal: 400x400 pixels<br>
                • Format disarankan: JPG atau PNG<br>
                • Foto lama akan digantikan
            </p>
        </div>
    </div>

    <script>
        // Preview image sebelum upload
        document.getElementById('foto').addEventListener('change', function(e) {
            const preview = document.getElementById('preview');
            const file = e.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                
                reader.readAsDataURL(file);
            } else {
                preview.classList.add('hidden');
            }
        });
    </script>
</body>
</html>