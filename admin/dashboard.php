<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle Project Deletion
if (isset($_GET['delete_project'])) {
    $id = $_GET['delete_project'];
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: dashboard.php");
    exit;
}

// Fetch Projects
$stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MYF CREATIVE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
    <!-- Topbar -->
    <header class="bg-white shadow-sm z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-900">MYF Admin</h1>
                </div>
                <div class="flex items-center space-x-8">
                    <nav class="hidden md:flex space-x-4">
                        <a href="dashboard.php" class="text-gray-900 font-bold hover:text-purple-600 transition-colors">Proyek</a>
                        <a href="testimonials.php" class="text-gray-500 hover:text-purple-600 font-medium transition-colors">Testimoni</a>
                        <a href="articles.php" class="text-gray-500 hover:text-purple-600 font-medium transition-colors">Artikel</a>
                    </nav>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600 text-sm">Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <a href="logout.php" class="text-red-600 hover:text-red-800 font-medium text-sm">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Portofolio</h2>
            <a href="add_project.php" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded inline-flex items-center transition-colors">
                <i class="fas fa-plus mr-2"></i> Tambah Proyek
            </a>
        </div>

        <!-- Projects Table -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Judul</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($projects as $project): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <img class="h-10 w-10 rounded object-cover" src="../<?php echo htmlspecialchars($project['image_url']); ?>" alt="">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($project['title']); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                <?php echo htmlspecialchars($project['category']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-500 truncate max-w-xs"><?php echo htmlspecialchars($project['description']); ?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="edit_project.php?id=<?php echo $project['id']; ?>" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
                            <a href="?delete_project=<?php echo $project['id']; ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>
