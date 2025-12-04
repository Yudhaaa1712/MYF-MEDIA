<?php
require_once 'config/database.php';
include 'includes/header.php';

// Fetch All Projects
try {
    $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC");
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $projects = [];
}
?>

<!-- Page Header -->
<section class="pt-32 pb-12 bg-purple-50 relative overflow-hidden">
    <div class="blob bg-pink-200 w-64 h-64 rounded-full bottom-0 left-0 translate-y-1/2 -translate-x-1/2 blur-3xl opacity-50"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Portofolio</h1>
        <p class="text-xl text-gray-500">Hasil karya terbaik kami untuk klien-klien hebat.</p>
    </div>
</section>

<!-- Portfolio Grid -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Filter (Optional - Visual Only for now) -->
        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <button class="px-6 py-2 rounded-full bg-purple-600 text-white font-medium shadow-lg shadow-purple-500/30">Semua</button>
            <button class="px-6 py-2 rounded-full bg-white text-gray-600 border border-gray-200 hover:bg-gray-50 font-medium transition-colors">Website</button>
            <button class="px-6 py-2 rounded-full bg-white text-gray-600 border border-gray-200 hover:bg-gray-50 font-medium transition-colors">Mobile App</button>
            <button class="px-6 py-2 rounded-full bg-white text-gray-600 border border-gray-200 hover:bg-gray-50 font-medium transition-colors">Branding</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 portfolio-gallery">
            <?php if (count($projects) > 0): ?>
                <?php foreach ($projects as $project): ?>
                <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col overflow-hidden">
                    <!-- Scrolling Image Container -->
                    <div class="relative overflow-hidden h-72 bg-gray-100">
                        <img src="<?php echo htmlspecialchars($project['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($project['title']); ?>" 
                             class="w-full object-cover object-top transition-transform duration-[5s] ease-linear group-hover:translate-y-[calc(-100%+18rem)] portfolio-image cursor-pointer"
                             style="height: auto; min-height: 100%;">
                    </div>

                    <div class="p-6 flex-1 flex flex-col">
                        <span class="text-xs font-semibold tracking-wider text-red-600 uppercase mb-2 block"><?php echo htmlspecialchars($project['category']); ?></span>
                        <h3 class="text-xl font-bold text-gray-900 mb-2"><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p class="text-gray-500 text-sm line-clamp-2 mb-4 flex-1"><?php echo htmlspecialchars($project['description']); ?></p>
                        
                        <?php if (!empty($project['project_url'])): ?>
                        <a href="<?php echo htmlspecialchars($project['project_url']); ?>" target="_blank" class="mt-auto w-full py-3 rounded-lg bg-red-600 text-white font-bold text-center hover:bg-red-700 transition-colors shadow-md flex items-center justify-center">
                            Lihat Website <i class="fas fa-external-link-alt ml-2"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500">Belum ada proyek yang ditambahkan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-gray-900 text-white text-center">
    <div class="max-w-4xl mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Punya Ide Proyek?</h2>
        <p class="text-gray-400 text-lg mb-8">Mari diskusikan bagaimana kami dapat membantu mewujudkan ide Anda.</p>
        <a href="contact.php" class="px-8 py-4 rounded-full bg-white text-gray-900 font-bold hover:bg-purple-50 transition-colors">
            Hubungi Kami
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
