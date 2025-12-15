<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section id="home" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
    <div class="absolute inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-50 to-white"></div>
        <div class="absolute top-0 right-0 -translate-y-12 translate-x-12 blur-3xl opacity-30">
            <div class="aspect-[1155/678] w-[72.1875rem] bg-gradient-to-tr from-emerald-200 to-sky-200 clip-path-polygon"></div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-8">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-600 text-sm font-medium">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    Layanan Kesehatan Terpercaya
                </div>
                <h1 class="text-5xl lg:text-6xl font-bold tracking-tight text-slate-900 leading-tight">
                    Kesehatan Anda Adalah <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-500 to-sky-500">Prioritas Kami</span>
                </h1>
                <p class="text-lg text-slate-600 leading-relaxed max-w-lg">
                    Kami menghadirkan layanan kesehatan modern dengan fasilitas premium dan tim dokter spesialis berpengalaman untuk memberikan perawatan terbaik bagi Anda dan keluarga.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#contact" class="btn-primary text-center">Buat Janji Temu</a>
                    <a href="#services" class="btn-outline text-center">Lihat Layanan</a>
                </div>
                <div class="pt-8 flex items-center gap-8 text-slate-500">
                    <div class="flex items-center gap-2">
                        <i data-lucide="users" class="w-5 h-5 text-emerald-500"></i>
                        <span class="text-sm font-medium">10k+ Pasien</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i data-lucide="award" class="w-5 h-5 text-emerald-500"></i>
                        <span class="text-sm font-medium">15+ Tahun Pengalaman</span>
                    </div>
                </div>
            </div>
            <div class="relative lg:h-[600px] rounded-3xl overflow-hidden shadow-2xl shadow-slate-200 border border-slate-100 bg-white">
                 <img src="https://images.unsplash.com/photo-1638202993928-7267aad84c31?q=80&w=1000&auto=format&fit=crop" alt="Modern Clinic Team" class="object-cover w-full h-full hover:scale-105 transition-transform duration-700">
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="py-24 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl font-bold text-slate-900 mb-4">Layanan Unggulan</h2>
            <p class="text-slate-600">Kami menyediakan berbagai layanan kesehatan komprehensif dengan dukungan teknologi medis terkini.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="glass-card p-8 rounded-2xl hover:-translate-y-2 transition-transform duration-300 group">
                <div class="w-14 h-14 bg-sky-50 rounded-xl flex items-center justify-center text-sky-500 mb-6 group-hover:bg-sky-500 group-hover:text-white transition-colors">
                    <i data-lucide="stethoscope" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Pemeriksaan Umum</h3>
                <p class="text-slate-500 leading-relaxed">Pemeriksaan kesehatan menyeluruh untuk deteksi dini dan pencegahan penyakit.</p>
            </div>

            <!-- Service 2 -->
            <div class="glass-card p-8 rounded-2xl hover:-translate-y-2 transition-transform duration-300 group">
                <div class="w-14 h-14 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-500 mb-6 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                    <i data-lucide="heart" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Spesialis Jantung</h3>
                <p class="text-slate-500 leading-relaxed">Layanan konsultasi dan pemeriksaan jantung dengan peralatan diagnostik modern.</p>
            </div>

            <!-- Service 3 -->
            <div class="glass-card p-8 rounded-2xl hover:-translate-y-2 transition-transform duration-300 group">
                <div class="w-14 h-14 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-500 mb-6 group-hover:bg-indigo-500 group-hover:text-white transition-colors">
                    <i data-lucide="baby" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Kesehatan Anak</h3>
                <p class="text-slate-500 leading-relaxed">Perawatan kesehatan khusus untuk bayi dan anak dengan dokter spesialis anak.</p>
            </div>
             <!-- Service 4 -->
             <div class="glass-card p-8 rounded-2xl hover:-translate-y-2 transition-transform duration-300 group">
                <div class="w-14 h-14 bg-rose-50 rounded-xl flex items-center justify-center text-rose-500 mb-6 group-hover:bg-rose-500 group-hover:text-white transition-colors">
                    <i data-lucide="activity" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Laboratorium</h3>
                <p class="text-slate-500 leading-relaxed">Fasilitas laboratorium lengkap untuk hasil diagnosa yang akurat dan cepat.</p>
            </div>

            <!-- Service 5 -->
            <div class="glass-card p-8 rounded-2xl hover:-translate-y-2 transition-transform duration-300 group">
                <div class="w-14 h-14 bg-amber-50 rounded-xl flex items-center justify-center text-amber-500 mb-6 group-hover:bg-amber-500 group-hover:text-white transition-colors">
                    <i data-lucide="smile" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Kesehatan Gigi</h3>
                <p class="text-slate-500 leading-relaxed">Perawatan gigi estetik dan kesehatan mulut oleh dokter gigi profesional.</p>
            </div>

            <!-- Service 6 -->
            <div class="glass-card p-8 rounded-2xl hover:-translate-y-2 transition-transform duration-300 group">
                <div class="w-14 h-14 bg-teal-50 rounded-xl flex items-center justify-center text-teal-500 mb-6 group-hover:bg-teal-500 group-hover:text-white transition-colors">
                    <i data-lucide="eye" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Spesialis Mata</h3>
                <p class="text-slate-500 leading-relaxed">Pemeriksaan dan perawatan kesehatan mata dengan teknologi laser terkini.</p>
            </div>
        </div>
    </div>
