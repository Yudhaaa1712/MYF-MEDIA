<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $project_url = $_POST['project_url'];
    
    // Handle File Upload
    $image_url = $project['image_url']; // Default to existing image
    
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $target_dir = "../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES["image_file"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        // Allow certain file formats
        $allowed_types = array("jpg", "jpeg", "png", "gif", "webp");
        if (in_array($file_extension, $allowed_types)) {
            if (move_uploaded_file($_FILES["image_file"]["tmp_name"], $target_file)) {
                // Store path relative to root (without ../)
                $image_url = "uploads/" . $new_filename;
                
                // Optional: Delete old image if it exists and is not a placeholder
                if (file_exists("../" . $project['image_url']) && !empty($project['image_url'])) {
                    unlink("../" . $project['image_url']);
                }
            } else {
                $error = "Maaf, terjadi kesalahan saat mengupload file.";
            }
        } else {
            $error = "Maaf, hanya file JPG, JPEG, PNG, GIF, & WEBP yang diperbolehkan.";
        }
    }

    if (!isset($error)) {
        $stmt = $pdo->prepare("UPDATE projects SET title = ?, category = ?, description = ?, image_url = ?, project_url = ? WHERE id = ?");
        $stmt->execute([$title, $category, $description, $image_url, $project_url, $id]);
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Proyek - MYF CREATIVE</title>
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
                    <a href="dashboard.php" class="text-gray-600 hover:text-purple-600 font-medium text-sm">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white shadow-md rounded-lg p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Edit Proyek</h2>
            
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="title">Judul Proyek</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-purple-500" id="title" name="title" type="text" value="<?php echo htmlspecialchars($project['title']); ?>" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="category">Kategori</label>
                    <select class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-purple-500" id="category" name="category">
                        <option value="Website" <?php echo $project['category'] == 'Website' ? 'selected' : ''; ?>>Website</option>
                        <option value="Mobile App" <?php echo $project['category'] == 'Mobile App' ? 'selected' : ''; ?>>Mobile App</option>
                        <option value="UI/UX Design" <?php echo $project['category'] == 'UI/UX Design' ? 'selected' : ''; ?>>UI/UX Design</option>
                        <option value="Branding" <?php echo $project['category'] == 'Branding' ? 'selected' : ''; ?>>Branding</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="image_file">Upload Gambar Baru (Opsional)</label>
                    <?php if (!empty($project['image_url'])): ?>
                        <div class="mb-2">
                            <img src="../<?php echo htmlspecialchars($project['image_url']); ?>" alt="Current Image" class="h-20 w-auto rounded">
                            <p class="text-xs text-gray-500">Gambar saat ini</p>
                        </div>
                    <?php endif; ?>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-purple-500" id="image_file" name="image_file" type="file" accept="image/*">
                    <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="project_url">Link Website</label>
                    <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-purple-500" id="project_url" name="project_url" type="text" value="<?php echo htmlspecialchars($project['project_url'] ?? ''); ?>" placeholder="https://example.com">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="description">Deskripsi</label>
                    <textarea class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-purple-500" id="description" name="description" rows="4" required><?php echo htmlspecialchars($project['description']); ?></textarea>
                </div>

                <div class="flex items-center justify-end">
                    <button class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition-colors" type="submit">
                        Update Proyek
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>

</body>
</html>
