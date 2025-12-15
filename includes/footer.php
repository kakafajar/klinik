<!-- Footer -->
<footer class="bg-slate-900 text-slate-300 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            <!-- Brand -->
            <div class="space-y-6">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center text-white">
                        <i data-lucide="plus" class="w-6 h-6"></i>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-white">Modern<span class="text-emerald-500">Care</span></span>
                </div>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Menghadirkan layanan kesehatan premium dengan teknologi terkini dan tenaga medis profesional untuk kenyamanan dan kesehatan Anda.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-all duration-300">
                        <i data-lucide="facebook" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-all duration-300">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-slate-800 flex items-center justify-center hover:bg-emerald-500 hover:text-white transition-all duration-300">
                        <i data-lucide="twitter" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white font-semibold text-lg mb-6">Tautan Cepat</h3>
                <ul class="space-y-4 text-sm">
                    <li><a href="#home" class="hover:text-emerald-400 transition-colors">Beranda</a></li>
                    <li><a href="#services" class="hover:text-emerald-400 transition-colors">Layanan Kami</a></li>
                    <li><a href="#doctors" class="hover:text-emerald-400 transition-colors">Tim Dokter</a></li>
                    <li><a href="#about" class="hover:text-emerald-400 transition-colors">Tentang Klinik</a></li>
                    <li><a href="#contact" class="hover:text-emerald-400 transition-colors">Buat Janji</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-white font-semibold text-lg mb-6">Hubungi Kami</h3>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 text-emerald-500 mt-0.5"></i>
                        <span>Jl. Kesehatan No. 123, Jakarta Selatan, Indonesia</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i data-lucide="phone" class="w-5 h-5 text-emerald-500"></i>
                        <span>+62 21 5555 8888</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i data-lucide="mail" class="w-5 h-5 text-emerald-500"></i>
                        <span>info@moderncare.id</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i data-lucide="clock" class="w-5 h-5 text-emerald-500"></i>
                        <span>Senin - Sabtu: 08:00 - 20:00</span>
                    </li>
                </ul>
            </div>

            <!-- Maps -->
            <div>
                <h3 class="text-white font-semibold text-lg mb-6">Lokasi</h3>
                <div class="rounded-xl overflow-hidden h-48 bg-slate-800 relative group">
                    <!-- Placeholder for map iframe -->
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126907.08661007765!2d106.789158!3d-6.2293867!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%20Selatan%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1645523456789!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" class="grayscale group-hover:grayscale-0 transition-all duration-500 opacity-80 group-hover:opacity-100"></iframe>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-800 mt-16 pt-8 text-center text-sm text-slate-500">
            <p>&copy; 2024 Klinik Modern Care. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script>
    // Initialize Lucide Icons
    lucide.createIcons();

    // Mobile Menu Toggle
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });

    // Navbar Scroll Effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 10) {
            navbar.classList.add('shadow-sm');
        } else {
            navbar.classList.remove('shadow-sm');
        }
    });
</script>
</body>
</html>
