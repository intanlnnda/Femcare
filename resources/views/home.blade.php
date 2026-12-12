@extends('layouts.app')

@section('title', 'FemCare — Sahabat Kesehatan Reproduksi & Edukasi KB Modern')

@section('content')
@auth
    <div class="bg-[#fdeef2] border-b border-[#fce1e7] py-2.5 px-4 text-center text-xs font-semibold text-[#b84365] flex items-center justify-center gap-2">
        <i data-lucide="info" class="w-4 h-4"></i>
        <span>Anda sedang melihat <strong>Beranda Publik FemCare</strong>.</span>
        <a href="{{ route('dashboard') }}" class="underline font-bold hover:text-[#9f3352] flex items-center gap-1 ml-1">
            <span>Kembali ke Dashboard Member</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </a>
    </div>
@endauth

<!-- Hero Section with subtle glowing radial background -->
<section class="relative overflow-hidden hero-gradient pt-12 pb-20 lg:pt-16 lg:pb-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left Column: Copy & CTAs -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <!-- Top Trust Pill -->
                <div class="inline-flex items-center gap-2 bg-white/95 backdrop-blur-md px-4 py-1.5 rounded-full border border-[#fce1e7] shadow-xs text-xs font-bold text-[#b84365]">
                    <span class="w-2 h-2 rounded-full bg-[#b84365] animate-ping"></span>
                    <span>Platform Edukasi & Manajemen Kontrasepsi #1 di Indonesia</span>
                </div>

                <!-- Main Heading -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.15]">
                    Pahami & Kelola <span class="bg-gradient-to-r from-[#b84365] via-[#d46387] to-purple-600 bg-clip-text text-transparent">Pilihan KB Anda</span> Bersama Ahlinya.
                </h1>

                <!-- Subtitle -->
                <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    Setiap tubuh wanita unik. Temukan metode kontrasepsi yang paling sesuai dengan kondisi kesehatan, fase menyusui, dan rencana keluarga Anda melalui asesmen medis interaktif serta bimbingan langsung dokter spesialis dan bidan terverifikasi.
                </p>

                <!-- Action CTAs -->
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                    <a href="{{ route('assessment.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-7 py-4 rounded-2xl bg-[#b84365] hover:bg-[#9f3352] text-white font-bold text-base shadow-lg shadow-[#b84365]/25 hover:shadow-xl hover:scale-[1.02] transition-all">
                        <i data-lucide="play-circle" class="w-5 h-5 text-amber-300"></i>
                        <span>Mulai Tes "KB Apa yang Cocok?"</span>
                    </a>

                    <a href="{{ route('consultation.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-2xl bg-white text-slate-800 hover:text-[#b84365] hover:bg-[#fff0f3] font-bold text-base border border-[#fce1e7] shadow-xs hover:shadow-md transition">
                        <i data-lucide="stethoscope" class="w-5 h-5 text-[#b84365]"></i>
                        <span>Konsultasi Dokter / Bidan</span>
                    </a>
                </div>

                <!-- Proof Counters -->
                <div class="pt-6 grid grid-cols-3 gap-4 border-t border-rose-200/50 max-w-lg mx-auto lg:mx-0">
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $totalMethods }}+</div>
                        <div class="text-xs text-slate-500 font-medium">Metode KB Lengkap</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $totalExperts }}+</div>
                        <div class="text-xs text-slate-500 font-medium">Dokter & Bidan SIP</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900">99.2%</div>
                        <div class="text-xs text-slate-500 font-medium">Kepuasan Pasien</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Visual Showcase -->
            <div class="lg:col-span-5 relative">
                <!-- Floating Glow Circles -->
                <div class="absolute -top-10 -right-10 w-72 h-72 bg-rose-200/50 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-10 -left-10 w-72 h-72 bg-purple-200/40 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative bg-white/90 backdrop-blur-xl rounded-3xl p-6 sm:p-8 border border-white/80 shadow-2xl shadow-rose-200/50 space-y-6">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold">
                                <i data-lucide="activity" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Asesmen Cerdas FemCare</h3>
                                <p class="text-xs text-slate-500">Standar Medis WHO MEC & BKKBN</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                            <i data-lucide="check" class="w-3 h-3"></i> Valid
                        </span>
                    </div>

                    <!-- Mini Interactive Card Simulation -->
                    <div class="space-y-3">
                        <div class="p-3.5 rounded-2xl bg-rose-50/70 border border-rose-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center text-xs font-bold">1</div>
                                <span class="text-xs font-semibold text-slate-800">Sedang menyusui bayi < 6 bulan?</span>
                            </div>
                            <span class="text-xs font-bold text-rose-600 bg-white px-2 py-0.5 rounded-lg shadow-2xs">Ya, ASI Eksklusif</span>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-purple-50/70 border border-purple-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-purple-600 text-white flex items-center justify-center text-xs font-bold">2</div>
                                <span class="text-xs font-semibold text-slate-800">Rencana kehamilan berikutnya?</span>
                            </div>
                            <span class="text-xs font-bold text-purple-600 bg-white px-2 py-0.5 rounded-lg shadow-2xs">Jeda > 3 Tahun</span>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-xs font-bold">3</div>
                                <span class="text-xs font-semibold text-slate-800">Gaya hidup & kedisiplinan</span>
                            </div>
                            <span class="text-xs font-bold text-emerald-600 bg-white px-2 py-0.5 rounded-lg shadow-2xs">Praktis Tanpa Harian</span>
                        </div>
                    </div>

                    <!-- Output Preview Pill -->
                    <div class="pt-2">
                        <div class="p-4 rounded-2xl bg-gradient-to-r from-rose-500 to-pink-600 text-white shadow-md space-y-2">
                            <div class="flex justify-between items-center text-xs">
                                <span class="font-bold tracking-wide uppercase text-rose-100">Hasil Kecocokan Tertinggi:</span>
                                <span class="bg-white/20 font-extrabold px-2 py-0.5 rounded-full">98% Cocok</span>
                            </div>
                            <div class="text-base font-extrabold">IUD Tembaga (Copper T) / Implan KB</div>
                            <div class="text-xs text-rose-100 leading-snug">
                                100% aman untuk produksi ASI dan memberikan proteksi jangka panjang tanpa membebani rutinitas harian.
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('assessment.index') }}" class="block text-center text-xs font-bold text-rose-600 hover:text-rose-700 hover:underline">
                        Coba Kuesioner Sekarang Secara Gratis →
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Active Reminder / Upcoming Alert Bar for Logged-In User -->
@auth
    @if($upcomingReminder)
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 relative z-20">
        <div class="p-4 sm:p-5 rounded-3xl bg-white border-2 border-rose-200 shadow-xl shadow-rose-100/50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-rose-200">
                    <i data-lucide="bell-ring" class="w-6 h-6 animate-bounce"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md">Pengingat Jadwal KB Anda</span>
                        <span class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($upcomingReminder->schedule_date)->isoFormat('dddd, D MMMM Y') }}</span>
                    </div>
                    <h4 class="text-base font-bold text-slate-900">{{ $upcomingReminder->title }}</h4>
                    <p class="text-xs text-slate-600">{{ $upcomingReminder->notes ?: 'Pastikan tepat waktu agar proteksi kontrasepsi Anda tetap optimal.' }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 w-full sm:w-auto">
                <form action="{{ route('schedules.toggle', $upcomingReminder->id) }}" method="POST" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center justify-center gap-1.5">
                        <i data-lucide="check" class="w-4 h-4"></i> Tandai Sudah Dilakukan
                    </button>
                </form>
                <a href="{{ route('schedules.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition">
                    Lihat Kalender
                </a>
            </div>
        </div>
    </section>
    @endif
@endauth

<!-- 6 Core Feature Grid -->
<section class="py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-14">
            <span class="text-xs font-extrabold uppercase tracking-widest text-rose-600 bg-rose-50 px-3 py-1 rounded-full">Fitur Lengkap FemCare</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Semua Kebutuhan KB dalam Satu Sentuhan</h2>
            <p class="text-slate-600 text-base">
                Dirancang khusus dengan pendekatan empati, ilmiah, dan praktis untuk mendampingi setiap tahap kesehatan reproduksi wanita.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            <!-- Feature 1: Jadwal & Pengingat KB -->
            <a href="{{ route('schedules.index') }}" class="group bg-white p-7 rounded-3xl border border-rose-100 shadow-sm hover:shadow-xl hover:border-rose-300 femcare-card-hover block">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-rose-500 to-pink-500 text-white flex items-center justify-center shadow-md shadow-rose-200 group-hover:scale-110 transition-transform mb-5">
                    <i data-lucide="calendar-clock" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 group-hover:text-rose-600 transition-colors">📅 Jadwal & 🔔 Pengingat KB</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Atur jadwal suntik berkala, minum pil harian, hingga jadwal kontrol IUD/Implan. Dilengkapi fitur tunda, notifikasi, dan rekam selesai.
                </p>
                <div class="mt-4 flex items-center gap-1.5 text-xs font-bold text-rose-600">
                    <span>Buka Jadwal & Pengingat</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>

            <!-- Feature 2: Tes KB Apa yang Cocok -->
            <a href="{{ route('assessment.index') }}" class="group bg-white p-7 rounded-3xl border border-amber-100 shadow-sm hover:shadow-xl hover:border-amber-300 femcare-card-hover block">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-500 text-white flex items-center justify-center shadow-md shadow-amber-200 group-hover:scale-110 transition-transform mb-5">
                    <i data-lucide="sparkles" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 group-hover:text-amber-600 transition-colors">🧠 Tes “KB Apa yang Cocok?”</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Kuesioner klinis terarah berdasarkan kriteria dokter/bidan. Menghasilkan skor kecocokan persentase dan alasan medis untuk bahan konsultasi.
                </p>
                <div class="mt-4 flex items-center gap-1.5 text-xs font-bold text-amber-600">
                    <span>Mulai Tes Sekarang</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>

            <!-- Feature 3: Ensiklopedia Informasi KB -->
            <a href="{{ route('methods.index') }}" class="group bg-white p-7 rounded-3xl border border-rose-100 shadow-sm hover:shadow-xl hover:border-rose-300 femcare-card-hover block">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-pink-500 to-rose-600 text-white flex items-center justify-center shadow-md shadow-pink-200 group-hover:scale-110 transition-transform mb-5">
                    <i data-lucide="book-open" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 group-hover:text-rose-600 transition-colors">📚 Informasi Lengkap KB</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Kartu informasi setiap metode KB: cara kerja, kelebihan, efek samping, siapa yang cocok, hingga mitos vs fakta yang telah diverifikasi pakar.
                </p>
                <div class="mt-4 flex items-center gap-1.5 text-xs font-bold text-rose-600">
                    <span>Eksplorasi Metode KB</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>

            <!-- Feature 4: Konsultasi Dokter & Bidan -->
            <a href="{{ route('consultation.index') }}" class="group bg-white p-7 rounded-3xl border border-purple-100 shadow-sm hover:shadow-xl hover:border-purple-300 femcare-card-hover block">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-purple-500 to-indigo-600 text-white flex items-center justify-center shadow-md shadow-purple-200 group-hover:scale-110 transition-transform mb-5">
                    <i data-lucide="stethoscope" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 group-hover:text-purple-600 transition-colors">👩⚕️ Booking Dokter & Bidan</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Reservasi konsultasi online chat/video atau kunjungan tatap muka di klinik. Tautkan ringkasan tes KB langsung ke tenaga medis.
                </p>
                <div class="mt-4 flex items-center gap-1.5 text-xs font-bold text-purple-600">
                    <span>Pilih Dokter / Bidan</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>

            <!-- Feature 5: Riwayat Penggunaan KB -->
            <a href="{{ route('history.index') }}" class="group bg-white p-7 rounded-3xl border border-teal-100 shadow-sm hover:shadow-xl hover:border-teal-300 femcare-card-hover block">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-teal-500 to-emerald-600 text-white flex items-center justify-center shadow-md shadow-teal-200 group-hover:scale-110 transition-transform mb-5">
                    <i data-lucide="clipboard-list" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 group-hover:text-teal-600 transition-colors">📋 Riwayat KB & Medis</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Simpan riwayat metode KB yang pernah atau sedang digunakan, catatan efek samping, serta resep/anjuran dokter untuk rujukan masa depan.
                </p>
                <div class="mt-4 flex items-center gap-1.5 text-xs font-bold text-teal-600">
                    <span>Buka Riwayat Kesehatan</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>

            <!-- Feature 6: Quiz Seputar KB -->
            <a href="{{ route('quiz.index') }}" class="group bg-white p-7 rounded-3xl border border-indigo-100 shadow-sm hover:shadow-xl hover:border-indigo-300 femcare-card-hover block">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-indigo-500 to-blue-600 text-white flex items-center justify-center shadow-md shadow-indigo-200 group-hover:scale-110 transition-transform mb-5">
                    <i data-lucide="gamepad-2" class="w-7 h-7"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-900 group-hover:text-indigo-600 transition-colors">🎮 Quiz Interaktif KB</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Uji pemahaman dan hapus keraguan mitos seputar kontrasepsi dengan kuis interaktif berhadiah badge keahlian dan ulasan ilmiah.
                </p>
                <div class="mt-4 flex items-center gap-1.5 text-xs font-bold text-indigo-600">
                    <span>Mulai Main Quiz</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Popular KB Methods Showcase -->
<section class="py-16 bg-white border-y border-rose-100/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-rose-600">Paling Banyak Dipilih</span>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-1">Pilihan Kontrasepsi Populer</h2>
            </div>
            <a href="{{ route('methods.index') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-rose-600 hover:text-rose-700">
                <span>Lihat Semua {{ $totalMethods }} Metode</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($popularMethods as $method)
                <div class="bg-[#faf8f7] rounded-3xl p-6 border border-rose-100/80 shadow-xs hover:shadow-lg transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $method->is_hormonal ? 'bg-purple-100 text-purple-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $method->is_hormonal ? 'Hormonal' : 'Non-Hormonal' }}
                            </span>
                            <span class="text-xs font-extrabold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-lg">
                                Efektivitas {{ $method->effectiveness_rate }}
                            </span>
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 mb-1">{{ $method->name }}</h3>
                        <p class="text-xs font-semibold text-slate-500 mb-3 flex items-center gap-1">
                            <i data-lucide="clock" class="w-3.5 h-3.5 text-rose-500"></i> Durasi: {{ $method->duration_label }}
                        </p>
                        <p class="text-xs text-slate-600 line-clamp-3 mb-4 leading-relaxed">
                            {{ $method->short_summary }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-200/60 flex items-center justify-between">
                        @if($method->breastfeeding_safe)
                            <span class="text-[11px] font-semibold text-emerald-700 flex items-center gap-1">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i> Aman Menyusui
                            </span>
                        @else
                            <span class="text-[11px] font-semibold text-slate-500">Non-Laktasi</span>
                        @endif

                        <a href="{{ route('methods.show', $method->slug) }}" class="text-xs font-bold text-rose-600 hover:text-rose-700 hover:underline">
                            Detail →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Verified Experts Directory Preview -->
<section class="py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-purple-600 bg-purple-50 px-3 py-1 rounded-full">Konsultasi Terpercaya</span>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Dokter Spesialis & Bidan FemCare</h2>
                <p class="text-sm text-slate-600 mt-1">Dapatkan panduan medis resmi, pemasangan yang nyaman, dan evaluasi keluhan efek samping.</p>
            </div>
            <a href="{{ route('consultation.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-purple-700 hover:text-purple-800">
                <span>Cari Pakar Lainnya</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($featuredExperts as $expert)
                <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm hover:shadow-xl transition-all flex flex-col justify-between">
                    <div>
                        <!-- Header with avatar & rating -->
                        <div class="flex items-start gap-4 mb-4">
                            <img src="{{ $expert->photo_url }}" alt="{{ $expert->name }}" class="w-16 h-16 rounded-2xl object-cover shadow-md border-2 border-rose-100">
                            <div>
                                <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full {{ str_contains($expert->role_type, 'Dokter') ? 'bg-purple-100 text-purple-800' : 'bg-pink-100 text-pink-800' }}">
                                    {{ $expert->role_type }}
                                </span>
                                <h3 class="text-base font-bold text-slate-900 leading-snug mt-1">{{ $expert->name }}</h3>
                                <div class="flex items-center gap-1 text-xs text-amber-500 font-bold mt-1">
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i>
                                    <span>{{ $expert->rating }}</span>
                                    <span class="text-slate-400 font-normal">({{ $expert->reviews_count }} ulasan)</span>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2 text-xs text-slate-600 mb-4 bg-slate-50 p-3 rounded-2xl">
                            <div class="flex items-center gap-2">
                                <i data-lucide="building" class="w-3.5 h-3.5 text-slate-400"></i>
                                <span class="font-medium truncate">{{ $expert->clinic_name }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-slate-400"></i>
                                <span>{{ $expert->location }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i data-lucide="award" class="w-3.5 h-3.5 text-slate-400"></i>
                                <span>Pengalaman {{ $expert->experience_years }} Tahun</span>
                            </div>
                        </div>

                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed mb-4">
                            {{ $expert->bio }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="block text-[10px] text-slate-400 font-semibold uppercase">Biaya Konsultasi</span>
                            <span class="text-base font-extrabold text-slate-900">Rp {{ number_format($expert->consultation_fee, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('consultation.show', $expert->id) }}" class="px-4 py-2 bg-gradient-to-r from-rose-500 to-pink-600 hover:from-rose-600 hover:to-pink-700 text-white font-bold text-xs rounded-xl shadow-xs transition">
                            Reservasi
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Gamified Quiz Teaser Section -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-r from-purple-900 via-indigo-900 to-slate-900 text-white p-8 sm:p-12 relative overflow-hidden shadow-2xl">
            <div class="absolute right-0 top-0 w-96 h-96 bg-rose-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                <div class="lg:col-span-8 space-y-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-500/30 text-rose-300 text-xs font-bold border border-rose-400/30">
                        <i data-lucide="gamepad-2" class="w-3.5 h-3.5"></i> Edukasi Menyenangkan
                    </span>
                    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight">Kuis Seputar KB: Mitos atau Fakta?</h2>
                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-2xl">
                        "Benarkah IUD bisa jalan-jalan ke jantung?" atau "Apakah suntik KB bikin rahim kering?" Uji pemahaman Anda sekarang dan raih sertifikat digital edukasi FemCare!
                    </p>
                    <div class="pt-2 flex flex-wrap gap-4 text-xs font-semibold text-slate-300">
                        <span class="flex items-center gap-1.5"><i data-lucide="check" class="w-4 h-4 text-emerald-400"></i> {{ $quizCount }} Bank Soal Teruji Medis</span>
                        <span class="flex items-center gap-1.5"><i data-lucide="award" class="w-4 h-4 text-amber-400"></i> Lencana Keahlian</span>
                        <span class="flex items-center gap-1.5"><i data-lucide="clock" class="w-4 h-4 text-sky-400"></i> Hanya 3 Menit</span>
                    </div>
                </div>

                <div class="lg:col-span-4 flex flex-col items-center lg:items-end justify-center">
                    <a href="{{ route('quiz.play') }}" class="px-8 py-4 bg-gradient-to-r from-rose-500 via-pink-500 to-rose-600 hover:from-rose-600 hover:to-pink-600 text-white font-extrabold text-base rounded-2xl shadow-xl shadow-rose-900/50 hover:scale-105 transition-all flex items-center gap-2">
                        <i data-lucide="play" class="w-5 h-5 fill-current"></i>
                        <span>Mulai Kuis Cepat</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
