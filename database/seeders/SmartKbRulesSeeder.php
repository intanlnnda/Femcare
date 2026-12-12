<?php

namespace Database\Seeders;

use App\Models\AssessmentOption;
use App\Models\AssessmentQuestion;
use App\Models\AssessmentRule;
use App\Models\KbMethod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class SmartKbRulesSeeder extends Seeder
{
    /**
     * Seed 10 easy-to-understand, medically grounded Smart KB questions and rules
     * aligned with Alodokter, Eka Hospital, and BKKBN contraceptive guidance.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        AssessmentRule::truncate();
        AssessmentOption::truncate();
        AssessmentQuestion::truncate();
        Schema::enableForeignKeyConstraints();

        $methodsBySlug = KbMethod::all()->keyBy('slug');

        $questionsData = [
            // 1. Usia
            [
                'code' => 'age_group',
                'step_order' => 1,
                'input_type' => 'radio',
                'question' => 'Berapa usia kamu saat ini?',
                'description' => 'Usia membantu menentukan pilihan KB yang paling aman untuk tubuhmu.',
                'options' => [
                    [
                        'label' => 'Di bawah 20 tahun',
                        'value' => 'Di bawah 20 tahun',
                        'hint' => 'Masih muda dan ingin menunda kehamilan dulu.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Kondom', 'score_impact' => 15, 'explanation' => 'Sangat aman untuk usia muda tanpa memengaruhi kesuburan di masa depan.'],
                            ['target_type' => 'category', 'target_value' => 'Pil KB', 'score_impact' => 10, 'explanation' => 'Mudah dihentikan dan kesuburan cepat kembali saat siap punya anak.'],
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => 10, 'explanation' => 'Memberi perlindungan lama dan kesuburan langsung pulih setelah dilepas.'],
                            ['target_type' => 'category', 'target_value' => 'Kontrasepsi Mantap', 'score_impact' => -50, 'explanation' => 'KB permanen (steril) tidak dianjurkan di usia muda.'],
                        ],
                    ],
                    [
                        'label' => '20 – 34 tahun',
                        'value' => '20 – 34 tahun',
                        'hint' => 'Usia subur yang cocok untuk hampir semua pilihan KB.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => 10, 'explanation' => 'Cocok untuk mengatur jarak kehamilan di usia produktif.'],
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 10, 'explanation' => 'Sangat efektif melindungi di usia subur aktif.'],
                            ['target_type' => 'category', 'target_value' => 'Suntik KB', 'score_impact' => 5, 'explanation' => 'Pilihan praktis untuk menunda atau mengatur jarak anak.'],
                        ],
                    ],
                    [
                        'label' => '35 – 39 tahun',
                        'value' => '35 – 39 tahun',
                        'hint' => 'Perlu pilihan KB yang lebih ringan dan aman bagi kesehatan jantung & darah.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => 15, 'explanation' => 'Perlindungan jangka panjang tanpa beban berlebih untuk pembuluh darah.'],
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 10, 'explanation' => 'Kandungan obatnya dosis rendah sehingga relatif aman di usia 35 tahun ke atas.'],
                            ['target_type' => 'method', 'target_value' => 'pil-kb-kombinasi', 'score_impact' => -10, 'explanation' => 'Perlu dicek tekanan darah oleh dokter bila dipakai di usia 35 tahun ke atas.'],
                        ],
                    ],
                    [
                        'label' => '40 tahun ke atas',
                        'value' => '40 tahun ke atas',
                        'hint' => 'Mengutamakan KB yang paling lembut dan aman di usia matang.',
                        'rules' => [
                            ['target_type' => 'non_hormonal', 'target_value' => null, 'score_impact' => 15, 'explanation' => 'KB bebas hormon paling aman bagi jantung dan tekanan darah di usia 40 tahun ke atas.'],
                            ['target_type' => 'method', 'target_value' => 'iud-hormonal', 'score_impact' => 15, 'explanation' => 'Membantu menjaga haid tetap ringan menjelang masa menopause.'],
                            ['target_type' => 'method', 'target_value' => 'pil-kb-kombinasi', 'score_impact' => -20, 'explanation' => 'Pil KB kombinasi kurang disarankan di usia 40 tahun ke atas.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-1-bulan', 'score_impact' => -20, 'explanation' => 'Suntik 1 bulan kurang disarankan di usia 40 tahun ke atas; pilih alternatif yang lebih aman.'],
                        ],
                    ],
                ],
            ],

            // 2. Tujuan Rencana Keluarga
            [
                'code' => 'purpose',
                'step_order' => 2,
                'input_type' => 'radio',
                'question' => 'Apa tujuan utama kamu memakai KB sekarang?',
                'description' => 'Pilih jawaban yang paling sesuai dengan rencana keluargamu ke depan.',
                'options' => [
                    [
                        'label' => 'Menunda kehamilan anak pertama',
                        'value' => 'Menunda kehamilan anak pertama',
                        'hint' => 'Belum punya anak dan ingin cepat subur kembali ketika sudah siap hamil.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Pil KB', 'score_impact' => 15, 'explanation' => 'Kesuburan cepat kembali segera setelah berhenti minum pil.'],
                            ['target_type' => 'category', 'target_value' => 'Kondom', 'score_impact' => 15, 'explanation' => 'Tidak memengaruhi kesuburan sama sekali.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-3-bulan', 'score_impact' => -15, 'explanation' => 'Setelah berhenti suntik 3 bulan, kesuburan kadang butuh waktu 4–10 bulan untuk kembali.'],
                            ['target_type' => 'category', 'target_value' => 'Kontrasepsi Mantap', 'score_impact' => -60, 'explanation' => 'KB permanen hanya untuk yang sudah mantap tidak ingin punya anak lagi.'],
                        ],
                    ],
                    [
                        'label' => 'Mengatur jarak usia anak (misal menunggu 2–3 tahun lagi)',
                        'value' => 'Mengatur jarak usia anak (misal menunggu 2–3 tahun lagi)',
                        'hint' => 'Sudah punya anak dan ingin memberi jeda waktu yang sehat sebelum hamil lagi.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => 20, 'explanation' => 'Sangat pas untuk memberi jarak kehamilan 2–5 tahun dengan tingkat keberhasilan tinggi.'],
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 20, 'explanation' => 'Melindungi efektif hingga 3 tahun sehingga jarak antar anak terjaga baik.'],
                            ['target_type' => 'category', 'target_value' => 'Suntik KB', 'score_impact' => 10, 'explanation' => 'Membantu menunda kehamilan secara teratur sesuai rencana.'],
                        ],
                    ],
                    [
                        'label' => 'Sudah cukup anak / Tidak ingin hamil lagi sama sekali',
                        'value' => 'Sudah cukup anak / Tidak ingin hamil lagi sama sekali',
                        'hint' => 'Sudah mantap tidak berencana menambah anak di masa depan.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Kontrasepsi Mantap', 'score_impact' => 30, 'explanation' => 'Pilihan paling tepat bila sudah yakin tidak ingin menambah anak lagi.'],
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => 20, 'explanation' => 'Melindungi sangat lama (5–10 tahun) tanpa harus operasi.'],
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 15, 'explanation' => 'Efektivitas sangat tinggi untuk perlindungan jangka panjang.'],
                            ['target_type' => 'category', 'target_value' => 'Pil KB', 'score_impact' => -15, 'explanation' => 'Risiko lupa minum pil harian cukup besar bila tujuannya sudah tidak ingin hamil lagi.'],
                        ],
                    ],
                    [
                        'label' => 'Masih belum yakin, ingin pilihan yang fleksibel dulu',
                        'value' => 'Masih belum yakin, ingin pilihan yang fleksibel dulu',
                        'hint' => 'Ingin mencoba metode yang gampang dihentikan jika sewaktu-waktu berubah pikiran.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Kondom', 'score_impact' => 15, 'explanation' => 'Paling praktis dan fleksibel sambil memikirkan rencana keluarga.'],
                            ['target_type' => 'category', 'target_value' => 'Pil KB', 'score_impact' => 10, 'explanation' => 'Bisa dihentikan kapan saja jika rencana kehamilan berubah.'],
                        ],
                    ],
                ],
            ],

            // 3. Lama Penundaan
            [
                'code' => 'duration',
                'step_order' => 3,
                'input_type' => 'radio',
                'question' => 'Kira-kira berapa lama kamu ingin menunda kehamilan?',
                'description' => 'Agar metode KB yang dipilih sesuai dengan rencana waktumu.',
                'options' => [
                    [
                        'label' => 'Sebentar saja (kurang dari 1 tahun)',
                        'value' => 'Sebentar saja (kurang dari 1 tahun)',
                        'hint' => 'Berencana segera hamil lagi dalam waktu kurang dari setahun.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Kondom', 'score_impact' => 25, 'explanation' => 'Langsung bisa program hamil kapan pun kamu siap tanpa menunggu lama.'],
                            ['target_type' => 'category', 'target_value' => 'Pil KB', 'score_impact' => 20, 'explanation' => 'Cocok untuk jangka pendek karena kesuburan cepat pulih saat berhenti.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-1-bulan', 'score_impact' => 15, 'explanation' => 'Kesuburan lebih cepat kembali dibandingkan suntik 3 bulan.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-3-bulan', 'score_impact' => -20, 'explanation' => 'Kurang cocok untuk rencana pendek karena kesuburan perlu waktu berbulan-bulan untuk kembali.'],
                            ['target_type' => 'category', 'target_value' => 'Kontrasepsi Mantap', 'score_impact' => -50, 'explanation' => 'KB permanen tidak cocok untuk penundaan sementara.'],
                        ],
                    ],
                    [
                        'label' => 'Sekitar 1 – 2 tahun',
                        'value' => 'Sekitar 1 – 2 tahun',
                        'hint' => 'Ingin perlindungan aman untuk 1 sampai 2 tahun ke depan.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Suntik KB', 'score_impact' => 20, 'explanation' => 'Banyak dipilih wanita Indonesia untuk menunda kehamilan 1–2 tahun.'],
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 15, 'explanation' => 'Bisa dilepas di bidan/dokter kapan pun kamu ingin hamil lagi.'],
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => 15, 'explanation' => 'Melindungi aman dan kesuburan cepat pulih setelah alat dilepas.'],
                        ],
                    ],
                    [
                        'label' => 'Cukup lama (3 – 5 tahun)',
                        'value' => 'Cukup lama (3 – 5 tahun)',
                        'hint' => 'Tidak mau repot gonta-ganti alat KB selama beberapa tahun.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 25, 'explanation' => 'Tahan melindungi selama 3 tahun penuh dalam satu kali pasang.'],
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => 25, 'explanation' => 'Melindungi 3–10 tahun dengan tingkat keberhasilan sangat tinggi (>99%).'],
                            ['target_type' => 'category', 'target_value' => 'Pil KB', 'score_impact' => -10, 'explanation' => 'Harus ingat minum setiap hari selama bertahun-tahun.'],
                        ],
                    ],
                    [
                        'label' => 'Sangat lama (lebih dari 5 tahun atau selamanya)',
                        'value' => 'Sangat lama (lebih dari 5 tahun atau selamanya)',
                        'hint' => 'Ingin perlindungan sangat awet atau permanen.',
                        'rules' => [
                            ['target_type' => 'method', 'target_value' => 'iud-tembaga', 'score_impact' => 30, 'explanation' => 'Bisa melindungi hingga 8–10 tahun tanpa perlu diganti sering-sering.'],
                            ['target_type' => 'category', 'target_value' => 'Kontrasepsi Mantap', 'score_impact' => 25, 'explanation' => 'Perlindungan permanen seumur hidup dalam satu kali tindakan medis.'],
                            ['target_type' => 'method', 'target_value' => 'iud-hormonal', 'score_impact' => 20, 'explanation' => 'Melindungi hingga 5 tahun dengan efektivitas sangat tinggi.'],
                        ],
                    ],
                ],
            ],

            // 4. Menyusui & Melahirkan
            [
                'code' => 'breastfeeding_status',
                'step_order' => 4,
                'input_type' => 'radio',
                'question' => 'Apakah kamu sedang menyusui atau baru saja melahirkan?',
                'description' => 'Ada jenis KB tertentu yang bisa membuat ASI berkurang, sehingga ibu menyusui perlu memilih KB yang aman bagi ASI.',
                'options' => [
                    [
                        'label' => 'Tidak sedang hamil dan tidak menyusui',
                        'value' => 'Tidak sedang hamil dan tidak menyusui',
                        'hint' => 'Tidak ada batasan terkait ASI.',
                        'rules' => [
                            ['target_type' => 'method', 'target_value' => 'metode-mal', 'score_impact' => -50, 'explanation' => 'KB menyusui alami (MAL) hanya bisa dipakai ibu yang menyusui penuh bayi < 6 bulan.'],
                            ['target_type' => 'all', 'target_value' => null, 'score_impact' => 5, 'explanation' => 'Kondisi tidak menyusui membuat hampir semua jenis KB dapat dipertimbangkan.'],
                        ],
                    ],
                    [
                        'label' => 'Sedang menyusui penuh bayi usia di bawah 6 bulan',
                        'value' => 'Sedang menyusui penuh bayi usia di bawah 6 bulan',
                        'hint' => 'Sangat penting menjaga agar produksi ASI tetap banyak.',
                        'rules' => [
                            ['target_type' => 'breastfeeding_safe', 'target_value' => '1', 'score_impact' => 25, 'explanation' => 'Aman untuk ibu menyusui dan tidak membuat ASI berkurang.'],
                            ['target_type' => 'breastfeeding_safe', 'target_value' => '0', 'score_impact' => -50, 'explanation' => 'Tidak disarankan untuk ibu menyusui bayi < 6 bulan karena dapat menurunkan jumlah ASI.'],
                            ['target_type' => 'method', 'target_value' => 'metode-mal', 'score_impact' => 20, 'explanation' => 'Bisa menjadi pilihan alami sementara bila bayi disusui penuh & ibu belum haid lagi.'],
                        ],
                    ],
                    [
                        'label' => 'Sedang menyusui bayi usia 6 bulan ke atas (sudah MPASI)',
                        'value' => 'Sedang menyusui bayi usia 6 bulan ke atas (sudah MPASI)',
                        'hint' => 'Tetap mengutamakan pilihan KB yang ramah bagi kelancaran ASI.',
                        'rules' => [
                            ['target_type' => 'breastfeeding_safe', 'target_value' => '1', 'score_impact' => 15, 'explanation' => 'Mendukung kelancaran menyusui hingga anak berusia 2 tahun.'],
                            ['target_type' => 'breastfeeding_safe', 'target_value' => '0', 'score_impact' => -25, 'explanation' => 'Sebaiknya tetap memilih KB yang tidak mengganggu ASI selama masih aktif menyusui.'],
                            ['target_type' => 'method', 'target_value' => 'metode-mal', 'score_impact' => -40, 'explanation' => 'KB alami menyusui (MAL) tidak lagi efektif setelah bayi berumur ≥ 6 bulan.'],
                        ],
                    ],
                    [
                        'label' => 'Baru saja melahirkan (kurang dari 6 minggu)',
                        'value' => 'Baru saja melahirkan (kurang dari 6 minggu)',
                        'hint' => 'Sedang dalam masa pemulihan setelah persalinan.',
                        'rules' => [
                            ['target_type' => 'method', 'target_value' => 'kondom-pria', 'score_impact' => 20, 'explanation' => 'Aman langsung dipakai kapan saja saat masa pemulihan pascamelahirkan.'],
                            ['target_type' => 'method', 'target_value' => 'mini-pil-progestin', 'score_impact' => 15, 'explanation' => 'Pil khusus ibu menyusui yang aman setelah melahirkan tanpa mengurangi ASI.'],
                            ['target_type' => 'method', 'target_value' => 'iud-tembaga', 'score_impact' => 15, 'explanation' => 'IUD dapat dipasang setelah melahirkan sesuai jadwal kontrol bidan/dokter.'],
                            ['target_type' => 'breastfeeding_safe', 'target_value' => '0', 'score_impact' => -50, 'explanation' => 'KB kombinasi (suntik 1 bulan / pil biasa) dilarang di awal masa pemulihan melahirkan.'],
                        ],
                    ],
                ],
            ],

            // 5. Kebiasaan Harian & Kepatuhan (Alodokter emphasis: telaten vs pelupa)
            [
                'code' => 'preference',
                'step_order' => 5,
                'input_type' => 'radio',
                'question' => 'Bagaimana kebiasaanmu sehari-hari dalam mengingat jadwal?',
                'description' => 'Sesuaikan dengan rutinitasmu supaya aman dan tidak sampai kecolongan karena lupa.',
                'options' => [
                    [
                        'label' => 'Saya mudah lupa — ingin KB yang sekali pasang lalu beres bertahun-tahun',
                        'value' => 'Saya mudah lupa — ingin KB yang sekali pasang lalu beres bertahun-tahun',
                        'hint' => 'Tidak mau repot mengingat minum obat harian atau jadwal suntik rutin.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => 25, 'explanation' => 'Sangat praktis, tinggal pasang sekali tanpa perlu diingat tiap hari.'],
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 25, 'explanation' => 'Tidak ada risiko lupa jadwal selama 3 tahun penuh.'],
                            ['target_type' => 'category', 'target_value' => 'Pil KB', 'score_impact' => -30, 'explanation' => 'Pil KB wajib diminum tepat waktu setiap hari agar tidak kebobolan.'],
                            ['target_type' => 'method', 'target_value' => 'mini-pil-progestin', 'score_impact' => -35, 'explanation' => 'Mini Pil tidak boleh telat diminum lebih dari 3 jam dari jadwal harian.'],
                        ],
                    ],
                    [
                        'label' => 'Saya telaten — sanggup minum pil KB setiap hari di jam yang sama',
                        'value' => 'Saya telaten — sanggup minum pil KB setiap hari di jam yang sama',
                        'hint' => 'Terbiasa rutin atau menggunakan alarm pengingat setiap hari.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Pil KB', 'score_impact' => 25, 'explanation' => 'Bila diminum disiplin setiap hari, efektivitas Pil KB sangat tinggi.'],
                        ],
                    ],
                    [
                        'label' => 'Saya nyaman datang kontrol ke bidan atau dokter tiap 1–3 bulan sekali',
                        'value' => 'Saya nyaman datang kontrol ke bidan atau dokter tiap 1–3 bulan sekali',
                        'hint' => 'Lebih suka disuntik berkala daripada minum pil harian.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Suntik KB', 'score_impact' => 25, 'explanation' => 'Praktis, cukup datang kontrol ulang tiap 1 atau 3 bulan ke klinik/bidan.'],
                        ],
                    ],
                    [
                        'label' => 'Saya hanya ingin pakai pengaman saat berhubungan intim saja',
                        'value' => 'Saya hanya ingin pakai pengaman saat berhubungan intim saja',
                        'hint' => 'Tidak ingin memakai obat atau alat apa pun terus-menerus.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Kondom', 'score_impact' => 30, 'explanation' => 'Hanya dipakai saat berhubungan intim tanpa jadwal harian atau bulanan.'],
                        ],
                    ],
                ],
            ],

            // 6. Kondisi Haid
            [
                'code' => 'menstrual_pattern',
                'step_order' => 6,
                'input_type' => 'radio',
                'question' => 'Bagaimana kondisi haidmu selama ini, dan apa yang kamu harapkan?',
                'description' => 'Setiap alat KB bisa membuat haid jadi lebih teratur, lebih ringan, lebih jarang, atau sedikit lebih banyak.',
                'options' => [
                    [
                        'label' => 'Sering nyeri haid hebat atau darah haid keluar sangat banyak',
                        'value' => 'Sering nyeri haid hebat atau darah haid keluar sangat banyak',
                        'hint' => 'Ingin KB yang bisa membantu meredakan kram dan derasnya haid.',
                        'rules' => [
                            ['target_type' => 'method', 'target_value' => 'iud-hormonal', 'score_impact' => 30, 'explanation' => 'Sangat membantu mengurangi nyeri kram dan volume darah haid secara signifikan.'],
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 15, 'explanation' => 'Membantu menipiskan dinding rahim sehingga nyeri haid berkurang.'],
                            ['target_type' => 'method', 'target_value' => 'pil-kb-kombinasi', 'score_impact' => 15, 'explanation' => 'Membantu siklus haid lebih teratur dan nyeri perut lebih ringan.'],
                            ['target_type' => 'method', 'target_value' => 'iud-tembaga', 'score_impact' => -30, 'explanation' => 'IUD Tembaga bisa membuat darah haid keluar lebih banyak dan kram di bulan awal.'],
                        ],
                    ],
                    [
                        'label' => 'Saya ingin haid tetap datang teratur setiap bulan seperti biasa',
                        'value' => 'Saya ingin haid tetap datang teratur setiap bulan seperti biasa',
                        'hint' => 'Merasa lebih tenang kalau jadwal haid datang rutin tiap bulan.',
                        'rules' => [
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-1-bulan', 'score_impact' => 20, 'explanation' => 'Menjaga siklus haid tetap datang teratur setiap bulan.'],
                            ['target_type' => 'method', 'target_value' => 'pil-kb-kombinasi', 'score_impact' => 20, 'explanation' => 'Membantu jadwal datang bulan teratur setiap 28 hari.'],
                            ['target_type' => 'method', 'target_value' => 'iud-tembaga', 'score_impact' => 15, 'explanation' => 'Tidak memengaruhi pola alami tubuh sehingga kamu tetap haid tiap bulan.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-3-bulan', 'score_impact' => -15, 'explanation' => 'Suntik 3 bulan sering membuat haid tidak teratur atau berhenti sementara.'],
                        ],
                    ],
                    [
                        'label' => 'Tidak masalah jika haid jadi jarang, flek ringan, atau berhenti sementara',
                        'value' => 'Tidak masalah jika haid jadi jarang, flek ringan, atau berhenti sementara',
                        'hint' => 'Yang penting praktis dan efektif mencegah kehamilan.',
                        'rules' => [
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-3-bulan', 'score_impact' => 15, 'explanation' => 'Efek samping berupa haid menjadi lebih jarang sangat umum dan aman secara medis.'],
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 15, 'explanation' => 'Perubahan pola haid ringan tidak mengganggu keamanan perlindungan KB.'],
                            ['target_type' => 'method', 'target_value' => 'iud-hormonal', 'score_impact' => 15, 'explanation' => 'Membuat haid menjadi sangat ringan atau berhenti tanpa bahaya kesehatan.'],
                        ],
                    ],
                    [
                        'label' => 'Haid saya normal dan tidak masalah dengan perubahan jadwal haid',
                        'value' => 'Haid saya normal dan tidak masalah dengan perubahan jadwal haid',
                        'hint' => 'Terbuka dengan berbagai pilihan KB.',
                        'rules' => [
                            ['target_type' => 'all', 'target_value' => null, 'score_impact' => 5, 'explanation' => 'Siklus haid yang normal memudahkan pemilihan berbagai jenis KB.'],
                        ],
                    ],
                ],
            ],

            // 7. Kekhawatiran Efek Samping (Bahasa Awam — pengganti istilah medis hormonal/non-hormonal)
            [
                'code' => 'side_effect_preference',
                'step_order' => 7,
                'input_type' => 'radio',
                'question' => 'Hal apa yang paling ingin kamu hindari dari efek samping KB?',
                'description' => 'Setiap wanita punya kenyamanan tubuh berbeda. Pilih yang paling sesuai dengan keinginanmu.',
                'options' => [
                    [
                        'label' => 'Tidak ingin berat badan naik, jerawatan, atau mood gampang berubah',
                        'value' => 'Tidak ingin berat badan naik, jerawatan, atau mood gampang berubah',
                        'hint' => 'Lebih suka KB alami tanpa memasukkan obat/hormon tambahan ke dalam tubuh.',
                        'rules' => [
                            ['target_type' => 'non_hormonal', 'target_value' => null, 'score_impact' => 30, 'explanation' => 'Tidak mengandung hormon tambahan sehingga tidak memengaruhi berat badan, kulit, atau suasana hati.'],
                            ['target_type' => 'hormonal', 'target_value' => null, 'score_impact' => -20, 'explanation' => 'KB berobat/hormon kadang memicu kenaikan berat badan atau perubahan suasana hati pada sebagian wanita.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-3-bulan', 'score_impact' => -15, 'explanation' => 'Suntik 3 bulan paling sering membuat nafsu makan dan berat badan naik.'],
                        ],
                    ],
                    [
                        'label' => 'Ingin berat badan tetap terjaga, tapi tetap butuh KB yang sangat kuat mencegah hamil',
                        'value' => 'Ingin berat badan tetap terjaga, tapi tetap butuh KB yang sangat kuat mencegah hamil',
                        'hint' => 'Mengutamakan efektivitas tinggi dengan pengaruh berat badan minimal.',
                        'rules' => [
                            ['target_type' => 'method', 'target_value' => 'iud-tembaga', 'score_impact' => 20, 'explanation' => 'Bebas obat/hormon (tidak bikin gemuk) dan sangat efektif >99%.'],
                            ['target_type' => 'method', 'target_value' => 'iud-hormonal', 'score_impact' => 15, 'explanation' => 'Obatnya bekerja khusus di rahim saja sehingga pengaruhnya ke berat badan sangat kecil.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-3-bulan', 'score_impact' => -20, 'explanation' => 'Suntik 3 bulan kerap dikaitkan dengan kenaikan berat badan pada beberapa pengguna.'],
                        ],
                    ],
                    [
                        'label' => 'Ingin KB yang sekalian membantu kulit lebih bersih dari jerawat & haid teratur',
                        'value' => 'Ingin KB yang sekalian membantu kulit lebih bersih dari jerawat & haid teratur',
                        'hint' => 'Nyaman memakai KB yang juga menjaga keseimbangan siklus bulanan.',
                        'rules' => [
                            ['target_type' => 'method', 'target_value' => 'pil-kb-kombinasi', 'score_impact' => 20, 'explanation' => 'Sering membantu mengurangi jerawat dan melancarkan siklus haid bulanan.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-1-bulan', 'score_impact' => 15, 'explanation' => 'Membantu menstabilkan siklus datang bulan secara rutin.'],
                        ],
                    ],
                    [
                        'label' => 'Tidak terlalu khawatir soal efek samping ringan, yang penting paling ampuh mencegah kehamilan',
                        'value' => 'Tidak terlalu khawatir soal efek samping ringan, yang penting paling ampuh mencegah kehamilan',
                        'hint' => 'Fokus utama adalah keamanan dan tingkat keberhasilan KB.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 15, 'explanation' => 'Tingkat keberhasilan mencapai 99,9% mencegah kehamilan.'],
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => 15, 'explanation' => 'Memiliki tingkat efektivitas di atas 99%.'],
                        ],
                    ],
                ],
            ],

            // 8. Riwayat Penyakit (Bahasa Awam)
            [
                'code' => 'medical_risks',
                'step_order' => 8,
                'input_type' => 'checkbox',
                'question' => 'Apakah kamu pernah atau sedang mengalami kondisi kesehatan berikut ini?',
                'description' => 'Pilih semua yang sesuai dengan kondisimu. Jika sehat tanpa keluhan, pilih opsi paling bawah.',
                'options' => [
                    [
                        'label' => 'Tekanan darah tinggi (darah tinggi / hipertensi)',
                        'value' => 'Tekanan darah tinggi (darah tinggi / hipertensi)',
                        'hint' => 'Tensi sering tinggi di atas batas normal (≥ 140/90).',
                        'rules' => [
                            ['target_type' => 'non_hormonal', 'target_value' => null, 'score_impact' => 25, 'explanation' => 'Aman untuk penderita tekanan darah tinggi karena bebas obat/hormon.'],
                            ['target_type' => 'method', 'target_value' => 'pil-kb-kombinasi', 'score_impact' => -45, 'explanation' => 'Tidak disarankan bagi penderita darah tinggi karena bisa memperberat tekanan darah.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-1-bulan', 'score_impact' => -45, 'explanation' => 'Suntik 1 bulan kurang aman untuk penderita tekanan darah tinggi.'],
                        ],
                    ],
                    [
                        'label' => 'Sakit kepala sebelah parah (migrain) disertai pandangan berkunang-kunang',
                        'value' => 'Sakit kepala sebelah parah (migrain) disertai pandangan berkunang-kunang',
                        'hint' => 'Migrain berat hingga mata silau atau kesemutan.',
                        'rules' => [
                            ['target_type' => 'non_hormonal', 'target_value' => null, 'score_impact' => 25, 'explanation' => 'Bebas hormon sehingga aman dan tidak memicu serangan migrain.'],
                            ['target_type' => 'method', 'target_value' => 'pil-kb-kombinasi', 'score_impact' => -50, 'explanation' => 'Dilarang bagi penderita migrain berat dengan gangguan penglihatan.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-1-bulan', 'score_impact' => -50, 'explanation' => 'Tidak disarankan pada penderita migrain berat.'],
                        ],
                    ],
                    [
                        'label' => 'Penyakit jantung, riwayat penyumbatan pembuluh darah, atau stroke',
                        'value' => 'Penyakit jantung, riwayat penyumbatan pembuluh darah, atau stroke',
                        'hint' => 'Memerlukan KB yang benar-benar aman untuk aliran darah dan jantung.',
                        'rules' => [
                            ['target_type' => 'non_hormonal', 'target_value' => null, 'score_impact' => 30, 'explanation' => 'Metode tanpa hormon paling aman untuk kesehatan jantung dan pembuluh darah.'],
                            ['target_type' => 'method', 'target_value' => 'pil-kb-kombinasi', 'score_impact' => -55, 'explanation' => 'Tidak boleh digunakan jika memiliki riwayat penyakit jantung atau stroke.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-1-bulan', 'score_impact' => -55, 'explanation' => 'Tidak boleh digunakan pada riwayat gangguan jantung dan aliran darah.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-3-bulan', 'score_impact' => -20, 'explanation' => 'Harus dikonsultasikan dan disetujui dokter terlebih dahulu sebelum memakai suntik 3 bulan.'],
                        ],
                    ],
                    [
                        'label' => 'Penyakit gula (diabetes), sakit liver/hati, atau riwayat benjolan/tumor payudara',
                        'value' => 'Penyakit gula (diabetes), sakit liver/hati, atau riwayat benjolan/tumor payudara',
                        'hint' => 'Sebisa mungkin menghindari KB yang mengandung obat hormon.',
                        'rules' => [
                            ['target_type' => 'non_hormonal', 'target_value' => null, 'score_impact' => 35, 'explanation' => 'Pilihan paling aman karena tidak mengandung hormon tambahan.'],
                            ['target_type' => 'hormonal', 'target_value' => null, 'score_impact' => -45, 'explanation' => 'KB berobat/hormon kurang disarankan bila ada riwayat gangguan hati atau tumor payudara.'],
                        ],
                    ],
                    [
                        'label' => 'Memiliki kebiasaan merokok aktif (terutama usia 35 tahun ke atas)',
                        'value' => 'Memiliki kebiasaan merokok aktif (terutama usia 35 tahun ke atas)',
                        'hint' => 'Perokok di atas 35 tahun sebaiknya menghindari pil kombinasi dan suntik 1 bulan.',
                        'rules' => [
                            ['target_type' => 'non_hormonal', 'target_value' => null, 'score_impact' => 20, 'explanation' => 'Lebih aman untuk kesehatan pembuluh darah bagi perokok.'],
                            ['target_type' => 'method', 'target_value' => 'pil-kb-kombinasi', 'score_impact' => -40, 'explanation' => 'Kurang aman bagi perokok usia 35 tahun ke atas.'],
                            ['target_type' => 'method', 'target_value' => 'suntik-kb-1-bulan', 'score_impact' => -40, 'explanation' => 'Sebaiknya diganti dengan metode lain bagi perokok usia 35 tahun ke atas.'],
                        ],
                    ],
                    [
                        'label' => 'Tidak memiliki riwayat penyakit di atas (kondisi tubuh sehat)',
                        'value' => 'Tidak memiliki riwayat penyakit di atas (kondisi tubuh sehat)',
                        'hint' => 'Tubuh dalam keadaan sehat dan tidak punya pantangan medis khusus.',
                        'rules' => [
                            ['target_type' => 'all', 'target_value' => null, 'score_impact' => 5, 'explanation' => 'Kondisi tubuh sehat membuat kamu leluasa memilih jenis KB yang nyaman.'],
                        ],
                    ],
                ],
            ],

            // 9. Kondisi Area Kewanitaan, Kurang Darah & Perlindungan Penyakit Menular
            [
                'code' => 'reproductive_infection',
                'step_order' => 9,
                'input_type' => 'radio',
                'question' => 'Apakah kamu punya keluhan di area kewanitaan atau kebutuhan perlindungan tambahan?',
                'description' => 'Alat spiral (IUD) misalnya tidak boleh dipasang saat sedang infeksi parah, dan hanya kondom yang mencegah penyakit menular.',
                'options' => [
                    [
                        'label' => 'Sehat, tidak ada keputihan berbau, nyeri perut bawah, atau kurang darah',
                        'value' => 'Sehat, tidak ada keputihan berbau, nyeri perut bawah, atau kurang darah',
                        'hint' => 'Tidak ada keluhan di area kewanitaan.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => 10, 'explanation' => 'Area kewanitaan sehat sangat mendukung pemasangan KB spiral (IUD) dengan aman.'],
                        ],
                    ],
                    [
                        'label' => 'Sedang mengalami keputihan parah berbau, gatal, atau nyeri panggul/perut bawah',
                        'value' => 'Sedang mengalami keputihan parah berbau, gatal, atau nyeri panggul/perut bawah',
                        'hint' => 'Sebaiknya diobati dulu ke dokter/bidan sebelum memasang alat di dalam rahim.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => -45, 'explanation' => 'KB spiral (IUD) harus ditunda sampai infeksi atau keputihan parah sembuh total.'],
                            ['target_type' => 'category', 'target_value' => 'Kondom', 'score_impact' => 25, 'explanation' => 'Membantu menjaga kebersihan dan mencegah penularan infeksi selama pengobatan.'],
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 10, 'explanation' => 'Dipasang di lengan sehingga tidak melewati area kewanitaan.'],
                        ],
                    ],
                    [
                        'label' => 'Sering pusing lemas karena kurang darah (anemia / HB rendah)',
                        'value' => 'Sering pusing lemas karena kurang darah (anemia / HB rendah)',
                        'hint' => 'Sebaiknya memilih KB yang tidak membuat darah haid keluar makin banyak.',
                        'rules' => [
                            ['target_type' => 'method', 'target_value' => 'iud-tembaga', 'score_impact' => -30, 'explanation' => 'IUD Tembaga bisa membuat darah haid lebih banyak sehingga kurang cocok jika sering kurang darah.'],
                            ['target_type' => 'method', 'target_value' => 'iud-hormonal', 'score_impact' => 20, 'explanation' => 'Membantu mengurangi darah haid berlebih sehingga ramah bagi yang sering kurang darah.'],
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 10, 'explanation' => 'Mengurangi volume darah haid sehingga aman bagi penderita kurang darah.'],
                        ],
                    ],
                    [
                        'label' => 'Ingin sekaligus mencegah penularan penyakit menular seksual (infeksi kelamin)',
                        'value' => 'Ingin sekaligus mencegah penularan penyakit menular seksual (infeksi kelamin)',
                        'hint' => 'Mengutamakan perlindungan ganda selain mencegah kehamilan.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Kondom', 'score_impact' => 35, 'explanation' => 'Satu-satunya alat KB yang sekaligus melindungi dari penyakit menular seksual.'],
                        ],
                    ],
                ],
            ],

            // 10. Kenyamanan Cara Pemakaian
            [
                'code' => 'procedure_comfort',
                'step_order' => 10,
                'input_type' => 'radio',
                'question' => 'Cara pemakaian atau pemasangan KB seperti apa yang paling membuatmu nyaman?',
                'description' => 'Pilih cara yang paling tidak membuatmu takut atau cemas.',
                'options' => [
                    [
                        'label' => 'Saya tidak masalah dipasang alat spiral kecil di rahim (IUD) oleh bidan/dokter',
                        'value' => 'Saya tidak masalah dipasang alat spiral kecil di rahim (IUD) oleh bidan/dokter',
                        'hint' => 'Pemasangan hanya beberapa menit dan awet bertahun-tahun.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => 15, 'explanation' => 'Siap menjalani pemasangan cepat agar terlindungi bertahun-tahun.'],
                        ],
                    ],
                    [
                        'label' => 'Saya lebih nyaman dipasang susuk kecil di lengan atas daripada alat di area intim',
                        'value' => 'Saya lebih nyaman dipasang susuk kecil di lengan atas daripada alat di area intim',
                        'hint' => 'Tidak perlu pemeriksaan di area kewanitaan saat pemasangan.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => 25, 'explanation' => 'Dipasang praktis di bawah kulit lengan atas dengan bius lokal ringan.'],
                            ['target_type' => 'category', 'target_value' => 'IUD / AKDR', 'score_impact' => -15, 'explanation' => 'Memerlukan pemasangan melalui area kewanitaan ke dalam rahim.'],
                        ],
                    ],
                    [
                        'label' => 'Saya takut jarum suntik dan takut tindakan pemasangan alat ke tubuh',
                        'value' => 'Saya takut jarum suntik dan takut tindakan pemasangan alat ke tubuh',
                        'hint' => 'Lebih nyaman hanya minum pil atau memakai pengaman luar.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Pil KB', 'score_impact' => 20, 'explanation' => 'Cukup diminum tanpa jarum suntik maupun pemasangan alat.'],
                            ['target_type' => 'category', 'target_value' => 'Kondom', 'score_impact' => 20, 'explanation' => 'Bebas jarum, bebas obat minum, dan tidak dipasang di dalam tubuh.'],
                            ['target_type' => 'category', 'target_value' => 'Suntik KB', 'score_impact' => -20, 'explanation' => 'Membutuhkan penyuntikan rutin di klinik atau bidan.'],
                            ['target_type' => 'category', 'target_value' => 'Implan / Susuk', 'score_impact' => -20, 'explanation' => 'Melibatkan suntikan bius dan pemasangan batang susuk kecil di lengan.'],
                            ['target_type' => 'category', 'target_value' => 'Kontrasepsi Mantap', 'score_impact' => -25, 'explanation' => 'Memerlukan tindakan operasi medis di rumah sakit.'],
                        ],
                    ],
                    [
                        'label' => 'Saya siap menjalani tindakan operasi kecil (steril) jika memang sudah cukup anak',
                        'value' => 'Saya siap menjalani tindakan operasi kecil (steril) jika memang sudah cukup anak',
                        'hint' => 'Menginginkan perlindungan permanen seumur hidup.',
                        'rules' => [
                            ['target_type' => 'category', 'target_value' => 'Kontrasepsi Mantap', 'score_impact' => 25, 'explanation' => 'Kesiapan prosedur medis memudahkan pelaksanaan KB mantap dengan hasil permanen 99,5%.'],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($questionsData as $qData) {
            $question = AssessmentQuestion::create([
                'code' => $qData['code'],
                'step_order' => $qData['step_order'],
                'input_type' => $qData['input_type'],
                'question' => $qData['question'],
                'description' => $qData['description'],
                'is_required' => true,
                'is_active' => true,
            ]);

            foreach ($qData['options'] as $idx => $optData) {
                $option = AssessmentOption::create([
                    'question_id' => $question->id,
                    'label' => $optData['label'],
                    'value' => $optData['value'],
                    'hint' => $optData['hint'] ?? null,
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);

                foreach ($optData['rules'] as $ruleData) {
                    $methodId = null;
                    if ($ruleData['target_type'] === 'method' && isset($ruleData['target_value'])) {
                        $methodId = $methodsBySlug[$ruleData['target_value']]->id ?? null;
                    }

                    AssessmentRule::create([
                        'option_id' => $option->id,
                        'target_type' => $ruleData['target_type'],
                        'target_value' => $ruleData['target_value'],
                        'kb_method_id' => $methodId,
                        'score_impact' => $ruleData['score_impact'],
                        'explanation' => $ruleData['explanation'],
                    ]);
                }
            }
        }
    }
}
