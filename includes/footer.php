<footer class="bg-white border-t border-gray-100 pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <!-- Brand -->
            <div class="col-span-1 md:col-span-1">
                <a href="index.php" class="mb-4 block">
                   <H6 class="font-bold text-2xl">PKU <span class="gradient-text">WEBSITE</span></H6>
                </a>
                <p class="text-gray-500 leading-relaxed mb-6">
                    Mewujudkan ide kreatif Anda menjadi solusi digital yang memukau dan fungsional.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 hover:bg-purple-600 hover:text-white transition-all">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 hover:bg-purple-600 hover:text-white transition-all">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-purple-50 flex items-center justify-center text-purple-600 hover:bg-purple-600 hover:text-white transition-all">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>

            <!-- Links -->
            <div>
                <h3 class="text-gray-900 font-bold mb-6">Perusahaan</h3>
                <ul class="space-y-3">
                    <li><a href="about.php" class="text-gray-500 hover:text-purple-600 transition-colors">Tentang Kami</a></li>
                    <li><a href="services.php" class="text-gray-500 hover:text-purple-600 transition-colors">Layanan</a></li>
                    <li><a href="portfolio.php" class="text-gray-500 hover:text-purple-600 transition-colors">Portofolio</a></li>
                    <li><a href="#" class="text-gray-500 hover:text-purple-600 transition-colors">Karir</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div>
                <h3 class="text-gray-900 font-bold mb-6">Layanan</h3>
                <ul class="space-y-3">
                    <li><a href="service-detail.php?s=web-development" class="text-gray-500 hover:text-purple-600 transition-colors">Web Development</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-gray-900 font-bold mb-6">Kontak</h3>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <i class="fas fa-map-marker-alt mt-1.5 text-purple-600 mr-3"></i>
                        <span class="text-gray-500">Jl. Kreatif No. 123, Jakarta Selatan, Indonesia</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-envelope text-purple-600 mr-3"></i>
                        <span class="text-gray-500">hello@myfcreative.com</span>
                    </li>
                    <li class="flex items-center">
                        <i class="fas fa-phone text-purple-600 mr-3"></i>
                        <span class="text-gray-500">+62 812 3456 7890</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-8 flex flex-col md:flex-row justify-between items-center">
            <p class="text-gray-400 text-sm mb-4 md:mb-0">
                &copy; <?php echo date('Y'); ?> PKU Website. All rights reserved.
            </p>
            <div class="flex space-x-6 text-sm text-gray-400">
                <a href="#" class="hover:text-purple-600">Privacy Policy</a>
                <a href="#" class="hover:text-purple-600">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
<script src="https://cdnjs.cloudflare.com/ajax/libs/viewerjs/1.11.6/viewer.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const galleries = document.querySelectorAll('.portfolio-gallery');
        galleries.forEach(gallery => {
            new Viewer(gallery, {
                toolbar: {
                    zoomIn: 1,
                    zoomOut: 1,
                    oneToOne: 1,
                    reset: 1,
                    prev: 1,
                    play: {
                        show: 1,
                        size: 'large',
                    },
                    next: 1,
                    rotateLeft: 1,
                    rotateRight: 1,
                    flipHorizontal: 1,
                    flipVertical: 1,
                },
                filter(image) {
                    return image.classList.contains('portfolio-image');
                },
                viewed() {
                    // Optional: Custom logic when image is viewed
                }
            });
        });
    });
</script>
</body>
</html>