</section>

<!-- Doctors Section -->
<section id="doctors" class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-4">
            <div class="max-w-2xl">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Tim Dokter Spesialis</h2>
                <p class="text-slate-600">Didukung oleh tim dokter berpengalaman yang berdedikasi untuk memberikan pelayanan terbaik.</p>
            </div>
            <a href="#" class="text-emerald-600 font-semibold hover:text-emerald-700 flex items-center gap-2">
                Lihat Semua Dokter <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Doctor 1 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                <div class="h-64 bg-slate-200 relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?q=80&w=800&auto=format&fit=crop" alt="dr. Sarah Wijaya" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-slate-900">dr. Sarah Wijaya</h3>
                    <p class="text-emerald-600 text-sm font-medium mb-4">Spesialis Jantung</p>
                    <div class="flex items-center gap-1 text-amber-400 text-sm mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <button onclick="showSchedule('dr. Sarah Wijaya', 'Spesialis Jantung', ['Senin - Rabu: 09:00 - 14:00', 'Kamis - Jumat: 13:00 - 17:00'])" class="w-full py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition-colors text-sm font-medium">Lihat Jadwal Praktek</button>
                </div>
            </div>

            <!-- Doctor 2 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                <div class="h-64 bg-slate-200 relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?q=80&w=800&auto=format&fit=crop" alt="dr. Budi Santoso" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-slate-900">dr. Budi Santoso</h3>
                    <p class="text-emerald-600 text-sm font-medium mb-4">Spesialis Anak</p>
                    <div class="flex items-center gap-1 text-amber-400 text-sm mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <button onclick="showSchedule('dr. Budi Santoso', 'Spesialis Anak', ['Senin - Jumat: 08:00 - 12:00', 'Sabtu: 09:00 - 13:00'])" class="w-full py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition-colors text-sm font-medium">Lihat Jadwal Praktek</button>
                </div>
            </div>

            <!-- Doctor 3 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                <div class="h-64 bg-slate-200 relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1594824476967-48c8b964273f?q=80&w=800&auto=format&fit=crop" alt="dr. Amanda Putri" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-slate-900">dr. Amanda Putri</h3>
                    <p class="text-emerald-600 text-sm font-medium mb-4">Dokter Gigi</p>
                    <div class="flex items-center gap-1 text-amber-400 text-sm mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>     
                    </div>
                    <button onclick="showSchedule('dr. Amanda Putri', 'Dokter Gigi', ['Senin - Rabu: 15:00 - 20:00', 'Sabtu: 10:00 - 15:00'])" class="w-full py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition-colors text-sm font-medium">Lihat Jadwal Praktek</button>
                </div>
            </div>

            <!-- Doctor 4 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                <div class="h-64 bg-slate-200 relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?q=80&w=800&auto=format&fit=crop" alt="dr. Hendra Gunawan" class="object-cover w-full h-full group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-slate-900">dr. Hendra Gunawan</h3>
                    <p class="text-emerald-600 text-sm font-medium mb-4">Spesialis Penyakit Dalam</p>
                    <div class="flex items-center gap-1 text-amber-400 text-sm mb-4">
                        <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    </div>
                    <button onclick="showSchedule('dr. Hendra Gunawan', 'Spesialis Penyakit Dalam', ['Selasa - Kamis: 10:00 - 16:00'])" class="w-full py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition-colors text-sm font-medium">Lihat Jadwal Praktek</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-24 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <div class="absolute -top-4 -left-4 w-24 h-24 bg-emerald-100 rounded-full -z-10"></div>
                <div class="absolute -bottom-4 -right-4 w-32 h-32 bg-sky-100 rounded-full -z-10"></div>
                <div class="rounded-3xl overflow-hidden shadow-2xl h-[500px] bg-slate-100 relative group">
                     <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=1000&auto=format&fit=crop" alt="Fasilitas Klinik" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-700">
                </div>
            </div>
            <div>
                <h2 class="text-3xl font-bold text-slate-900 mb-6">Fasilitas Modern & Nyaman</h2>
                <p class="text-slate-600 leading-relaxed mb-6">
                    Klinik Modern Care didirikan dengan visi untuk memberikan layanan kesehatan berkualitas tinggi yang mudah diakses oleh masyarakat. Kami mengutamakan kenyamanan pasien dengan desain interior yang menenangkan dan fasilitas medis berstandar internasional.
                </p>
                <ul class="space-y-4 mb-8">
                    <li class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <span class="text-slate-700">Ruang tunggu yang luas dan nyaman</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <span class="text-slate-700">Peralatan medis teknologi terbaru</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <span class="text-slate-700">Sistem rekam medis digital terintegrasi</span>
                    </li>
                </ul>
                <a href="#" class="text-emerald-600 font-semibold hover:text-emerald-700">Pelajari Lebih Lanjut &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section id="testimonials" class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl font-bold text-slate-900 mb-4">Apa Kata Pasien Kami</h2>
            <p class="text-slate-600">Kepercayaan pasien adalah prioritas kami. Berikut adalah pengalaman mereka bersama Klinik Modern Care.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 relative">
                <i data-lucide="quote" class="w-10 h-10 text-emerald-100 absolute top-6 right-6"></i>
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-slate-200 rounded-full flex items-center justify-center text-slate-400 font-bold">
                        JD
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">John Doe</h4>
                        <p class="text-sm text-slate-500">Pasien Umum</p>
                    </div>
                </div>
                <p class="text-slate-600 leading-relaxed">"Pelayanan yang sangat luar biasa! Dokter dan perawatnya sangat ramah dan profesional. Fasilitasnya juga sangat bersih dan modern."</p>
                <div class="flex text-amber-400 mt-4 gap-1">
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 relative">
                <i data-lucide="quote" class="w-10 h-10 text-emerald-100 absolute top-6 right-6"></i>
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-slate-200 rounded-full flex items-center justify-center text-slate-400 font-bold">
                        JS
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">Jane Smith</h4>
                        <p class="text-sm text-slate-500">Ibu Rumah Tangga</p>
                    </div>
                </div>
                <p class="text-slate-600 leading-relaxed">"Saya sangat puas dengan layanan dokter anak di sini. Penjelasannya detail dan sangat sabar menghadapi anak saya. Terima kasih Modern Care!"</p>
                <div class="flex text-amber-400 mt-4 gap-1">
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 relative">
                <i data-lucide="quote" class="w-10 h-10 text-emerald-100 absolute top-6 right-6"></i>
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 bg-slate-200 rounded-full flex items-center justify-center text-slate-400 font-bold">
                        AH
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">Ahmad Hidayat</h4>
                        <p class="text-sm text-slate-500">Wiraswasta</p>
                    </div>
                </div>
                <p class="text-slate-600 leading-relaxed">"Proses pendaftaran cepat dan tidak ribet. Ruang tunggunya nyaman sekali. Sangat merekomendasikan klinik ini untuk keluarga."</p>
                <div class="flex text-amber-400 mt-4 gap-1">
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Appointment Section -->
<section id="contact" class="py-24 bg-slate-900 relative overflow-hidden">
    <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/3 w-96 h-96 bg-emerald-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/3 w-96 h-96 bg-sky-500/20 rounded-full blur-3xl"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-white mb-4">Buat Janji Temu</h2>
            <p class="text-slate-400">Isi formulir di bawah ini untuk menjadwalkan konsultasi dengan dokter kami.</p>
        </div>

        <div class="bg-white/10 backdrop-blur-lg border border-white/10 rounded-3xl p-8 md:p-12 shadow-2xl">
            <form class="space-y-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300">Nama Lengkap</label>
                        <input type="text" class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors" placeholder="Masukkan nama anda">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300">Nomor Telepon</label>
                        <input type="tel" class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors" placeholder="0812...">
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300">Pilih Layanan</label>
                        <select class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors">
                            <option>Pemeriksaan Umum</option>
                            <option>Spesialis Jantung</option>
                            <option>Kesehatan Anak</option>
                            <option>Dokter Gigi</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-300">Tanggal</label>
                        <input type="date" class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium text-slate-300">Keluhan / Pesan</label>
                    <textarea class="w-full px-4 py-3 bg-slate-800/50 border border-slate-700 rounded-xl text-white focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-colors h-32" placeholder="Jelaskan keluhan anda..."></textarea>
                </div>
                <button type="submit" class="w-full btn-primary py-4 text-lg shadow-emerald-500/25">Kirim Permintaan</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- Schedule Modal -->
