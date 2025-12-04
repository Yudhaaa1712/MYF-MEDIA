<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: testimonials.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
$stmt->execute([$id]);
$testimonial = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$testimonial) {
    header("Location: testimonials.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $content = $_POST['content'];
    $rating = $_POST['rating'];
    
    // Handle File Upload
    $image_url = $testimonial['image_url'];
    
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $target_dir = "../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["image_file"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '_testi.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        $allowed_types = array("jpg", "jpeg", "png", "gif", "webp");
        if (in_array($file_extension, $allowed_types)) {
            if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file)) {
                $image_url = "uploads/" . $new_filename;
                
                if (file_exists("../" . $testimonial['image_url']) && !empty($testimonial['image_url'])) {
                    unlink("../" . $testimonial['image_url']);
                }
            }
        }
    }

    $stmt = $pdo->prepare("UPDATE testimonials SET name = ?, role = ?, content = ?, rating = ?, image_url = ? WHERE id = ?");
    $stmt->execute([$name, $role, $content, $rating, $image_url, $id]);
    header("Location: testimonials.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Testimoni - MYF Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Outfit', sans-serif; } </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        purple: {
                            50: '#fef2f4',
                            100: '#fde6e9',
                            200: '#fbd0d9',
                            300: '#f7aab9',
                            400: '#f2748f',
                            500: '#e63f66',
                            600: '#C11E38',
                            700: '#a0142d',
                            800: '#851429',
                            900: '#711527',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">

<div class="min-h-screen flex flex-col">
    <header class="bg-white shadow-sm z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-900">MYF Admin</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="testimonials.php" class="text-gray-600 hover:text-purple-600 font-medium text-sm">Kembali</a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white shadow-md rounded-lg p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Edit Testimoni</h2>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="name">Nama Klien</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-purple-500" id="name" name="name" type="text" value="<?php echo htmlspecialchars($testimonial['name']); ?>" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="role">Role / Perusahaan</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-purple-500" id="role" name="role" type="text" value="<?php echo htmlspecialchars($testimonial['role']); ?>" placeholder="Contoh: CEO PT Maju Jaya">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="rating">Rating</label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-purple-500" id="rating" name="rating">
                        <option value="5" <?php echo $testimonial['rating'] == 5 ? 'selected' : ''; ?>>⭐⭐⭐⭐⭐ (5)</option>
                        <option value="4" <?php echo $testimonial['rating'] == 4 ? 'selected' : ''; ?>>⭐⭐⭐⭐ (4)</option>
                        <option value="3" <?php echo $testimonial['rating'] == 3 ? 'selected' : ''; ?>>⭐⭐⭐ (3)</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="image_file">Foto Profil (Opsional)</label>
                    <?php if (!empty($testimonial['image_url'])): ?>
                        <div class="mb-2">
                            <img src="../<?php echo htmlspecialchars($testimonial['image_url']); ?>" alt="Current Image" class="h-16 w-16 rounded-full object-cover">
                            <p class="text-xs text-gray-500">Foto saat ini</p>
                        </div>
                    <?php endif; ?>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-purple-500" id="image_file" name="image_file" type="file" accept="image/*">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="content">Isi Testimoni</label>
                    <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-purple-500" id="content" name="content" rows="4" required><?php echo htmlspecialchars($testimonial['content']); ?></textarea>
                </div>

                <div class="flex items-center justify-end">
                    <button class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition-colors" type="submit">
                        Update Testimoni
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>

</body>
</html>
