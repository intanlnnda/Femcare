<?php

namespace Database\Seeders;

use App\Models\ConsultationBooking;
use App\Models\Expert;
use App\Models\KbHistory;
use App\Models\KbMethod;
use App\Models\KbSchedule;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            EducationArticleSeeder::class,
            NotificationCampaignSeeder::class,
            SmartKbRulesSeeder::class,
        ]);

        // 1. Users
        $admin = User::create([
            'name' => 'Admin FemCare',
            'email' => 'admin@femcare.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081299887766',
            'age' => 32,
        ]);

        $drCitra = User::create([
            'name' => 'dr. Citra Melati, Sp.OG',
            'email' => 'dr.citra@femcare.id',
            'password' => Hash::make('password'),
            'role' => 'expert',
            'phone' => '081311223344',
            'age' => 38,
        ]);

        $bdnRatna = User::create([
            'name' => 'Bidan Ratna Dewi, S.ST, Bdn.',
            'email' => 'bidan.ratna@femcare.id',
            'password' => Hash::make('password'),
            'role' => 'expert',
            'phone' => '081355667788',
            'age' => 35,
        ]);

        $patient = User::create([
            'name' => 'Anisa Rahmawati',
            'email' => 'anisa@femcare.id',
            'password' => Hash::make('password'),
            'role' => 'user',
            'phone' => '085712345678',
            'age' => 27,
            'is_breastfeeding' => true,
            'current_kb' => 'Suntik KB 3 Bulan',
            'education_notifications_enabled' => true,
        ]);

        // 2. Experts
        $expert1 = Expert::create([
            'user_id' => $drCitra->id,
            'name' => 'dr. Citra Melati, Sp.OG',
            'title' => 'Spesialis Obstetri & Ginekologi (Kebidanan & Kandungan)',
            'role_type' => 'Dokter Sp.OG',
            'sip_number' => 'SIP.503/442.1/092/Dinkes/2022',
            'clinic_name' => 'RSIA Bunda Sehat & FemCare Telehealth',
            'location' => 'Jakarta Selatan / Online Telekonsultasi',
            'experience_years' => 11,
            'consultation_fee' => 120000,
            'rating' => 4.95,
            'reviews_count' => 184,
            'bio' => 'Berpengalaman menangani perencanaan keluarga sehat, pemilihan kontrasepsi pasca-persalinan, IUD & Implan, serta kesehatan reproduksi wanita dengan pendekatan ramah & suportif.',
            'photo_url' => '/images/experts/dr-citra.jpg',
            'schedule_days' => 'Senin - Jumat',
            'available_hours' => '09:00 - 16:00 WIB',
            'is_active' => true,
        ]);

        $expert2 = Expert::create([
            'user_id' => $bdnRatna->id,
            'name' => 'Bidan Ratna Dewi, S.ST, Bdn.',
            'title' => 'Bidan Praktik Mandiri & Fasilitator Bidan Delima',
            'role_type' => 'Bidan Delima',
            'sip_number' => 'SIPB.446/088/Bidan/2021',
            'clinic_name' => 'Klinik Pratama Harapan Ibu & Bidan Delima',
            'location' => 'Bandung Kota / Online Chat & Video',
            'experience_years' => 8,
            'consultation_fee' => 60000,
            'rating' => 4.90,
            'reviews_count' => 210,
            'bio' => 'Sahabat para ibu muda dalam konsultasi KB laktasi, pemasangan dan pelepasan implan/IUD yang minim nyeri, serta konseling mitos-mitos kontrasepsi.',
            'photo_url' => '/images/experts/bidan-ratna.jpg',
            'schedule_days' => 'Senin - Sabtu',
            'available_hours' => '08:00 - 17:00 WIB',
            'is_active' => true,
        ]);

        $expert3 = Expert::create([
            'name' => 'dr. Farhan Alamsyah, Sp.OG(K)',
            'title' => 'Konsultan Fertilitas & Kesehatan Reproduksi',
            'role_type' => 'Dokter Sp.OG',
            'sip_number' => 'SIP.31.71/019/Dinkes/2020',
            'clinic_name' => 'Pusat Kesehatan Reproduksi Terpadu',
            'location' => 'Surabaya & Telemedicine FemCare',
            'experience_years' => 15,
            'consultation_fee' => 150000,
            'rating' => 4.98,
            'reviews_count' => 142,
            'bio' => 'Fokus pada evaluasi kontrasepsi pada wanita dengan riwayat medis khusus (hipertensi, kista, PCOS, gangguan tiroid) agar tetap aman dan nyaman ber-KB.',
            'photo_url' => '/images/experts/dr-farhan.jpg',
            'schedule_days' => 'Selasa, Kamis, Sabtu',
            'available_hours' => '13:00 - 19:00 WIB',
            'is_active' => true,
        ]);

        $expert4 = Expert::create([
            'name' => 'Bidan Siti Nurhaliza, Amd.Keb',
            'title' => 'Konselor Keluarga Berencana & Pelayanan Komunitas',
            'role_type' => 'Bidan Delima',
            'sip_number' => 'SIPB.3204/112/Bdn/2023',
            'clinic_name' => 'Puskesmas Sahabat Perempuan & Anak',
            'location' => 'Yogyakarta / Telekonsultasi',
            'experience_years' => 6,
            'consultation_fee' => 45000,
            'rating' => 4.88,
            'reviews_count' => 95,
            'bio' => 'Mendampingi pasangan pengantin baru dan ibu nifas dalam memilih metode KB yang paling sesuai dengan gaya hidup dan rencana keuangan keluarga.',
            'photo_url' => '/images/experts/bidan-siti.jpg',
            'schedule_days' => 'Senin - Jumat',
            'available_hours' => '10:00 - 18:00 WIB',
            'is_active' => true,
        ]);

        // 3. KB Methods
        $methods = [
            [
                'name' => 'IUD Tembaga (Copper T)',
                'slug' => 'iud-tembaga',
                'category' => 'IUD / AKDR',
                'is_hormonal' => false,
                'duration_label' => '5 - 10 Tahun',
                'effectiveness_rate' => '99.2%',
                'breastfeeding_safe' => true,
                'short_summary' => 'Alat kontrasepsi berbentuk huruf T yang dimasukkan ke rahim tanpa kandungan hormon. Sangat efektif jangka panjang.',
                'how_it_works' => 'Melepaskan ion tembaga alami yang menghalangi pergerakan sperma sehingga sperma tidak dapat membuahi sel telur, serta mencegah implantasi.',
                'pros' => [
                    'Bebas hormon, tidak mempengaruhi berat badan atau mood',
                    'Sangat aman untuk ibu menyusui (tidak mempengaruhi ASI)',
                    'Perlindungan efektif hingga 8-10 tahun',
                    'Kesuburan langsung kembali segera setelah dilepas',
                ],
                'cons' => [
                    'Perlu tindakan pemasangan oleh dokter Sp.OG atau bidan terlatih',
                    'Bisa menyebabkan darah haid lebih banyak di 3-6 bulan pertama',
                    'Kram perut ringan saat awal pemasangan',
                ],
                'side_effects' => [
                    'Siklus haid lebih panjang atau deras di awal pemakaian',
                    'Kram perut ringan sesaat setelah pasang',
                    'Flek di luar siklus menstruasi',
                ],
                'suitability' => [
                    'Cocok: Ibu menyusui, ingin menunda kehamilan jangka panjang, tidak cocok hormon estrogen/progesteron.',
                    'Kurang cocok: Riwayat radang panggul aktif, kelainan bentuk rongga rahim, anemia berat.',
                ],
                'myth_fact' => [
                    'Mitos: IUD bisa jalan-jalan ke paru-paru atau jantung.',
                    'Fakta: Rahim adalah organ tertutup dengan leher rahim yang sempit. IUD hanya tetap berada di dalam rongga rahim.',
                ],
                'icon_name' => 'anchor',
                'is_popular' => true,
            ],
            [
                'name' => 'IUD Hormonal (Levonorgestrel)',
                'slug' => 'iud-hormonal',
                'category' => 'IUD / AKDR',
                'is_hormonal' => true,
                'duration_label' => '3 - 5 Tahun',
                'effectiveness_rate' => '99.8%',
                'breastfeeding_safe' => true,
                'short_summary' => 'IUD modern dengan pelepasan hormon progestin dosis rendah lokal di dalam rahim. Mengurangi nyeri haid.',
                'how_it_works' => 'Mengentalkan lendir leher rahim agar sperma sulit lewat dan menipiskan dinding rahim sehingga tidak terjadi pembuahan.',
                'pros' => [
                    'Sangat efektif (efektivitas tertinggi di atas 99.8%)',
                    'Mengurangi kram menstruasi dan volume darah haid hingga 80-90%',
                    'Aman untuk ibu menyusui karena hormon bekerja lokal',
                    'Dapat bertahan hingga 5 tahun',
                ],
                'cons' => [
                    'Biaya awal pemasangan relatif lebih tinggi',
                    'Dapat terjadi flek spotting di bulan-bulan awal',
                    'Perlu dipasang oleh tenaga medis terlatih',
                ],
                'side_effects' => [
                    'Flek ringan di awal pemakaian',
                    'Volume darah haid berkurang atau bahkan tidak haid sama sekali (kondisi normal dan aman)',
                ],
                'suitability' => [
                    'Cocok: Ibu dengan nyeri haid berlebihan (dismenore) atau haid sangat deras (menoragia).',
                    'Kurang cocok: Riwayat kanker payudara aktif atau infeksi rahim.',
                ],
                'myth_fact' => [
                    'Mitos: Tidak haid karena IUD hormonal membuat darah kotor menumpuk di tubuh.',
                    'Fakta: Dinding rahim memang tidak menebal sehingga tidak ada lapisan yang luruh menjadi darah haid. Ini sangat aman medis.',
                ],
                'icon_name' => 'sparkles',
                'is_popular' => true,
            ],
            [
                'name' => 'Implan KB / Susuk (Progestin)',
                'slug' => 'implan-kb',
                'category' => 'Implan / Susuk',
                'is_hormonal' => true,
                'duration_label' => '3 Tahun',
                'effectiveness_rate' => '99.9%',
                'breastfeeding_safe' => true,
                'short_summary' => 'Batang fleksibel kecil seukuran korek api yang disusupkan di bawah kulit lengan atas. Sangat praktis tanpa perlu diingat setiap hari.',
                'how_it_works' => 'Melepaskan hormon progestin secara berkala untuk mencegah indung telur melepaskan sel telur (ovulasi) dan mengentalkan cairan serviks.',
                'pros' => [
                    'Tingkat efektivitas tertinggi di antara metode non-permanen (99.9%)',
                    'Praktis selama 3 tahun penuh (tidak ada risiko lupa minum pil/suntik)',
                    'Aman bagi ibu menyusui setelah 6 minggu pasca persalinan',
                    'Bisa dilepas kapan saja jika ingin segera hamil lagi',
                ],
                'cons' => [
                    'Tindakan pemasangan bedah minor kecil di lengan atas',
                    'Dapat menyebabkan perubahan pola haid (flek atau siklus tidak teratur)',
                    'Bekas luka sayatan sangat kecil di bawah kulit lengan',
                ],
                'side_effects' => [
                    'Perubahan pola menstruasi (siklus tidak teratur atau berhenti sementara)',
                    'Pusing ringan atau payudara sensitif di awal pemakaian',
                    'Sedikit lebam di area suntikan susuk beberapa hari pertama',
                ],
                'suitability' => [
                    'Cocok: Ibu yang ingin proteksi maksimal jangka menengah tanpa repot ingat jadwal rutin.',
                    'Kurang cocok: Ibu yang memiliki riwayat tumor sensitif hormon atau alergi materi implan.',
                ],
                'myth_fact' => [
                    'Mitos: Implan bisa patah saat mengangkat beban berat dan hilang di tubuh.',
                    'Fakta: Implan sangat fleksibel dan elastis seperti karet kecil, diletakkan tepat di bawah kulit sehingga mudah diraba dan tidak akan berpindah jauh.',
                ],
                'icon_name' => 'fingerprint',
                'is_popular' => true,
            ],
            [
                'name' => 'Suntik KB 3 Bulan (Depo Progestin)',
                'slug' => 'suntik-kb-3-bulan',
                'category' => 'Suntik KB',
                'is_hormonal' => true,
                'duration_label' => '3 Bulan / 12 Minggu',
                'effectiveness_rate' => '99.0%',
                'breastfeeding_safe' => true,
                'short_summary' => 'Injeksi hormon progestin setiap 12 minggu. Metode paling favorit di Indonesia bagi ibu menyusui.',
                'how_it_works' => 'Menghambat ovulasi, mengentalkan lendir serviks, serta menjaga dinding rahim tetap tipis sehingga sperma tidak bisa membuahi.',
                'pros' => [
                    'Sangat populer, mudah ditemukan di puskesmas, klinik, dan bidan',
                    'Aman untuk ibu menyusui karena tidak mengganggu kuantitas ASI',
                    'Hanya perlu kontrol setiap 3 bulan sekali',
                    'Privasi terjaga, tidak perlu menyimpan obat di rumah',
                ],
                'cons' => [
                    'Perlu disiplin tepat waktu setiap 3 bulan untuk suntik ulang',
                    'Pemulihan kesuburan butuh waktu beberapa bulan setelah berhenti suntik (4-10 bulan)',
                    'Potensi peningkatan berat badan pada sebagian wanita',
                ],
                'side_effects' => [
                    'Perubahan siklus haid, seringkali tidak haid setelah beberapa kali suntik',
                    'Kenaikan nafsu makan dan berat badan pada sebagian pengguna',
                    'Flek kecokelatan di sela waktu',
                ],
                'suitability' => [
                    'Cocok: Ibu nifas & menyusui, ibu yang sering lupa minum pil harian.',
                    'Kurang cocok: Wanita yang ingin segera hamil dalam 6 bulan ke depan.',
                ],
                'myth_fact' => [
                    'Mitos: Darah kotor yang tidak keluar saat suntik KB 3 bulan menjadi kista atau racun.',
                    'Fakta: Karena hormon menahan dinding rahim tetap tipis, tidak ada darah yang harus dikeluarkan. Tidak ada penumpukan racun.',
                ],
                'icon_name' => 'syringe',
                'is_popular' => true,
            ],
            [
                'name' => 'Suntik KB 1 Bulan (Kombinasi)',
                'slug' => 'suntik-kb-1-bulan',
                'category' => 'Suntik KB',
                'is_hormonal' => true,
                'duration_label' => '1 Bulan / 4 Minggu',
                'effectiveness_rate' => '99.0%',
                'breastfeeding_safe' => false,
                'short_summary' => 'Injeksi kombinasi hormon estrogen dan progestin setiap bulan. Siklus haid tetap datang teratur setiap bulannya.',
                'how_it_works' => 'Kombinasi dua hormon mencegah pelepasan sel telur dan menstabilkan siklus menstruasi secara teratur.',
                'pros' => [
                    'Siklus menstruasi tetap datang teratur setiap bulannya seperti biasa',
                    'Kesuburan lebih cepat kembali dibandingkan suntik 3 bulan',
                    'Membantu meredakan jerawat hormonal pada sebagian wanita',
                ],
                'cons' => [
                    'Harus rutin datang ke klinik/bidan setiap 4 minggu sekali',
                    'TIDAK dianjurkan untuk ibu yang menyusui bayi di bawah 6 bulan karena estrogen dapat mengurangi produksi ASI',
                    'Tidak boleh digunakan penderita hipertensi berat',
                ],
                'side_effects' => [
                    'Mual ringan di awal pemakaian',
                    'Payudara terasa kencang/nyeri sesaat',
                    'Sakit kepala ringan',
                ],
                'suitability' => [
                    'Cocok: Wanita tidak menyusui yang menginginkan haid tetap teratur setiap bulan.',
                    'Kurang cocok: Ibu menyusui eksklusif, riwayat penyakit jantung atau penggumpalan darah.',
                ],
                'myth_fact' => [
                    'Mitos: Suntik 1 bulan bikin rahim kering selamanya.',
                    'Fakta: Hormon langsung terurai setelah 30 hari dan siklus ovulasi akan segera kembali normal setelah berhenti.',
                ],
                'icon_name' => 'calendar-heart',
                'is_popular' => false,
            ],
            [
                'name' => 'Pil KB Kombinasi',
                'slug' => 'pil-kb-kombinasi',
                'category' => 'Pil KB',
                'is_hormonal' => true,
                'duration_label' => 'Minum Setiap Hari',
                'effectiveness_rate' => '99.0%',
                'breastfeeding_safe' => false,
                'short_summary' => 'Tablet harian berisi hormon estrogen & progestin. Sangat efektif jika diminum pada jam yang sama setiap hari.',
                'how_it_works' => 'Mencegah indung telur melepaskan sel telur dan mengentalkan lendir leher rahim.',
                'pros' => [
                    'Siklus haid menjadi teratur, darah haid lebih sedikit dan tidak nyeri',
                    'Kesuburan cepat kembali segera setelah berhenti minum',
                    'Dapat memperbaiki kondisi jerawat dan rambut rontok hormonal',
                ],
                'cons' => [
                    'Sangat tergantung pada kepatuhan: efektivitas turun jika lupa minum',
                    'Tidak cocok untuk ibu menyusui < 6 bulan',
                    'Harus sedia cadangan pil saat bepergian',
                ],
                'side_effects' => [
                    'Mual atau pusing jika diminum saat perut kosong',
                    'Perubahan suasana hati di minggu-minggu pertama',
                ],
                'suitability' => [
                    'Cocok: Wanita disiplin jadwal, ingin menunda kehamilan sementara, siklus haid sebelumnya tidak teratur.',
                    'Kurang cocok: Ibu pelupa, perokok di atas usia 35 tahun, riwayat hipertensi.',
                ],
                'myth_fact' => [
                    'Mitos: Minum pil KB bikin rahim susah hamil selamanya.',
                    'Fakta: Setelah berhenti minum pil KB, ovulasi bisa kembali terjadi dalam hitungan beberapa minggu saja.',
                ],
                'icon_name' => 'pill',
                'is_popular' => true,
            ],
            [
                'name' => 'Mini Pil (Pil Progestin Laktasi)',
                'slug' => 'mini-pil-progestin',
                'category' => 'Pil KB',
                'is_hormonal' => true,
                'duration_label' => 'Minum Setiap Hari',
                'effectiveness_rate' => '99.0%',
                'breastfeeding_safe' => true,
                'short_summary' => 'Pil KB khusus berisi progestin murni tanpa estrogen. Dirancang aman untuk ibu menyusui tanpa mengganggu ASI.',
                'how_it_works' => 'Mengentalkan lendir serviks sehingga sperma tidak bisa masuk dan menipiskan endometrium.',
                'pros' => [
                    '100% aman untuk ibu menyusui dan produksi ASI tetap lancar',
                    'Bisa diminum sejak 6 minggu setelah melahirkan',
                    'Bebas dari efek samping hormon estrogen (tidak memicu mual hebat)',
                ],
                'cons' => [
                    'Harus diminum pada jam yang persis sama setiap hari (toleransi lupa sempit, maksimal 3 jam)',
                    'Pola haid bisa berubah menjadi tidak beraturan atau flek',
                ],
                'side_effects' => [
                    'Flek ringan sesekali',
                    'Siklus haid tidak selalu teratur',
                ],
                'suitability' => [
                    'Cocok: Ibu menyusui yang ingin KB mandiri dan disiplin dengan jam minum obat.',
                    'Kurang cocok: Ibu yang memiliki jam tidur tidak menentu atau sering lupa minum obat.',
                ],
                'myth_fact' => [
                    'Mitos: Hormon mini pil bisa terminum oleh bayi lewat ASI dan membahayakan perkembangan anak.',
                    'Fakta: Penelitian medis WHO membuktikan progestin dosis rendah tidak berbahaya dan tidak mempengaruhi pertumbuhan bayi.',
                ],
                'icon_name' => 'baby',
                'is_popular' => false,
            ],
            [
                'name' => 'Kondom Pria',
                'slug' => 'kondom-pria',
                'category' => 'Kondom',
                'is_hormonal' => false,
                'duration_label' => 'Satu Kali Pakai',
                'effectiveness_rate' => '98.0%',
                'breastfeeding_safe' => true,
                'short_summary' => 'Selubung lateks elastis yang dipasang pada organ pria sebelum berhubungan seksual. Satu-satunya KB yang melindungi dari IMS.',
                'how_it_works' => 'Menampung cairan ejakulasi sehingga sperma sama sekali tidak masuk ke dalam liang rahim.',
                'pros' => [
                    'Satu-satunya metode yang melindungi dari Infeksi Menular Seksual (IMS) dan HIV',
                    'Sama sekali tidak mengandung hormon dan tanpa efek samping sistemik',
                    'Mudah dibeli di apotek atau minimarket terdekat tanpa resep',
                    'Bisa digunakan sebagai kontrasepsi cadangan saat lupa minum pil',
                ],
                'cons' => [
                    'Harus digunakan setiap kali berhubungan seksual',
                    'Bisa robek jika salah ukuran atau terkena benda tajam/pelumas berbahan minyak',
                ],
                'side_effects' => [
                    'Kemungkinan alergi lateks pada sebagian kecil orang (dapat beralih ke varian poliuretan)',
                ],
                'suitability' => [
                    'Cocok: Semua pasangan, pasangan baru, atau sebagai perlindungan ganda.',
                    'Kurang cocok: Penderita alergi lateks berat tanpa kondom alternatif.',
                ],
                'myth_fact' => [
                    'Mitos: Pakai dua lapis kondom sekaligus memberikan perlindungan dua kali lipat lebih aman.',
                    'Fakta: Memakai dua lapis justru memicu gesekan antar kondom dan membuat kondom lebih mudah robek.',
                ],
                'icon_name' => 'shield',
                'is_popular' => false,
            ],
            [
                'name' => 'Metode Tubektomi (MOW - Mantap)',
                'slug' => 'tubektomi-mow',
                'category' => 'Kontrasepsi Mantap',
                'is_hormonal' => false,
                'duration_label' => 'Permanen (Seumur Hidup)',
                'effectiveness_rate' => '99.5%',
                'breastfeeding_safe' => true,
                'short_summary' => 'Prosedur pemotongan atau pengikatan saluran tuba falopi pada wanita secara bedah laparoskopi minim sayatan.',
                'how_it_works' => 'Menutup saluran telur sehingga sel telur dari indung telur tidak akan pernah bertemu dengan sperma.',
                'pros' => [
                    'Perlindungan permanen seumur hidup, tidak perlu memikirkan KB lagi selamanya',
                    'Tidak mempengaruhi hormon kewanitaan, libido, maupun siklus haid alami tubuh',
                    'Bisa dilakukan bersamaan dengan operasi caesar persalinan',
                ],
                'cons' => [
                    'Bersifat permanen, sulit atau sangat mahal jika ingin dibatalkan/reversibel',
                    'Membutuhkan tindakan medis operasi minor di rumah sakit',
                ],
                'side_effects' => [
                    'Rasa nyeri pasca operasi pada beberapa hari pertama pemulihan',
                ],
                'suitability' => [
                    'Cocok: Pasangan yang sudah yakin 100% tidak ingin menambah keturunan lagi dan mempertimbangkan faktor risiko kehamilan di masa depan.',
                    'Kurang cocok: Pasangan muda yang masih ragu atau mungkin ingin anak di masa depan.',
                ],
                'myth_fact' => [
                    'Mitos: Tubektomi membuat wanita cepat menopause dan turun gairah seksualnya.',
                    'Fakta: Indung telur tetap utuh dan memproduksi hormon estrogen & progesteron seperti biasa. Tidak mempercepat menopause sama sekali.',
                ],
                'icon_name' => 'lock',
                'is_popular' => false,
            ],
            [
                'name' => 'Metode Amenore Laktasi (MAL)',
                'slug' => 'metode-mal',
                'category' => 'Metode Alami',
                'is_hormonal' => false,
                'duration_label' => 'Maksimal 6 Bulan Pasca Lahir',
                'effectiveness_rate' => '98.0%',
                'breastfeeding_safe' => true,
                'short_summary' => 'Metode KB alami memanfaatkan hormon prolaktin saat ibu memberikan ASI eksklusif secara penuh tanpa makanan tambahan.',
                'how_it_works' => 'Hisapan bayi secara berkala menekan sekresi hormon gonadotropin sehingga menghambat terjadinya ovulasi alami.',
                'pros' => [
                    '100% alami tanpa biaya, tanpa obat, dan tanpa alat',
                    'Mendukung pemberian nutrisi terbaik dan imunitas maksimal untuk bayi',
                    'Mempererat ikatan emosional ibu dan anak',
                ],
                'cons' => [
                    'Hanya efektif jika 3 syarat terpenuhi mutlak: bayi < 6 bulan, ibu belum haid kembali, dan ASI eksklusif on-demand (tiap 2-3 jam)',
                    'Efektivitas turun drastis jika bayi mulai diberikan susu formula atau MPASI',
                ],
                'side_effects' => [
                    'Tidak ada efek samping medis',
                ],
                'suitability' => [
                    'Cocok: Ibu yang baru melahirkan dan berkomitmen menyusui eksklusif.',
                    'Kurang cocok: Ibu bekerja yang tidak bisa menyusui langsung secara intensif.',
                ],
                'myth_fact' => [
                    'Mitos: Tetap aman menyusui sambil beri sufor sedikit di malam hari.',
                    'Fakta: Jika hisapan berkurang, hormon penekan ovulasi akan turun dan ovulasi bisa terjadi sebelum haid pertama datang.',
                ],
                'icon_name' => 'heart-handshake',
                'is_popular' => false,
            ],
        ];

        foreach ($methods as $method) {
            KbMethod::create($method);
        }

        // 4. Quiz Questions
        $quizData = [
            [
                'category' => 'Mitos & Fakta',
                'question' => 'Apakah benar bahwa penggunaan IUD / Spiral dapat bergeser dan jalan-jalan ke organ tubuh lain seperti jantung atau otak?',
                'options' => [
                    'Benar, karena IUD sangat kecil dan bisa terbawa aliran darah',
                    'Salah, rahim adalah organ berotot tertutup dengan leher rahim sempit sehingga IUD tetap berada di dalam rongga rahim',
                    'Benar, tetapi hanya jika wanita sering mengangkat benda berat',
                    'Benar, jika dipasang saat sedang menstruasi',
                ],
                'correct_index' => 1,
                'explanation' => 'Secara anatomis, rongga rahim adalah rongga tertutup. IUD yang dipasang dengan benar oleh tenaga medis kompeten akan tetap berada di dalam rongga rahim dan tidak bisa masuk ke peredaran darah menuju organ lain.',
                'points' => 10,
            ],
            [
                'category' => 'Ibu Menyusui',
                'question' => 'Ibu yang sedang menyusui bayi usia 2 bulan sebaiknya HINDARI jenis kontrasepsi yang mana?',
                'options' => [
                    'Suntik KB 3 Bulan',
                    'IUD Tembaga (Copper T)',
                    'Pil KB Kombinasi (mengandung Estrogen)',
                    'Implan / Susuk KB',
                ],
                'correct_index' => 2,
                'explanation' => 'Hormon estrogen dalam Pil KB Kombinasi atau Suntik 1 Bulan dapat menekan produksi ASI sehingga volume ASI bisa berkurang drastis. Ibu menyusui dianjurkan memilih metode non-hormonal atau hormonal progestin murni.',
                'points' => 10,
            ],
            [
                'category' => 'Jenis KB',
                'question' => 'Manakah metode kontrasepsi non-permanen yang memiliki tingkat efektivitas pencegahan kehamilan paling tinggi (> 99.9%)?',
                'options' => [
                    'Kondom Lateks',
                    'Implan / Susuk KB',
                    'Senggama Terputus (Coitus Interruptus)',
                    'Suntik KB 1 Bulan',
                ],
                'correct_index' => 1,
                'explanation' => 'Implan KB memiliki tingkat kegagalan kurang dari 0.05% (efektivitas 99.95%) karena tidak bergantung pada kepatuhan harian pengguna dan melepaskan hormon stabil selama 3 tahun.',
                'points' => 10,
            ],
            [
                'category' => 'Efek Samping',
                'question' => 'Jika pengguna Suntik KB 3 Bulan tidak mengalami menstruasi selama beberapa bulan, apakah hal tersebut berbahaya bagi kesehatan rahim?',
                'options' => [
                    'Sangat berbahaya karena darah kotor beracun menumpuk di rahim',
                    'Tidak berbahaya secara medis, karena hormon menjaga dinding rahim tetap tipis sehingga memang tidak ada lapisan yang luruh',
                    'Berbahaya karena memicu kista ovarium',
                    'Pasti menandakan sedang hamil',
                ],
                'correct_index' => 1,
                'explanation' => 'Pada pengguna KB hormonal progestin, hormon menekan penebalan dinding rahim (endometrium). Karena dinding rahim tidak menebal, maka tidak ada darah yang luruh. Ini adalah efek farmakologis normal dan bukan racun yang tertahan.',
                'points' => 10,
            ],
            [
                'category' => 'Aturan Pakai',
                'question' => 'Apa tindakan yang benar jika Anda lupa meminum 1 tablet Pil KB Kombinasi pada jam biasa?',
                'options' => [
                    'Langsung buang bungkus pil dan tunggu siklus haid bulan depan',
                    'Segera minum tablet yang terlupa begitu ingat, lalu minum tablet berikutnya di jam biasa (bahkan boleh 2 tablet dalam 1 hari)',
                    'Berhenti berhubungan seksual selama 1 tahun penuh',
                    'Minum antibiotik bersamaan',
                ],
                'correct_index' => 1,
                'explanation' => 'Berdasarkan panduan WHO MEC: Jika lupa 1 pil, segera minum pil tersebut begitu Anda ingat, meskipun artinya Anda harus meminum dua pil dalam satu hari. Lanjutkan pil berikutnya sesuai jadwal rutin.',
                'points' => 10,
            ],
            [
                'category' => 'Pencegahan IMS',
                'question' => 'Metode kontrasepsi manakah yang DAPAT melindungi pasangan dari risiko Infeksi Menular Seksual (IMS) seperti HIV, Sifilis, dan Gonore?',
                'options' => [
                    'IUD Tembaga',
                    'Pil KB Kombinasi',
                    'Kondom',
                    'Suntik KB 3 Bulan',
                ],
                'correct_index' => 2,
                'explanation' => 'Hanya kondom yang berfungsi sebagai barier fisik untuk mencegah pertukaran cairan tubuh, sehingga menjadi satu-satunya kontrasepsi yang memberikan perlindungan ganda (mencegah kehamilan sekaligus mencegah IMS & HIV).',
                'points' => 10,
            ],
            [
                'category' => 'Kesuburan',
                'question' => 'Berapa lama waktu yang dibutuhkan agar kesuburan kembali setelah melepas IUD Tembaga?',
                'options' => [
                    'Menunggu minimal 2 tahun',
                    'Segera setelah IUD dilepas, karena IUD tembaga tidak mengandung hormon yang tersisa dalam tubuh',
                    'Harus melakukan terapi hormon dulu selama 6 bulan',
                    'Tidak akan bisa subur lagi',
                ],
                'correct_index' => 1,
                'explanation' => 'Karena IUD tembaga bersifat non-hormonal, ovulasi tetap berlangsung normal saat pemakaian. Segera setelah IUD dikeluarkan oleh dokter/bidan, peluang kehamilan langsung kembali normal pada siklus berikutnya.',
                'points' => 10,
            ],
            [
                'category' => 'Mitos & Fakta',
                'question' => 'Apakah pemasangan IUD dapat mengganggu kenyamanan pasangan saat berhubungan intim?',
                'options' => [
                    'Selalu terasa sakit bagi pasangan pria',
                    'Benang IUD yang dipotong dengan panjang ideal oleh bidan/dokter akan melunak dan tidak mengganggu hubungan intim',
                    'Tidak boleh berhubungan intim sama sekali setelah pasang IUD',
                    'IUD akan menusuk pasangan pria',
                ],
                'correct_index' => 1,
                'explanation' => 'Badan IUD berada di dalam rongga rahim, sedangkan yang menjulur ke vagina hanyalah benang tipis nilon yang lembut. Tenaga medis akan memotong benang pada panjang yang pas (2-3 cm) dan benang tersebut akan melipat lembut ke dinding vagina.',
                'points' => 10,
            ],
        ];

        foreach ($quizData as $q) {
            QuizQuestion::create($q);
        }

        // 5. Schedules & Reminders for Anisa
        $iudMethod = KbMethod::where('slug', 'suntik-kb-3-bulan')->first();

        KbSchedule::create([
            'user_id' => $patient->id,
            'kb_method_id' => $iudMethod?->id,
            'title' => 'Suntik KB 3 Bulan - Dosis Berikutnya',
            'reminder_type' => 'injection',
            'schedule_date' => now()->addDays(5)->toDateString(),
            'schedule_time' => '10:00:00',
            'frequency' => 'quarterly',
            'notes' => 'Jadwal suntik di Bidan Ratna Dewi. Bawa buku KIA/KB.',
            'is_completed' => false,
        ]);

        KbSchedule::create([
            'user_id' => $patient->id,
            'kb_method_id' => null,
            'title' => 'Konsultasi Evaluasi Keluhan Flek Ringan',
            'reminder_type' => 'consultation',
            'schedule_date' => now()->addDays(2)->toDateString(),
            'schedule_time' => '14:30:00',
            'frequency' => 'once',
            'notes' => 'Telekonsultasi via FemCare dengan dr. Citra Melati Sp.OG.',
            'is_completed' => false,
        ]);

        KbSchedule::create([
            'user_id' => $patient->id,
            'kb_method_id' => $iudMethod?->id,
            'title' => 'Suntik KB 3 Bulan Sebelumnya (Dosis 1)',
            'reminder_type' => 'injection',
            'schedule_date' => now()->subMonths(3)->toDateString(),
            'schedule_time' => '09:00:00',
            'frequency' => 'quarterly',
            'notes' => 'Pemberian dosis pertama pasca 40 hari nifas.',
            'is_completed' => true,
            'completed_at' => now()->subMonths(3),
        ]);

        // 6. Consultation Bookings
        ConsultationBooking::create([
            'user_id' => $patient->id,
            'expert_id' => $expert1->id,
            'booking_code' => 'FMC-'.strtoupper(substr(uniqid(), -6)),
            'patient_name' => 'Anisa Rahmawati',
            'patient_phone' => '085712345678',
            'patient_email' => 'anisa@femcare.id',
            'patient_age' => 27,
            'booking_date' => now()->addDays(2)->toDateString(),
            'booking_time' => '14:30 - 15:15 WIB',
            'consultation_type' => 'online',
            'status' => 'confirmed',
            'patient_notes' => 'Halo dok, saya saat ini pakai suntik 3 bulan dan sedang menyusui bayi usia 4 bulan. Sering muncul flek kecokelatan di sela waktu, apakah aman atau sebaiknya ganti IUD?',
            'test_result_summary' => 'Hasil tes kesesuaian: IUD Tembaga (96%), Implan KB (94%), Suntik 3 Bulan (88%). Rencana kehamilan > 3 tahun.',
            'doctor_diagnosis' => null,
            'doctor_prescription' => null,
        ]);

        ConsultationBooking::create([
            'user_id' => $patient->id,
            'expert_id' => $expert2->id,
            'booking_code' => 'FMC-'.strtoupper(substr(uniqid(), -6)),
            'patient_name' => 'Anisa Rahmawati',
            'patient_phone' => '085712345678',
            'patient_email' => 'anisa@femcare.id',
            'patient_age' => 27,
            'booking_date' => now()->subWeeks(6)->toDateString(),
            'booking_time' => '10:00 - 10:45 WIB',
            'consultation_type' => 'online',
            'status' => 'completed',
            'patient_notes' => 'Konsultasi pasca nifas untuk memilih KB yang tidak mempengaruhi kuantitas ASI.',
            'test_result_summary' => 'Kandidat aman hormon progestin murni atau IUD.',
            'doctor_diagnosis' => 'Kondisi fisik pasca persalinan baik. Tekanan darah 118/78 mmHg. ASI lancar.',
            'doctor_prescription' => 'Disarankan Suntik KB 3 Bulan atau IUD Tembaga. Pasien memilih suntik 3 bulan.',
        ]);

        // 7. KB Histories
        KbHistory::create([
            'user_id' => $patient->id,
            'method_name' => 'Suntik KB 3 Bulan (Depo Progestin)',
            'start_date' => now()->subMonths(3)->toDateString(),
            'end_date' => null,
            'is_current' => true,
            'doctor_bidan_name' => 'Bidan Ratna Dewi, S.ST, Bdn.',
            'side_effects_experienced' => 'Spotting / flek kecokelatan ringan di bulan ke-2, nafsu makan stabil.',
            'reason_stopped' => null,
            'notes' => 'Suntikan pertama setelah masa nifas selesai. Merasa nyaman dan ASI tetap deras.',
        ]);

        KbHistory::create([
            'user_id' => $patient->id,
            'method_name' => 'Kondom Pria & Kalender Alami',
            'start_date' => now()->subYears(2)->toDateString(),
            'end_date' => now()->subYear()->toDateString(),
            'is_current' => false,
            'doctor_bidan_name' => 'Mandiri bersama suami',
            'side_effects_experienced' => 'Tidak ada efek samping.',
            'reason_stopped' => 'Merencanakan program kehamilan anak pertama.',
            'notes' => 'Berhasil hamil sesuai rencana keluarga.',
        ]);

        // 8. Quiz Attempt
        QuizAttempt::create([
            'user_id' => $patient->id,
            'participant_name' => 'Anisa Rahmawati',
            'score' => 80,
            'total_questions' => 8,
            'correct_count' => 7,
            'badge_earned' => 'Sahabat FemCare Pintar',
            'details' => [
                'completion_time_sec' => 95,
                'feedback' => 'Pemahaman Anda mengenai kontrasepsi sudah sangat baik!',
            ],
        ]);
    }
}
