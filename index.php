<?php
require_once 'config/database.php';
include 'includes/header.php';

// Fetch Projects
try {
    $stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 6");
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch Testimonials
    $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 3");
    $testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch Articles
    $stmt = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 3");
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $projects = [];
    $testimonials = [];
    $articles = [];
}
?>

<!-- Hero Section -->
<section class="pt-32 pb-20 lg:pt-40 lg:pb-32 overflow-hidden bg-gradient-to-b from-red-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
            <div class="w-full lg:w-1/2 text-center lg:text-left z-10">
                <span class="inline-block py-1 px-3 rounded-full bg-red-100 text-red-600 text-sm font-semibold mb-6 border border-red-200">
                    Jasa Pembuatan Website Pekanbaru
                </span>
                <h1 class="text-5xl lg:text-7xl font-bold text-gray-900 tracking-tight mb-6 leading-tight">
                   Jasa Pembuatan Website Terbaik
                </h1>
                <p class="text-lg text-gray-600 mb-8 leading-relaxed max-w-lg mx-auto lg:mx-0">
                   Jangkau lebih luas calon konsumen Anda secara Online, dan tingkatkan kredibilitas bisnis Anda dengan Website dan Visual  profesional
                </p>
                <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                    <a href="contact.php" class="px-8 py-4 rounded-full bg-red-600 text-white font-bold text-lg hover:bg-red-700 hover:shadow-lg hover:shadow-red-500/30 transition-all transform hover:-translate-y-1">
                       <i class="fas fa-phone"></i> Konsultasi Gratis
                    </a>
                    <a href="portfolio.php" class="px-8 py-4 rounded-full bg-white text-gray-700 font-bold text-lg border border-gray-200 hover:border-red-200 hover:bg-red-50 transition-all">
                        Lihat Portofolio
                    </a>
                </div>
            </div>
            
            <div class="w-full lg:w-1/2 relative">
                <div class="absolute inset-0 bg-gradient-to-tr from-red-100 to-transparent rounded-full filter blur-3xl opacity-50 animate-pulse"></div>
                <img src="assets/images/hero.png" alt="Hero Illustration" class="relative z-10 w-full drop-shadow-2xl transform hover:scale-105 transition-duration-500">
                <!-- Floating Elements -->
                <div class="absolute top-10 right-10 bg-white p-4 rounded-2xl shadow-xl z-20 animate-bounce delay-700">
                    <i class="fas fa-chart-line text-red-600 text-2xl"></i>
                </div>
                <div class="absolute bottom-10 left-10 bg-white p-4 rounded-2xl shadow-xl z-20 animate-bounce">
                    <i class="fas fa-code text-red-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Banner Section -->
<section class="py-12 bg-red-600 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="text-center md:text-left mb-6 md:mb-0">
                <h2 class="text-3xl font-bold text-white mb-2">Portofolio</h2>
            </div>
            <a href="portfolio.php" class="inline-flex items-center px-6 py-3 rounded-full bg-white text-red-600 font-bold hover:bg-red-50 transition-colors">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Portfolio Grid (Overlapping) -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 -mt-24 relative z-20 portfolio-gallery">
            <?php if (count($projects) > 0): ?>
                <?php foreach ($projects as $project): ?>
                <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 flex flex-col">
                    <!-- Scrolling Image Container -->
                    <div class="relative overflow-hidden h-72 bg-gray-100">
                        <img src="<?php echo htmlspecialchars($project['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($project['title']); ?>" 
                             class="w-full object-cover object-top transition-transform duration-[18s] ease-linear group-hover:translate-y-[calc(-100%+18rem)] portfolio-image cursor-pointer"
                             style="height: auto; min-height: 100%;">
                    </div>
                    
                    <div class="p-6 flex-1 flex flex-col">
                        <span class="text-xs font-bold text-red-600 uppercase tracking-wider mb-2 block"><?php echo htmlspecialchars($project['category']); ?></span>
                        <h3 class="text-lg font-bold text-gray-900 mb-2"><?php echo htmlspecialchars($project['title']); ?></h3>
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
                <!-- Fallback -->
                <div class="col-span-3 text-center py-12 bg-white rounded-2xl shadow-sm">
                    <p class="text-gray-500">Belum ada portofolio.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>



<!-- Testimonials -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-red-600 font-semibold tracking-wider uppercase text-sm">Testimoni</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Testimoni Dari Klien Kami</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php if (count($testimonials) > 0): ?>
                <?php foreach ($testimonials as $testi): ?>
                <div class="bg-white border border-gray-100 p-8 rounded-2xl shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex items-center mb-4">
                        <?php if($testi['image_url']): ?>
                            <img src="<?php echo htmlspecialchars($testi['image_url']); ?>" alt="User" class="w-10 h-10 rounded-full mr-4 object-cover">
                        <?php else: ?>
                            <div class="w-10 h-10 rounded-full mr-4 bg-gray-200 flex items-center justify-center text-gray-500"><i class="fas fa-user"></i></div>
                        <?php endif; ?>
                        <div>
                            <h4 class="font-bold text-gray-900"><?php echo htmlspecialchars($testi['name']); ?></h4>
                            <?php if($testi['role']): ?>
                                <p class="text-xs text-gray-500"><?php echo htmlspecialchars($testi['role']); ?></p>
                            <?php endif; ?>
                            <div class="text-yellow-400 text-sm mt-1">
                                <?php for($i=0; $i<$testi['rating']; $i++) echo '<i class="fas fa-star"></i>'; ?>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"<?php echo htmlspecialchars($testi['content']); ?>"</p>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-3 text-center py-8 text-gray-500">Belum ada testimoni.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Clients -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-2xl font-bold text-gray-900">Our Clients</h2>
        </div>
        <div class="flex flex-wrap justify-center gap-8 md:gap-16 opacity-60 grayscale hover:grayscale-0 transition-all duration-500">
            <i class="fab fa-google text-4xl"></i>
            <i class="fab fa-amazon text-4xl"></i>
            <i class="fab fa-microsoft text-4xl"></i>
            <i class="fab fa-spotify text-4xl"></i>
            <i class="fab fa-airbnb text-4xl"></i>
            <i class="fab fa-uber text-4xl"></i>
        </div>
    </div>
</section>

<!-- Articles -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Artikel Menarik</h2>
            <p class="text-gray-500">Wawasan terbaru seputar dunia digital dan bisnis.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php if (count($articles) > 0): ?>
                <?php foreach ($articles as $article): ?>
                <div class="group rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 bg-white">
                    <img src="<?php echo htmlspecialchars($article['image_url']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <span class="text-xs font-bold text-red-600 mb-2 block uppercase"><?php echo htmlspecialchars($article['category']); ?></span>
                        <h3 class="text-lg font-bold text-gray-900 mb-3 group-hover:text-red-600 transition-colors line-clamp-2"><?php echo htmlspecialchars($article['title']); ?></h3>
                        <a href="#" class="text-sm text-gray-500 hover:text-red-600">Baca Selengkapnya</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-3 text-center py-8 text-gray-500">Belum ada artikel.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA Bottom -->
<section class="py-20 bg-red-600 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
    <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
        <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">Konsultasikan kebutuhan website Anda sekarang. Gratis ! </h2>
        <a href="contact.php" class="inline-block px-10 py-4 bg-white text-red-600 font-bold rounded-full hover:bg-green-400 transition-colors shadow-lg">
           <i class="fas fa-phone"></i> Contact Us
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
