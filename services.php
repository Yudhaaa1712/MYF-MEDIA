<?php
require_once 'config/database.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="pt-32 pb-16 bg-blue-600 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center text-white">
        <h2 class="text-xl md:text-2xl font-medium mb-2">Harga & Pilihan Paket</h2>
        <h1 class="text-3xl md:text-5xl font-bold mb-8">Jasa Pembuatan Website di Webzoo</h1>
        <div class="flex justify-center gap-4">
            <a href="#pricing" class="px-6 py-3 bg-red-500 hover:bg-red-600 rounded text-white font-bold transition-colors">Pilihan Paket</a>
            <a href="contact.php" class="px-6 py-3 bg-white text-blue-600 hover:bg-gray-100 rounded font-bold transition-colors">Konsultasi</a>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="bg-blue-600 text-white px-4 py-1 rounded text-sm font-bold uppercase tracking-wider">PAKET</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-4">Pilih Paket yang Cocok untuk Website Anda</h2>
            <p class="text-gray-500 mt-2">Sesuaikan dengan kebutuhan dan budget bisnis Anda</p>
        </div>

        <!-- Category: Landing Page -->
        <div class="mb-20">
            <div class="flex items-center justify-center mb-8">
                <span class="bg-blue-800 text-white px-6 py-2 rounded font-bold">Website Landing Page</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-t-4 border-yellow-400 flex flex-col">
                    <div class="p-6 flex-1">
                        <h3 class="text-xl font-bold text-blue-900 mb-2">Paket Hemat</h3>
                        <p class="text-sm text-gray-500 mb-4">Cocok untuk UMKM / Personal Branding</p>
                        <div class="text-3xl font-bold text-blue-600 mb-6">Rp. 500.000 <span class="text-sm text-gray-400 font-normal">/tahun</span></div>
                        
                        <ul class="space-y-3 text-sm text-gray-600 mb-8">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> 1 Halaman Website</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Gratis Domain .my.id</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Hosting 500MB</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> SSL Certificate (HTTPS)</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Mobile Friendly</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Tombol WhatsApp</li>
                        </ul>
                    </div>
                    <div class="p-6 bg-gray-50 border-t border-gray-100">
                        <a href="https://wa.me/6281234567890?text=Halo%20saya%20tertarik%20Paket%20Hemat" class="block w-full py-3 bg-red-500 hover:bg-red-600 text-white font-bold text-center rounded transition-colors">Pesan Sekarang</a>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-t-4 border-red-500 flex flex-col transform md:-translate-y-4 md:shadow-xl relative">
                    <div class="absolute top-0 right-0 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-bl">BEST SELLER</div>
                    <div class="p-6 flex-1">
                        <h3 class="text-xl font-bold text-blue-900 mb-2">UMKM</h3>
                        <p class="text-sm text-gray-500 mb-4">Pilihan terbaik untuk bisnis berkembang</p>
                        <div class="text-3xl font-bold text-blue-600 mb-6">Rp. 1.000.000 <span class="text-sm text-gray-400 font-normal">/tahun</span></div>
                        
                        <ul class="space-y-3 text-sm text-gray-600 mb-8">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Max 5 Halaman</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Gratis Domain .com</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Hosting 1GB</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> SSL Certificate</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Desain Premium</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> SEO Basic</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Integrasi Social Media</li>
                        </ul>
                    </div>
                    <div class="p-6 bg-gray-50 border-t border-gray-100">
                        <a href="https://wa.me/6281234567890?text=Halo%20saya%20tertarik%20Paket%20UMKM" class="block w-full py-3 bg-red-500 hover:bg-red-600 text-white font-bold text-center rounded transition-colors">Pesan Sekarang</a>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-t-4 border-blue-600 flex flex-col">
                    <div class="p-6 flex-1">
                        <h3 class="text-xl font-bold text-blue-900 mb-2">Paket Custom Landing</h3>
                        <p class="text-sm text-gray-500 mb-4">Desain eksklusif sesuai permintaan</p>
                        <div class="text-3xl font-bold text-blue-600 mb-6">Rp. 2.500.000 <span class="text-sm text-gray-400 font-normal">/tahun</span></div>
                        
                        <ul class="space-y-3 text-sm text-gray-600 mb-8">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Single Page (Long Scroll)</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Gratis Domain .com</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Hosting Unlimited</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Custom UI/UX Design</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Animasi Interaktif</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Fitur Chat WhatsApp</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Revisi 3x</li>
                        </ul>
                    </div>
                    <div class="p-6 bg-gray-50 border-t border-gray-100">
                        <a href="https://wa.me/6281234567890?text=Halo%20saya%20tertarik%20Paket%20Custom%20Landing" class="block w-full py-3 bg-red-500 hover:bg-red-600 text-white font-bold text-center rounded transition-colors">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category: Company Profile -->
        <div class="mb-20">
            <div class="flex items-center justify-center mb-8">
                <span class="bg-blue-800 text-white px-6 py-2 rounded font-bold">Website Company Profile</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-t-4 border-green-500 flex flex-col">
                    <div class="p-6 flex-1">
                        <h3 class="text-xl font-bold text-blue-900 mb-2">Paket Bisnis</h3>
                        <p class="text-sm text-gray-500 mb-4">Profil perusahaan profesional</p>
                        <div class="text-3xl font-bold text-blue-600 mb-6">Rp. 1.500.000 <span class="text-sm text-gray-400 font-normal">/tahun</span></div>
                        
                        <ul class="space-y-3 text-sm text-gray-600 mb-8">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> 5-7 Halaman</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Gratis Domain .com</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Hosting 2GB</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Email Bisnis (nama@perusahaan.com)</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Desain Korporat</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Google Maps Integration</li>
                        </ul>
                    </div>
                    <div class="p-6 bg-gray-50 border-t border-gray-100">
                        <a href="https://wa.me/6281234567890?text=Halo%20saya%20tertarik%20Paket%20Bisnis" class="block w-full py-3 bg-red-500 hover:bg-red-600 text-white font-bold text-center rounded transition-colors">Pesan Sekarang</a>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-t-4 border-blue-500 flex flex-col">
                    <div class="p-6 flex-1">
                        <h3 class="text-xl font-bold text-blue-900 mb-2">Paket Corporate</h3>
                        <p class="text-sm text-gray-500 mb-4">Untuk perusahaan skala menengah</p>
                        <div class="text-3xl font-bold text-blue-600 mb-6">Rp. 3.000.000 <span class="text-sm text-gray-400 font-normal">/tahun</span></div>
                        
                        <ul class="space-y-3 text-sm text-gray-600 mb-8">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> 10-15 Halaman</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Gratis Domain .com / .co.id</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Hosting 5GB</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> 5 Akun Email Bisnis</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Fitur Blog / Berita</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> SEO Optimization</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Backup Mingguan</li>
                        </ul>
                    </div>
                    <div class="p-6 bg-gray-50 border-t border-gray-100">
                        <a href="https://wa.me/6281234567890?text=Halo%20saya%20tertarik%20Paket%20Corporate" class="block w-full py-3 bg-red-500 hover:bg-red-600 text-white font-bold text-center rounded transition-colors">Pesan Sekarang</a>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-t-4 border-gray-800 flex flex-col">
                    <div class="p-6 flex-1">
                        <h3 class="text-xl font-bold text-blue-900 mb-2">Paket Enterprise</h3>
                        <p class="text-sm text-gray-500 mb-4">Solusi lengkap perusahaan besar</p>
                        <div class="text-3xl font-bold text-blue-600 mb-6">Rp. 5.000.000 <span class="text-sm text-gray-400 font-normal">/tahun</span></div>
                        
                        <ul class="space-y-3 text-sm text-gray-600 mb-8">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Unlimited Halaman</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Gratis Domain Premium</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Cloud Hosting 20GB</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Unlimited Email Bisnis</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Multi-Language Support</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Prioritas Support 24/7</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Keamanan Tingkat Lanjut</li>
                        </ul>
                    </div>
                    <div class="p-6 bg-gray-50 border-t border-gray-100">
                        <a href="https://wa.me/6281234567890?text=Halo%20saya%20tertarik%20Paket%20Enterprise" class="block w-full py-3 bg-red-500 hover:bg-red-600 text-white font-bold text-center rounded transition-colors">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category: Toko Online -->
        <div class="mb-20">
            <div class="flex items-center justify-center mb-8">
                <span class="bg-blue-800 text-white px-6 py-2 rounded font-bold">Website Toko Online</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-t-4 border-red-500 flex flex-col">
                    <div class="p-6 flex-1">
                        <h3 class="text-xl font-bold text-blue-900 mb-2">Paket Starter UMKM</h3>
                        <p class="text-sm text-gray-500 mb-4">Mulai jualan online sekarang</p>
                        <div class="text-3xl font-bold text-blue-600 mb-6">Rp. 2.500.000 <span class="text-sm text-gray-400 font-normal">/tahun</span></div>
                        
                        <ul class="space-y-3 text-sm text-gray-600 mb-8">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Max 50 Produk</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Gratis Domain .com</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Hosting 2GB</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Fitur Keranjang Belanja</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Integrasi Ongkir (JNE, J&T, dll)</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Laporan Penjualan Basic</li>
                        </ul>
                    </div>
                    <div class="p-6 bg-gray-50 border-t border-gray-100">
                        <a href="https://wa.me/6281234567890?text=Halo%20saya%20tertarik%20Paket%20Starter%20UMKM" class="block w-full py-3 bg-red-500 hover:bg-red-600 text-white font-bold text-center rounded transition-colors">Pesan Sekarang</a>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-t-4 border-blue-600 flex flex-col">
                    <div class="p-6 flex-1">
                        <h3 class="text-xl font-bold text-blue-900 mb-2">Paket Toko Bisnis</h3>
                        <p class="text-sm text-gray-500 mb-4">Fitur lengkap untuk toko berkembang</p>
                        <div class="text-3xl font-bold text-blue-600 mb-6">Rp. 5.500.000 <span class="text-sm text-gray-400 font-normal">/tahun</span></div>
                        
                        <ul class="space-y-3 text-sm text-gray-600 mb-8">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Unlimited Produk</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Gratis Domain .com</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Hosting 10GB</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Payment Gateway (Midtrans/Xendit)</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Fitur Member / Reseller</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Laporan Penjualan Lengkap</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Integrasi Marketplace (Opsional)</li>
                        </ul>
                    </div>
                    <div class="p-6 bg-gray-50 border-t border-gray-100">
                        <a href="https://wa.me/6281234567890?text=Halo%20saya%20tertarik%20Paket%20Toko%20Bisnis" class="block w-full py-3 bg-red-500 hover:bg-red-600 text-white font-bold text-center rounded transition-colors">Pesan Sekarang</a>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-t-4 border-gray-900 flex flex-col">
                    <div class="p-6 flex-1">
                        <h3 class="text-xl font-bold text-blue-900 mb-2">Paket Toko High</h3>
                        <p class="text-sm text-gray-500 mb-4">Performa maksimal untuk traffic tinggi</p>
                        <div class="text-3xl font-bold text-blue-600 mb-6">Rp. 7.500.000 <span class="text-sm text-gray-400 font-normal">/tahun</span></div>
                        
                        <ul class="space-y-3 text-sm text-gray-600 mb-8">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Dedicated Server VPS</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Unlimited Produk & Bandwidth</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Aplikasi Android (APK)</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Fitur Dropship</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Email Marketing Tools</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Prioritas Support VIP</li>
                        </ul>
                    </div>
                    <div class="p-6 bg-gray-50 border-t border-gray-100">
                        <a href="https://wa.me/6281234567890?text=Halo%20saya%20tertarik%20Paket%20Toko%20High" class="block w-full py-3 bg-red-500 hover:bg-red-600 text-white font-bold text-center rounded transition-colors">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category: Custom -->
        <div class="mb-20">
            <div class="flex items-center justify-center mb-8">
                <span class="bg-blue-800 text-white px-6 py-2 rounded font-bold">Website Custom / Portal Berita</span>
            </div>
            <div class="max-w-md mx-auto">
                <!-- Card 1 -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border-t-4 border-blue-600 flex flex-col">
                    <div class="p-6 flex-1">
                        <h3 class="text-xl font-bold text-blue-900 mb-2">Paket Custom / Portal</h3>
                        <p class="text-sm text-gray-500 mb-4">Sesuai kebutuhan spesifik Anda</p>
                        <div class="text-3xl font-bold text-blue-600 mb-6">Rp. Call Us <span class="text-sm text-gray-400 font-normal">/proyek</span></div>
                        
                        <ul class="space-y-3 text-sm text-gray-600 mb-8">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Sistem Informasi Sekolah / Kampus</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Portal Berita Online</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Booking System</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Sistem Manajemen Aset</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Custom Web Application</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mt-1 mr-2"></i> Konsultasi Teknis Mendalam</li>
                        </ul>
                    </div>
                    <div class="p-6 bg-gray-50 border-t border-gray-100">
                        <a href="https://wa.me/6281234567890?text=Halo%20saya%20tertarik%20Paket%20Custom" class="block w-full py-3 bg-red-500 hover:bg-red-600 text-white font-bold text-center rounded transition-colors">Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-blue-900">Pertanyaan Umum di Webzoo</h2>
        </div>
        
        <div class="space-y-4">
            <!-- FAQ 1 -->
            <div class="border border-gray-200 rounded-lg overflow-hidden">
                <button class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 flex justify-between items-center font-bold text-gray-800 focus:outline-none" onclick="toggleFaq('faq1')">
                    <span>Apakah harga sudah termasuk domain & hosting?</span>
                    <i class="fas fa-chevron-down text-blue-600"></i>
                </button>
                <div id="faq1" class="hidden px-6 py-4 bg-white text-gray-600">
                    Ya, semua paket kami (kecuali paket custom tertentu) sudah termasuk gratis domain (.com/.my.id) dan hosting untuk tahun pertama. Perpanjangan tahun berikutnya dikenakan biaya normal.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="border border-gray-200 rounded-lg overflow-hidden">
                <button class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 flex justify-between items-center font-bold text-gray-800 focus:outline-none" onclick="toggleFaq('faq2')">
                    <span>Berapa lama proses pengerjaan website?</span>
                    <i class="fas fa-chevron-down text-blue-600"></i>
                </button>
                <div id="faq2" class="hidden px-6 py-4 bg-white text-gray-600">
                    Waktu pengerjaan bervariasi tergantung paket. Untuk Landing Page sekitar 3-5 hari kerja, Company Profile 7-14 hari kerja, dan Toko Online 14-21 hari kerja setelah data materi kami terima lengkap.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="border border-gray-200 rounded-lg overflow-hidden">
                <button class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 flex justify-between items-center font-bold text-gray-800 focus:outline-none" onclick="toggleFaq('faq3')">
                    <span>Apakah saya bisa mengupdate konten sendiri?</span>
                    <i class="fas fa-chevron-down text-blue-600"></i>
                </button>
                <div id="faq3" class="hidden px-6 py-4 bg-white text-gray-600">
                    Tentu saja! Kami menggunakan CMS (Content Management System) yang user-friendly. Kami juga akan memberikan panduan/tutorial cara mengelola website Anda.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="border border-gray-200 rounded-lg overflow-hidden">
                <button class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 flex justify-between items-center font-bold text-gray-800 focus:outline-none" onclick="toggleFaq('faq4')">
                    <span>Apakah ada garansi jika terjadi error?</span>
                    <i class="fas fa-chevron-down text-blue-600"></i>
                </button>
                <div id="faq4" class="hidden px-6 py-4 bg-white text-gray-600">
                    Ya, kami memberikan garansi maintenance teknis selama 1 tahun (selama hosting aktif di kami). Jika ada error pada sistem website, kami akan perbaiki gratis.
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleFaq(id) {
    var element = document.getElementById(id);
    if (element.classList.contains('hidden')) {
        element.classList.remove('hidden');
    } else {
        element.classList.add('hidden');
    }
}
</script>

<!-- CTA Bottom -->
<section class="py-12 bg-blue-800 text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-2xl font-bold mb-6">Konsultasikan kebutuhan website bisnis Anda sekarang Gratis!</h2>
        <div class="flex justify-center gap-4">
            <a href="contact.php" class="px-8 py-3 bg-red-500 hover:bg-red-600 rounded font-bold transition-colors">Hubungi Kami</a>
            <a href="https://wa.me/6281234567890" class="px-8 py-3 bg-green-500 hover:bg-green-600 rounded font-bold transition-colors"><i class="fab fa-whatsapp mr-2"></i> Chat WhatsApp</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
