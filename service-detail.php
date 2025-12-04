<?php
require_once 'config/database.php';
include 'includes/header.php';

$slug = isset($_GET['s']) ? $_GET['s'] : '';

// Fetch Service Details
try {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE slug = ?");
    $stmt->execute([$slug]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$service) {
        // Redirect or show 404 if service not found
        echo "<script>window.location.href='services.php';</script>";
        exit;
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}

// Fetch Projects for this Service
try {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE category = ? ORDER BY created_at DESC");
    $stmt->execute([$service['project_category']]);
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $projects = [];
}
?>

<!-- Hero Section -->
<section class="pt-32 pb-20 bg-purple-600 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
    <div class="blob bg-pink-500 w-96 h-96 rounded-full top-0 right-0 -translate-y-1/2 translate-x-1/2 blur-3xl opacity-30"></div>
    <div class="blob bg-indigo-500 w-96 h-96 rounded-full bottom-0 left-0 translate-y-1/2 -translate-x-1/2 blur-3xl opacity-30"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">Portofolio <?php echo htmlspecialchars($service['title']); ?></h1>
        <p class="text-xl text-purple-100 max-w-3xl mx-auto">
            <?php echo htmlspecialchars($service['description']); ?>
        </p>
    </div>
</section>

<!-- Hero Image / Showcase -->
<section class="relative -mt-16 mb-20">
    <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-2xl shadow-2xl overflow-hidden bg-white border-4 border-white">
            <img src="<?php echo htmlspecialchars($service['hero_image']); ?>" alt="<?php echo htmlspecialchars($service['title']); ?> Showcase" class="w-full h-auto">
        </div>
    </div>
</section>

<!-- Projects Grid -->
<section class="py-10 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Hasil Karya Kami</h2>
            <p class="text-gray-500">Koleksi proyek <?php echo htmlspecialchars($service['title']); ?> terbaik.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (count($projects) > 0): ?>
                <?php foreach ($projects as $project): ?>
                <div class="group relative bg-gray-50 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100">
                    <!-- Long Screenshot Container -->
                    <div class="overflow-hidden h-[400px] relative">
                        <img src="<?php echo htmlspecialchars($project['image_url']); ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" class="w-full object-cover object-top transition-transform duration-[3s] ease-in-out group-hover:translate-y-[calc(-100%+400px)]">
                        
                        <!-- Overlay for non-hover state -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-50 group-hover:opacity-0 transition-opacity duration-300"></div>
                    </div>
                    
                    <div class="p-6 bg-white relative z-10">
                        <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p class="text-gray-500 text-sm line-clamp-2 mb-4"><?php echo htmlspecialchars($project['description']); ?></p>
                        <a href="#" class="inline-flex items-center text-purple-600 font-semibold hover:text-purple-700 text-sm">
                            Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-3 text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-300">
                    <div class="text-6xl text-gray-300 mb-4"><i class="fas fa-folder-open"></i></div>
                    <h3 class="text-xl font-medium text-gray-900 mb-2">Belum Ada Proyek</h3>
                    <p class="text-gray-500">Kami sedang menyiapkan portofolio untuk kategori ini.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-gray-900 text-white text-center">
    <div class="max-w-4xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Tertarik dengan Layanan Ini?</h2>
        <p class="text-gray-400 text-lg mb-8">Konsultasikan kebutuhan <?php echo htmlspecialchars($service['title']); ?> Anda bersama kami.</p>
        <a href="contact.php" class="px-8 py-4 rounded-full bg-white text-gray-900 font-bold hover:bg-purple-50 transition-colors">
            Hubungi Kami
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