<div id="scheduleModal" class="fixed inset-0 z-[100] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity opacity-0" id="modalBackdrop"></div>

    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <!-- Modal Panel -->
            <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" id="modalPanel">
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-emerald-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i data-lucide="calendar" class="h-6 w-6 text-emerald-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg font-semibold leading-6 text-slate-900" id="modalDoctorName">Nama Dokter</h3>
                            <p class="text-sm text-emerald-600 font-medium mb-4" id="modalDoctorSpecialty">Spesialis</p>
                            
                            <div class="mt-4">
                                <h4 class="text-sm font-semibold text-slate-900 mb-2">Jadwal Praktek:</h4>
                                <ul class="space-y-2 text-sm text-slate-600 bg-slate-50 p-4 rounded-lg" id="modalScheduleList">
                                    <!-- Schedule items will be injected here -->
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                    <button type="button" onclick="closeSchedule()" class="inline-flex w-full justify-center rounded-lg bg-emerald-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-500 sm:ml-3 sm:w-auto transition-colors">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const modal = document.getElementById('scheduleModal');
    const backdrop = document.getElementById('modalBackdrop');
    const panel = document.getElementById('modalPanel');
    const doctorNameEl = document.getElementById('modalDoctorName');
    const doctorSpecialtyEl = document.getElementById('modalDoctorSpecialty');
    const scheduleListEl = document.getElementById('modalScheduleList');

    function showSchedule(name, specialty, schedules) {
        // Populate data
        doctorNameEl.textContent = name;
        doctorSpecialtyEl.textContent = specialty;
        
        scheduleListEl.innerHTML = '';
        schedules.forEach(schedule => {
            const li = document.createElement('li');
            li.className = 'flex items-center gap-2';
            li.innerHTML = `<i data-lucide="clock" class="w-4 h-4 text-emerald-500"></i> <span>${schedule}</span>`;
            scheduleListEl.appendChild(li);
        });
        
        // Re-initialize icons for new elements
        lucide.createIcons();

        // Show modal
        modal.classList.remove('hidden');
        
        // Animate in
        setTimeout(() => {
            backdrop.classList.remove('opacity-0');
            panel.classList.remove('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
            panel.classList.add('opacity-100', 'translate-y-0', 'sm:scale-100');
        }, 10);
    }

    function closeSchedule() {
        // Animate out
        backdrop.classList.add('opacity-0');
        panel.classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
        panel.classList.add('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');

        // Hide after animation
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }

    // Close on backdrop click
    modal.addEventListener('click', (e) => {
        if (e.target === backdrop || e.target.closest('.fixed.inset-0.z-10') === e.target) {
            closeSchedule();
        }
    });
</script>
