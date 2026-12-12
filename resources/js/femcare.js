/**
 * FemCare - Initial Mock Database & Reference Knowledge Base
 * Berisi data metode KB medis, dokter/bidan, kriteria sistem pakar, dan quiz edukatif.
 */

const FEMCARE_INITIAL_DATA = {
  // 1. Data Metode KB (Lengkap dengan data medis BKKBN & WHO)
  methods: [
    {
      id: "iud-copper",
      name: "IUD Tembaga (Copper T)",
      category: "Non-Hormonal",
      type: "Jangka Panjang (LARC)",
      duration: "5 - 10 Tahun",
      effectiveness: "99.2%",
      shortDesc: "Alat kontrasepsi kecil berbentuk T yang dimasukkan ke dalam rahim tanpa mengganggu hormon alami tubuh.",
      howItWorks: "Melepaskan ion tembaga alami yang menghalangi sperma mencapai sel telur serta mencegah implantasi.",
      pros: [
        "Sangat efektif & bekerja hingga 10 tahun",
        "Sama sekali tidak mengandung hormon sintetis",
        "Tidak mempengaruhi produksi & kualitas ASI",
        "Kesuburan langsung kembali segera setelah dilepas",
        "Aman bagi penderita hipertensi & perokok"
      ],
      cons: [
        "Membutuhkan pemasangan oleh dokter/bidan terlatih",
        "Bisa menyebabkan kram & haid lebih deras di 3-6 bulan pertama"
      ],
      sideEffects: "Haid mungkin lebih banyak atau flek ringan di awal pemasangan.",
      cautions: "Tidak dianjurkan untuk wanita dengan infeksi panggul aktif atau riwayat kanker serviks.",
      idealFor: "Ibu menyusui, penderita tekanan darah tinggi, atau wanita yang ingin KB jangka panjang bebas hormon.",
      icon: "shield-check"
    },
    {
      id: "iud-hormonal",
      name: "IUD Hormonal (LNG-IUS)",
      category: "Hormonal (Progestin)",
      type: "Jangka Panjang (LARC)",
      duration: "3 - 5 Tahun",
      effectiveness: "99.8%",
      shortDesc: "IUD yang melepaskan hormon progestin dosis rendah lokal langsung di dalam rahim.",
      howItWorks: "Mengentalkan lendir leher rahim sehingga sperma sulit lewat dan menipiskan dinding rahim.",
      pros: [
        "Tingkat kegagalan sangat rendah (<0.2%)",
        "Sangat ampuh mengurangi nyeri haid (dismenore) dan pendarahan hebat",
        "Dosis hormon bekerja lokal sehingga minim efek samping sistemik",
        "Aman untuk ibu menyusui setelah 6 minggu pasca salin"
      ],
      cons: [
        "Biaya pemasangan awal relatif lebih tinggi",
        "Siklus haid mungkin menjadi sangat sedikit atau tidak haid sama sekali (amenore fisiologis)"
      ],
      sideEffects: "Bercak darah (spotting) di awal, lalu haid berangsur-angsur menjadi sangat ringan.",
      cautions: "Perlu pemeriksaan awal USG atau panggul sebelum insersi.",
      idealFor: "Wanita dengan keluhan haid berlebih atau kram berat yang menginginkan proteksi jangka panjang.",
      icon: "activity"
    },
    {
      id: "implan",
      name: "Implan / Susuk KB (2 Batang)",
      category: "Hormonal (Progestin)",
      type: "Jangka Panjang (LARC)",
      duration: "3 Tahun",
      effectiveness: "99.95%",
      shortDesc: "Batang lentur kecil seukuran korek api yang disusupkan di bawah kulit lengan atas.",
      howItWorks: "Melepaskan progestin perlahan untuk mencegah ovulasi dan mengentalkan lendir serviks.",
      pros: [
        "Metode paling efektif dari semua kontrasepsi reversibel",
        "Praktis: dipasang sekali untuk perlindungan 3 tahun penuh",
        "Tidak mengganggu kenikmatan seksual & aktivitas harian",
        "Aman untuk ibu yang sedang menyusui (tanpa estrogen)"
      ],
      cons: [
        "Pemasangan & pelepasan memerlukan prosedur bedah minor oleh nakes",
        "Bisa menimbulkan perubahan pola menstruasi"
      ],
      sideEffects: "Perubahan pola haid (flek atau tidak haid), sakit kepala ringan temporer.",
      cautions: "Pastikan area pemasangan tetap bersih dan kering selama 3 hari pertama.",
      idealFor: "Wanita sibuk/pelupa yang ingin efektivitas maksimal tanpa rutinitas minum pil.",
      icon: "zap"
    },
    {
      id: "suntik-3bln",
      name: "Suntik KB 3 Bulan (Depo Progestin)",
      category: "Hormonal (Progestin)",
      type: "Jangka Menengah",
      duration: "3 Bulan (12 Minggu)",
      effectiveness: "96% - 99%",
      shortDesc: "Injeksi intramuskular hormon progestin yang diberikan secara berkala setiap 3 bulan sekali.",
      howItWorks: "Menghentikan pelepasan sel telur (ovulasi) dan mempertebal lendir rahim.",
      pros: [
        "Sangat aman bagi ibu menyusui (tidak menghambat air susu)",
        "Tidak perlu mengingat minum obat setiap hari",
        "Privasi terjaga dan mudah diakses di posyandu, bidan, maupun klinik"
      ],
      cons: [
        "Perlu kembali ke klinik tepat waktu setiap 12 minggu",
        "Kembalinya kesuburan membutuhkan waktu 6-10 bulan setelah suntikan dihentikan",
        "Dapat memicu kenaikan nafsu makan/berat badan pada beberapa orang"
      ],
      sideEffects: "Haid tidak teratur atau berhenti haid sementara waktu, perubahan mood ringan.",
      cautions: "Tidak disarankan bagi yang berencana hamil kembali dalam jangka waktu sangat dekat.",
      idealFor: "Ibu menyusui yang ingin KB berkala tanpa perlu disiplin harian.",
      icon: "calendar-clock"
    },
    {
      id: "suntik-1bln",
      name: "Suntik KB 1 Bulan (Kombinasi)",
      category: "Hormonal (Kombinasi)",
      type: "Jangka Pendek",
      duration: "1 Bulan (4 Minggu)",
      effectiveness: "97% - 99%",
      shortDesc: "Injeksi bulanan mengandung kombinasi hormon estrogen dan progestin untuk siklus yang lebih teratur.",
      howItWorks: "Kombinasi hormon mencegah pematangan telur sekaligus menjaga keteraturan siklus darah bulanan.",
      pros: [
        "Siklus menstruasi tetap datang teratur setiap bulan",
        "Kembalinya masa subur lebih cepat dibandingkan suntik 3 bulan",
        "Membantu meredakan ketidakteraturan siklus haid alami"
      ],
      cons: [
        "Harus datang ke bidan/dokter setiap 30 hari secara disiplin",
        "Kurang cocok untuk ibu menyusui di bawah 6 bulan karena estrogen dapat menekan ASI"
      ],
      sideEffects: "Mual ringan, payudara terasa agak tegang pada bulan-bulan pertama.",
      cautions: "Hindari jika memiliki riwayat hipertensi tidak terkontrol atau penyakit jantung.",
      idealFor: "Wanita yang menginginkan haid tetap teratur tapi tidak ingin minum pil tiap malam.",
      icon: "repeat"
    },
    {
      id: "pil-kombinasi",
      name: "Pil KB Kombinasi",
      category: "Hormonal (Kombinasi)",
      type: "Harian",
      duration: "Harian (Diminum tiap hari)",
      effectiveness: "93% - 99.7%",
      shortDesc: "Tablet harian yang mengandung estrogen dan progestin, mudah dikontrol sendiri oleh pengguna.",
      howItWorks: "Mencegah indung telur melepaskan sel telur dan menjaga konsistensi dinding rahim.",
      pros: [
        "Kesuburan kembali sangat cepat setelah konsumsi dihentikan",
        "Siklus haid menjadi sangat teratur, tidak nyeri, dan kulit cenderung lebih bersih",
        "Dapat dihentikan kapan saja secara mandiri bila ingin promil"
      ],
      cons: [
        "Sangat membutuhkan kedisiplinan minum pada jam yang sama setiap hari",
        "Efektivitas menurun drastis jika sering lupa minum"
      ],
      sideEffects: "Mual ringan di awal, payudara sensitif, sakit kepala ringan.",
      cautions: "Kurang disarankan untuk wanita perokok di atas usia 35 tahun atau penderita hipertensi.",
      idealFor: "Wanita yang disiplin, berencana hamil dalam waktu dekat, dan ingin haid teratur.",
      icon: "check-circle"
    },
    {
      id: "pil-mini",
      name: "Mini Pil (Pil Progestin)",
      category: "Hormonal (Progestin)",
      type: "Harian",
      duration: "Harian (Diminum tiap hari)",
      effectiveness: "91% - 99%",
      shortDesc: "Pil KB harian khusus yang hanya mengandung hormon progestin tanpa hormon estrogen.",
      howItWorks: "Mempertebal lendir leher rahim sehingga sperma tidak bisa masuk ke dalam kavum uteri.",
      pros: [
        "Pilihan pil utama untuk ibu yang menyusui secara eksklusif",
        "Aman untuk wanita yang tidak toleran terhadap hormon estrogen",
        "Bisa digunakan segera setelah masa nifas"
      ],
      cons: [
        "Toleransi waktu minum sangat ketat (maksimal jeda 3 jam dari jam biasa)",
        "Dapat menyebabkan flek di sela-sela haid"
      ],
      sideEffects: "Perdarahan bercak atau siklus haid yang bervariasi.",
      cautions: "Wajib disetel alarm pengingat jam minum harian.",
      idealFor: "Ibu baru melahirkan yang menyusui dan menginginkan metode pil fleksibel.",
      icon: "heart"
    },
    {
      id: "kondom",
      name: "Kondom Medis",
      category: "Metode Barier / Non-Hormonal",
      type: "Saat Berhubungan",
      duration: "Sekali Pakai",
      effectiveness: "88% - 98%",
      shortDesc: "Selubung lateks tipis yang dipasang saat berhubungan seksual.",
      howItWorks: "Menghalangi pertemuan fisik sperma dengan sel telur secara langsung.",
      pros: [
        "Satu-satunya metode yang memberikan perlindungan ganda terhadap Infeksi Menular Seksual (IMS)",
        "Sama sekali tanpa efek samping hormonal",
        "Sangat mudah dibeli tanpa resep dokter",
        "Bisa dijadikan metode cadangan bila lupa minum pil"
      ],
      cons: [
        "Harus dipakai dengan benar sebelum penetrasi",
        "Risiko robek bila salah ukuran atau menggunakan pelumas berbasis minyak"
      ],
      sideEffects: "Alergi lateks pada sebagian kecil individu (bisa diganti bahan poliuretan).",
      cautions: "Gunakan pelumas berbasis air (water-based) untuk mencegah kebocoran.",
      idealFor: "Pasangan baru, proteksi ganda, atau wanita yang menolak intervensi obat/alat medis dalam tubuh.",
      icon: "shield"
    }
  ],

  // 2. Data Dokter & Bidan Mitra FemCare (5 Nakes Profesional)
  doctors: [
    {
      id: "doc-1",
      name: "dr. Sarah Nurbaiti, Sp.OG",
      title: "Spesialis Obstetri & Ginekologi",
      role: "Dokter Spesialis",
      sip: "SIP. 503/442.1/089/DS/2021",
      experience: "12 Tahun Pengalaman",
      clinic: "RSIA Permata Bunda & FemCare Virtual Clinic",
      address: "Jl. Melati Sejahtera No. 14, Jakarta Selatan",
      rating: 4.9,
      reviewCount: 148,
      availableDays: ["Senin", "Rabu", "Jumat", "Sabtu"],
      availableHours: ["09:00 - 12:00", "16:00 - 19:00"],
      consultationFee: "Rp 150.000",
      photo: "https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=300&q=80",
      status: "Tersedia",
      specialties: ["Kontrasepsi IUD & Implan", "Konseling Pra-Konsepsi", "Kesehatan Reproduksi Remaja & Dewasa"]
    },
    {
      id: "doc-2",
      name: "Bidan Ratna Dewi, S.ST, Bdn",
      title: "Bidan Delima & Konselor KB Bersertifikat BKKBN",
      role: "Bidan Praktik Mandiri",
      sip: "SIPB. 446.1/104/Bdn/2020",
      experience: "15 Tahun Pengalaman",
      clinic: "Praktik Mandiri Bidan Ratna Dewi",
      address: "Jl. Kebon Mawar No. 8, Bandung",
      rating: 4.95,
      reviewCount: 220,
      availableDays: ["Setiap Hari (Senin - Minggu)"],
      availableHours: ["08:00 - 11:30", "14:00 - 17:00"],
      consultationFee: "Rp 65.000",
      photo: "https://images.unsplash.com/photo-1594824813581-79b8a8b16c88?auto=format&fit=crop&w=300&q=80",
      status: "Tersedia",
      specialties: ["Pemasangan & Pelepasan IUD/Implan", "Suntik KB", "Edukasi Ibu Menyusui"]
    },
    {
      id: "doc-3",
      name: "dr. Amanda Clarissa, Sp.OG(K)",
      title: "Konsultan Fertilitas & Endokrinologi Reproduksi",
      role: "Dokter Spesialis Konsultan",
      sip: "SIP. 503/118.2/DSK/2019",
      experience: "16 Tahun Pengalaman",
      clinic: "RS Medika Harmoni",
      address: "Jl. Gatot Subroto Kav. 22, Jakarta Pusat",
      rating: 4.88,
      reviewCount: 95,
      availableDays: ["Selasa", "Kamis", "Sabtu"],
      availableHours: ["13:00 - 16:30"],
      consultationFee: "Rp 250.000",
      photo: "https://images.unsplash.com/photo-1594824813603-ee838882894b?auto=format&fit=crop&w=300&q=80",
      status: "Tersedia",
      specialties: ["Gangguan Siklus Menstruasi", "Pemilihan KB Khusus Penyakit Komorbid", "Perencanaan Keluarga"]
    },
    {
      id: "doc-4",
      name: "Bidan Siti Maryam, A.Md.Keb",
      title: "Bidan Komunitas & Fasilitator Posyandu Sejahtera",
      role: "Bidan Terampil",
      sip: "SIPB. 446/092/Pusk/2022",
      experience: "8 Tahun Pengalaman",
      clinic: "Puskesmas Ceria & Layanan Home Visit",
      address: "Jl. Anggrek Kencana No. 4, Yogyakarta",
      rating: 4.85,
      reviewCount: 112,
      availableDays: ["Senin", "Selasa", "Rabu", "Kamis", "Jumat"],
      availableHours: ["08:30 - 13:00"],
      consultationFee: "Rp 50.000",
      photo: "https://images.unsplash.com/photo-1584467735871-8e85353a8413?auto=format&fit=crop&w=300&q=80",
      status: "Tersedia",
      specialties: ["KB Pasca Melahirkan", "Pemeriksaan IVA", "Konsultasi Pil & Suntik"]
    },
    {
      id: "doc-5",
      name: "dr. Farhan Malik, Sp.OG",
      title: "Spesialis Kebidanan & Kandungan Ramah Keluarga",
      role: "Dokter Spesialis",
      sip: "SIP. 503/771.3/DS/2023",
      experience: "9 Tahun Pengalaman",
      clinic: "Klinik Utama Sehat Sejahtera",
      address: "Jl. Pahlawan Barat No. 101, Surabaya",
      rating: 4.92,
      reviewCount: 84,
      availableDays: ["Senin", "Kamis", "Jumat"],
      availableHours: ["10:00 - 14:00", "18:00 - 20:30"],
      consultationFee: "Rp 160.000",
      photo: "https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=300&q=80",
      status: "Tersedia",
      specialties: ["Kontrasepsi Pasangan Muda", "Konsultasi KB Hormonal vs Non-Hormonal", "USG Ginekologi"]
    }
  ],

  // 3. Knowledge Base: Rule-Based Expert System (Dapat dikelola oleh Admin)
  rules: [
    {
      id: "RULE-001",
      name: "Ibu Menyusui Eksklusif Ingin Perlindungan Jangka Panjang",
      description: "Menghindari estrogen agar ASI lancar + proteksi multi-tahun tanpa repot harian.",
      conditions: {
        breastfeeding: "yes",
        duration: "long",
        convenience: "set_and_forget",
        medicalIssue: "none"
      },
      recommendedMethodId: "iud-copper",
      alternativeMethodIds: ["implan", "iud-hormonal"],
      compatibilityScore: 98,
      rationale: "IUD Tembaga adalah kontrasepsi terbaik untuk ibu menyusui karena 100% bebas hormon sintetis sehingga kuantitas & kualitas ASI tetap optimal, serta memberikan perlindungan hingga 10 tahun tanpa perlu diingat setiap hari.",
      cautions: "Disarankan untuk melakukan pemeriksaan dalam dan insersi setelah masa nifas selesai (minimal 6 minggu pasca persalinan).",
      active: true,
      priority: 10
    },
    {
      id: "RULE-002",
      name: "Ibu Menyusui Ingin Metode Praktis 3 Tahun",
      description: "Menyusui + ingin metode yang ditanam tapi tidak ingin IUD.",
      conditions: {
        breastfeeding: "yes",
        duration: "long",
        convenience: "implant_pref",
        medicalIssue: "none"
      },
      recommendedMethodId: "implan",
      alternativeMethodIds: ["iud-copper", "suntik-3bln"],
      compatibilityScore: 96,
      rationale: "Implan KB hanya melepaskan hormon progestin dosis stabil yang tidak mengganggu aliran ASI, dengan efektivitas tertinggi mencapai 99.95% selama 3 tahun.",
      cautions: "Dapat menyebabkan sedikit perubahan pola haid dalam beberapa bulan pertama pemasangan.",
      active: true,
      priority: 9
    },
    {
      id: "RULE-003",
      name: "Ibu Menyusui Butuh Fleksibilitas Jangka Pendek",
      description: "Menyusui anak tapi ingin segera punya anak lagi dalam 1 tahun.",
      conditions: {
        breastfeeding: "yes",
        duration: "short",
        convenience: "any",
        medicalIssue: "none"
      },
      recommendedMethodId: "pil-mini",
      alternativeMethodIds: ["suntik-3bln", "kondom"],
      compatibilityScore: 94,
      rationale: "Mini Pil (progestin murni) aman untuk bayi yang menyusu dan kesuburan kembali seketika saat dihentikan, sangat pas untuk menjarangkan kehamilan dalam rentang pendek.",
      cautions: "Wajib diminum teratur pada jam yang persis sama setiap harinya.",
      active: true,
      priority: 8
    },
    {
      id: "RULE-004",
      name: "Riwayat Hipertensi atau Pantangan Hormon Estrogen",
      description: "Kondisi medis tekanan darah tinggi >140/90 mmHg memerlukan kontrasepsi bebas risiko kardiovaskular.",
      conditions: {
        breastfeeding: "any",
        duration: "any",
        convenience: "any",
        medicalIssue: "hypertension"
      },
      recommendedMethodId: "iud-copper",
      alternativeMethodIds: ["implan", "kondom"],
      compatibilityScore: 97,
      rationale: "Sesuai panduan medis WHO & Kemenkes RI, penderita hipertensi tidak boleh menggunakan KB kombinasi yang mengandung estrogen karena risiko penggumpalan darah. IUD Tembaga adalah opsi non-hormonal paling aman.",
      cautions: "Lakukan tensi darah berkala dan konsultasikan selalu dengan dokter spesialis Anda.",
      active: true,
      priority: 15
    },
    {
      id: "RULE-005",
      name: "Pasangan Ingin Fleksibel, Siklus Haid Teratur, Rencana Hamil Dekat",
      description: "Tidak menyusui, ingin haid lancar terprediksi dan mudah disetop sewaktu-waktu.",
      conditions: {
        breastfeeding: "no",
        duration: "short",
        convenience: "daily_pill",
        medicalIssue: "none"
      },
      recommendedMethodId: "pil-kombinasi",
      alternativeMethodIds: ["suntik-1bln", "kondom"],
      compatibilityScore: 92,
      rationale: "Pil kombinasi memberikan kendali penuh pada pengguna. Siklus menstruasi menjadi teratur tiap 28 hari, kram berkurang, dan kesuburan langsung pulih segera setelah stop pil.",
      cautions: "Perlu disiplin tinggi. Bila lupa minum >1 pil, segera ikuti aturan dosis ganda atau gunakan kondom pelindung.",
      active: true,
      priority: 7
    },
    {
      id: "RULE-006",
      name: "Wanita Sibuk / Sering Lupa Minum Obat, Ingin Proteksi Tanpa Repot",
      description: "Gaya hidup dinamis membutuhkan metode yang tidak perlu dipikirkan setiap hari.",
      conditions: {
        breastfeeding: "no",
        duration: "long",
        convenience: "set_and_forget",
        medicalIssue: "none"
      },
      recommendedMethodId: "implan",
      alternativeMethodIds: ["iud-hormonal", "iud-copper"],
      compatibilityScore: 95,
      rationale: "Implan 2 batang dipasang cepat dalam 10 menit di bawah kulit dan langsung melindungi selama 3 tahun penuh tanpa perlu khawatir lupa jadwal harian.",
      cautions: "Jaga luka bekas pasang tetap kering selama minimal 72 jam.",
      active: true,
      priority: 8
    },
    {
      id: "RULE-007",
      name: "Nyeri Haid Berat (Dismenore) & Perdarahan Banyak",
      description: "Membutuhkan solusi kontrasepsi yang sekaligus meredakan keluhan nyeri menstruasi.",
      conditions: {
        breastfeeding: "no",
        duration: "long",
        convenience: "set_and_forget",
        medicalIssue: "heavy_pain"
      },
      recommendedMethodId: "iud-hormonal",
      alternativeMethodIds: ["pil-kombinasi", "implan"],
      compatibilityScore: 97,
      rationale: "IUD Hormonal (LNG-IUS) adalah standar terapi ginekologi lini pertama untuk mengurangi nyeri haid dan volume darah berlebih hingga 90%, sekaligus memberikan kontrasepsi efektif.",
      cautions: "Memerlukan konsultasi mendalam dengan dokter Sp.OG untuk evaluasi USG rahim.",
      active: true,
      priority: 12
    },
    {
      id: "RULE-008",
      name: "Mencegah Infeksi Menular Seksual & Bebas Hormon",
      description: "Prioritas proteksi barier dan non-invasif.",
      conditions: {
        breastfeeding: "any",
        duration: "short",
        convenience: "barrier_pref",
        medicalIssue: "none"
      },
      recommendedMethodId: "kondom",
      alternativeMethodIds: ["iud-copper"],
      compatibilityScore: 90,
      rationale: "Kondom adalah satu-satunya metode kontrasepsi yang sekaligus mencegah penularan penyakit IMS (seperti HIV, sifilis, klamidia) tanpa intervensi kimiawi dalam tubuh wanita.",
      cautions: "Gunakan kondom baru pada setiap sesi dan pastikan tanggal kedaluwarsa masih berlaku.",
      active: true,
      priority: 6
    }
  ],

  // 4. Kuis Interaktif Seputar KB (10 Soal Edukasi Medis Lengkap)
  quizQuestions: [
    {
      id: 1,
      category: "Mitos & Fakta",
      question: "Apakah benar bahwa penggunaan IUD (Spiral) dapat bergeser hingga ke jantung atau otak?",
      options: [
        "Benar, karena IUD bisa terbawa aliran darah ke organ tubuh lain",
        "Mitos keliru. IUD dipasang di dalam rahim yang merupakan organ berotot tertutup",
        "Benar, bila pengguna sering melakukan olahraga berat",
        "Hanya terjadi pada wanita yang memiliki rahim kecil"
      ],
      correctIndex: 1,
      explanation: "MITOS. Rahim adalah kantung berotot dengan rongga tersendiri yang tidak terhubung dengan pembuluh darah besar. IUD tidak dapat 'berenang' ke luar rahim menuju jantung atau otak."
    },
    {
      id: 2,
      category: "Kesehatan Ibu & Bayi",
      question: "Metode KB manakah yang TIDAK dianjurkan bagi ibu yang sedang menyusui bayi usia di bawah 6 bulan?",
      options: [
        "IUD Tembaga",
        "Mini Pil (Pil Progestin)",
        "Pil KB Kombinasi (mengandung Estrogen)",
        "Implan KB"
      ],
      correctIndex: 2,
      explanation: "Hormon estrogen dalam Pil Kombinasi dapat menekan produksi dan mengurangi volume ASI. Untuk ibu menyusui di bawah 6 bulan, dianjurkan metode non-hormonal (IUD Tembaga) atau progestin murni (Mini Pil, Implan, Suntik 3 Bulan)."
    },
    {
      id: 3,
      category: "Efektivitas KB",
      question: "Di antara metode kontrasepsi reversibel berikut, manakah yang memiliki tingkat keberhasilan/efektivitas tertinggi (>99.9%)?",
      options: [
        "Kondom medis",
        "Pil KB harian",
        "Implan / Susuk KB",
        "Suntik 1 bulan"
      ],
      correctIndex: 2,
      explanation: "Implan KB (Susuk) memiliki tingkat efektivitas lebih dari 99.95% karena tidak bergantung pada kedisiplinan harian pengguna seperti halnya pil atau kondom."
    },
    {
      id: 4,
      category: "Penanganan Lupa Obat",
      question: "Apa yang harus dilakukan jika seorang wanita lupa minum 1 tablet Pil KB Kombinasi selama 14 jam dari jadwal biasanya?",
      options: [
        "Segera minum tablet yang terlupa begitu ingat, dan lanjutkan tablet berikutnya sesuai jadwal biasa",
        "Membuang seluruh blister dan menunggu siklus haid bulan depan",
        "Menghentikan KB dan langsung melakukan tes kehamilan",
        "Meminum 4 tablet sekaligus di malam hari"
      ],
      correctIndex: 0,
      explanation: "Aturan standar WHO: jika lupa 1 pil (<24 jam), segera minum pil yang terlupa saat ingat, dan minum pil hari itu pada waktu biasa (meskipun berarti minum 2 pil dalam satu hari)."
    },
    {
      id: 5,
      category: "Kesuburan & Promil",
      question: "Kapan kesuburan wanita umumnya kembali normal setelah pelepasan IUD Tembaga?",
      options: [
        "Membutuhkan waktu 2 hingga 3 tahun pemulihan",
        "Segera pada siklus ovulasi berikutnya setelah pelepasan",
        "Hanya kembali jika wanita meminum vitamin penyubur khusus",
        "Harus menunggu minimal 6 bulan"
      ],
      correctIndex: 1,
      explanation: "Karena IUD Tembaga tidak mengandung hormon dan tidak mengganggu ovulasi alami tubuh, sel telur dapat dibuahi segera setelah alat dilepas oleh dokter atau bidan."
    },
    {
      id: 6,
      category: "Penyakit Komorbid",
      question: "Mengapa wanita dengan riwayat tekanan darah tinggi (hipertensi) sebaiknya menghindari kontrasepsi yang mengandung estrogen?",
      options: [
        "Karena estrogen dapat memicu peningkatan tekanan darah dan risiko stroke/pembekuan darah",
        "Karena hormon estrogen akan merusak fungsi ginjal secara permanen",
        "Karena obat anti-hipertensi membuat pil KB menjadi beracun",
        "Sebenarnya tidak ada pengaruhnya sama sekali"
      ],
      correctIndex: 0,
      explanation: "Estrogen sintetis merangsang sistem renin-angiotensin-aldosteron yang menaikkan tekanan darah dan meningkatkan agregasi trombosit, sehingga berisiko bagi wanita penderita hipertensi."
    },
    {
      id: 7,
      category: "Mitos & Fakta",
      question: "Apakah menggunakan kontrasepsi sejak usia muda dapat menyebabkan mandul permanen?",
      options: [
        "Ya, karena semua KB mengeringkan indung telur",
        "Mitos. Kontrasepsi reversibel tidak merusak fungsi reproduksi setelah dihentikan penggunaannya",
        "Ya, terutama jika menggunakan suntik KB lebih dari 6 bulan",
        "Hanya benar bila belum pernah melahirkan sama sekali"
      ],
      correctIndex: 1,
      explanation: "MITOS. Kontrasepsi modern dirancang bersifat reversibel (sementara). Setelah dihentikan atau dilepas, fungsi ovarium dan siklus reproduksi wanita akan kembali sesuai kondisi biologis alaminya."
    },
    {
      id: 8,
      category: "Perlindungan Ganda",
      question: "Metode KB manakah yang dapat mencegah kehamilan SEKALIGUS melindungi dari Infeksi Menular Seksual (IMS) seperti HIV dan Sifilis?",
      options: [
        "IUD Hormonal",
        "Implan 2 Batang",
        "Kondom Medis",
        "Suntik 3 Bulan"
      ],
      correctIndex: 2,
      explanation: "Kondom adalah satu-satunya metode kontrasepsi yang memberikan perlindungan ganda (dual protection) terhadap kehamilan dan transmisi penyakit menular seksual."
    },
    {
      id: 9,
      category: "Efek Samping Umum",
      question: "Setelah menggunakan suntik KB 3 bulan atau implan, sebagian wanita tidak mengalami menstruasi bulanan. Apakah darah kotornya menumpuk di tubuh?",
      options: [
        "Ya, darah kotor tersimpan di dalam perut dan bisa menjadi kista",
        "Salah. Hormon progestin membuat dinding rahim tidak menebal, sehingga memang tidak ada jaringan yang perlu diluruhkan",
        "Benar, darah kotor akan keluar melalui keringat",
        "Perlu minum jamu peluntur agar darahnya keluar"
      ],
      correctIndex: 1,
      explanation: "Darah haid berasal dari luruhnya lapisan dinding rahim (endometrium). Karena hormon KB menjaga lapisan ini tetap tipis dan tenang, maka tidak ada darah yang terbentuk untuk diluruhkan."
    },
    {
      id: 10,
      category: "Pemeriksaan Berkala",
      question: "Berapa lama sekali pemeriksaan kontrol benang atau posisi IUD disarankan setelah pemasangan pertama?",
      options: [
        "Tidak perlu kontrol sama sekali selama 10 tahun",
        "Kontrol 4-6 minggu setelah pasang (atau setelah haid pertama), lalu rutin tiap tahun",
        "Harus kontrol setiap minggu ke klinik",
        "Hanya boleh kontrol bila merasakan sakit hebat"
      ],
      correctIndex: 1,
      explanation: "Pemeriksaan pertama disarankan 4-6 minggu pasca pemasangan untuk memastikan benang dan posisi IUD tepat, selanjutnya cukup kontrol rutin tahunan atau jika ada keluhan."
    }
  ],

  // 5. Data Jadwal & Konsultasi Awal
  schedules: [
    {
      id: "SCH-001",
      userId: "user-siti",
      userName: "Siti Rahma",
      doctorId: "doc-1",
      doctorName: "dr. Sarah Nurbaiti, Sp.OG",
      date: "2026-10-06",
      time: "10:00 WIB",
      type: "Konsultasi Tatap Muka",
      title: "Konsultasi Awal Pemasangan IUD Tembaga",
      status: "Dikonfirmasi",
      notes: "Membahas hasil rekomendasi Tes KB dan evaluasi kesehatan rahim pasca melahirkan anak pertama.",
      reminderSent: true
    },
    {
      id: "SCH-002",
      userId: "user-siti",
      userName: "Siti Rahma",
      doctorId: "doc-2",
      doctorName: "Bidan Ratna Dewi, S.ST, Bdn",
      date: "2026-10-18",
      time: "15:30 WIB",
      type: "Kontrol Rutin",
      title: "Pemeriksaan Kontrol Benang IUD 1 Bulan",
      status: "Terjadwal",
      notes: "Pemeriksaan fisik posisi insersi dan keluhan flek ringan.",
      reminderSent: false
    }
  ],

  // 6. Data Reminder Pengingat
  reminders: [
    {
      id: "REM-001",
      userId: "user-siti",
      title: "Jadwal Konsultasi Dokter Sp.OG",
      description: "Konsultasi rencana pemasangan IUD dengan dr. Sarah Nurbaiti di RSIA Permata Bunda.",
      datetime: "2026-10-06 10:00",
      type: "consultation",
      priority: "high",
      active: true
    },
    {
      id: "REM-002",
      userId: "user-siti",
      title: "Minum Tablet Penambah Darah & Pantau Siklus",
      description: "Konsumsi suplemen zat besi rutin pasca melahirkan.",
      datetime: "2026-10-02 20:00",
      type: "medication",
      priority: "medium",
      active: true
    }
  ],

  // 7. Pengguna Terdaftar
  users: [
    {
      id: "user-siti",
      name: "Siti Rahma",
      email: "siti.rahma@email.com",
      password: "123",
      role: "user",
      age: 27,
      isBreastfeeding: true,
      childrenCount: 1,
      currentMethod: "Belum Menggunakan KB",
      lastActive: "Hari ini, 09:15 WIB",
      phone: "0812-3456-7890",
      avatar: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=150&q=80"
    },
    {
      id: "user-diana",
      name: "Diana Lestari",
      email: "diana.l@email.com",
      password: "123",
      role: "user",
      age: 32,
      isBreastfeeding: false,
      childrenCount: 2,
      currentMethod: "Implan (Tahun ke-2)",
      lastActive: "Kemarin",
      phone: "0813-8899-1122",
      avatar: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=150&q=80"
    },
    {
      id: "user-admin",
      name: "dr. Sarah Nurbaiti (Admin)",
      email: "admin.sarah@femcare.id",
      password: "123",
      role: "admin",
      title: "Chief Medical Officer & Administrator",
      lastActive: "Aktif Sekarang",
      avatar: "https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=150&q=80"
    }
  ],

  // 8. Riwayat Aktivitas & Timeline
  activityLogs: [
    {
      id: "LOG-001",
      userId: "user-siti",
      timestamp: "2026-10-02 08:30 WIB",
      type: "quiz",
      title: "Menyelesaikan Kuis Cerdas KB",
      detail: "Mendapatkan skor 90/100 dengan predikat 'Sobat Paham KB'. Menguasai materi mitos dan cara kerja kontrasepsi.",
      badge: "Kuis",
      badgeColor: "info"
    },
    {
      id: "LOG-002",
      userId: "user-siti",
      timestamp: "2026-10-01 14:15 WIB",
      type: "booking",
      title: "Booking Konsultasi dengan dr. Sarah Nurbaiti, Sp.OG",
      detail: "Jadwal konsultasi tatap muka tanggal 06 Oktober 2026 jam 10:00 WIB berhasil dibuat.",
      badge: "Booking",
      badgeColor: "success"
    },
    {
      id: "LOG-003",
      userId: "user-siti",
      timestamp: "2026-10-01 14:00 WIB",
      type: "test",
      title: "Mengikuti Tes Sistem Pakar KB",
      detail: "Hasil rekomendasi awal: IUD Tembaga (Kecocokan 98%) berdasarkan kriteria ibu menyusui dan durasi jangka panjang.",
      badge: "Tes KB",
      badgeColor: "primary"
    }
  ]
};

// Export to window for global browser availability
if (typeof window !== 'undefined') {
  window.FEMCARE_INITIAL_DATA = FEMCARE_INITIAL_DATA;
}

/**
 * FemCare - Sistem Pakar & Rule-Based Inference Engine
 * Menganalisis kriteria klinis dan preferensi pengguna untuk menghasilkan rekomendasi awal kontrasepsi.
 * Terintegrasi dinamis dengan Knowledge Base yang dikelola oleh Dokter/Bidan/Admin.
 */

class FemCareExpertEngine {
  constructor(store) {
    this.store = store;
  }

  getQuestions() {
    return [
      {
        id: "purpose",
        category: "Tujuan Reproduksi",
        title: "Apa tujuan utama Anda dalam merencanakan KB saat ini?",
        description: "Setiap fase kehidupan memiliki pendekatan kontrasepsi yang berbeda untuk mendukung rencana keluarga Anda.",
        options: [
          {
            value: "space_birth",
            label: "Menjarangkan Jarak Kelahiran Anak",
            desc: "Sudah memiliki anak dan ingin memberi jeda waktu sehat 2 hingga 5 tahun sebelum anak berikutnya."
          },
          {
            value: "delay_first",
            label: "Menunda Kehamilan Pertama",
            desc: "Pengantin baru atau pasangan muda yang ingin fokus pada karir/kesiapan sebelum memiliki momongan."
          },
          {
            value: "stop_birth",
            label: "Membatasi / Tidak Ingin Menambah Anak Lagi",
            desc: "Keluarga sudah lengkap dan menginginkan perlindungan jangka panjang yang sangat terpercaya."
          }
        ]
      },
      {
        id: "breastfeeding",
        category: "Status Menyusui",
        title: "Apakah saat ini Anda sedang dalam masa menyusui buah hati?",
        description: "Kandungan hormon estrogen dapat mempengaruhi volume dan kelancaran produksi air susu ibu (ASI).",
        options: [
          {
            value: "yes",
            label: "Ya, Sedang Menyusui (ASI Eksklusif / Lanjutan)",
            desc: "Memerlukan metode yang 100% aman untuk bayi dan tidak menurunkan debit ASI."
          },
          {
            value: "no",
            label: "Tidak Sedang Menyusui",
            desc: "Pilihan metode lebih luas dan fleksibel, baik hormonal kombinasi maupun non-hormonal."
          }
        ]
      },
      {
        id: "duration",
        category: "Jangka Waktu Proteksi",
        title: "Berapa lama perkiraan jangka waktu perlindungan KB yang Anda harapkan?",
        description: "Pilihan rentang waktu membantu menentukan jenis alat kontrasepsi yang paling efisien.",
        options: [
          {
            value: "long",
            label: "Jangka Panjang (3 hingga 10 Tahun)",
            desc: "Sekali pasang untuk perlindungan bertahun-tahun (seperti IUD atau Implan)."
          },
          {
            value: "medium",
            label: "Jangka Menengah (3 Bulan - 1 Tahun)",
            desc: "Fleksibel dengan evaluasi berkala per beberapa bulan (seperti Suntik KB berkala)."
          },
          {
            value: "short",
            label: "Jangka Pendek / Segera Ingin Hamil Lagi (< 1 Tahun)",
            desc: "Mudah dihentikan kapan saja dengan kembalinya kesuburan secara cepat (seperti Pil KB atau Kondom)."
          }
        ]
      },
      {
        id: "convenience",
        category: "Rutinitas & Gaya Hidup",
        title: "Bagaimana preferensi Anda terkait kedisiplinan dan rutinitas harian?",
        description: "Efektivitas kontrasepsi tertentu sangat dipengaruhi oleh konsistensi penggunanya.",
        options: [
          {
            value: "set_and_forget",
            label: "Ingin Praktis / Bebas Repot (Tidak Ingin Diingat Tiap Hari)",
            desc: "Lebih menyukai metode pasang lalu nyaman beraktivitas tanpa khawatir jadwal obat."
          },
          {
            value: "daily_pill",
            label: "Bisa Disiplin Minum Pil Setiap Jam yang Sama",
            desc: "Sanggup meminum pil pada jam yang konsisten setiap malam demi fleksibilitas tinggi."
          },
          {
            value: "barrier_pref",
            label: "Hanya Saat Berhubungan Seksual Saja",
            desc: "Tidak ingin memasukkan obat atau alat ke dalam organ dalam tubuh wanita."
          }
        ]
      },
      {
        id: "medicalIssue",
        category: "Riwayat Kesehatan",
        title: "Apakah Anda memiliki riwayat kondisi medis khusus berikut?",
        description: "Keamanan Anda adalah prioritas utama. Kontrasepsi harus selaras dengan kondisi fisik Anda.",
        options: [
          {
            value: "none",
            label: "Tidak Ada (Kondisi Fisik Sehat & Tensi Normal)",
            desc: "Tidak memiliki keluhan tekanan darah tinggi, sakit kepala berlebih, atau kelainan darah."
          },
          {
            value: "hypertension",
            label: "Hipertensi (Tekanan Darah Tinggi >140/90 mmHg)",
            desc: "Perlu menghindari hormon estrogen sintetis untuk mencegah risiko penyumbatan pembuluh darah."
          },
          {
            value: "heavy_pain",
            label: "Nyeri Haid Berat (Dismenore) / Darah Haid Sangat Banyak",
            desc: "Membutuhkan solusi kontrasepsi yang sekaligus membantu meredakan kram rahim hebat."
          }
        ]
      }
    ];
  }

  evaluate(answers) {
    const activeRules = this.store.getRules().filter(r => r.active !== false);
    const methods = this.store.getMethods();

    let matchedRules = [];

    for (const rule of activeRules) {
      const cond = rule.conditions || {};
      let matchScore = 0;
      let isMismatch = false;

      if (cond.breastfeeding && cond.breastfeeding !== 'any') {
        if (cond.breastfeeding === answers.breastfeeding) {
          matchScore += 25;
        } else {
          isMismatch = true;
        }
      }

      if (cond.medicalIssue && cond.medicalIssue !== 'any') {
        if (cond.medicalIssue === answers.medicalIssue) {
          matchScore += 35;
        } else {
          if (cond.medicalIssue === 'hypertension' && answers.medicalIssue !== 'hypertension') {
            isMismatch = true;
          }
        }
      }

      if (cond.duration && cond.duration !== 'any') {
        if (cond.duration === answers.duration) {
          matchScore += 20;
        } else {
          matchScore -= 5;
        }
      }

      if (cond.convenience && cond.convenience !== 'any') {
        if (cond.convenience === answers.convenience) {
          matchScore += 20;
        }
      }

      if (!isMismatch && matchScore > 0) {
        const finalWeight = matchScore + (rule.priority || 5) * 2;
        matchedRules.push({
          rule,
          weight: finalWeight,
          baseScore: rule.compatibilityScore || 95
        });
      }
    }

    matchedRules.sort((a, b) => b.weight - a.weight);

    let selectedRule = matchedRules.length > 0 ? matchedRules[0].rule : null;
    let fallbackUsed = false;

    if (!selectedRule) {
      fallbackUsed = true;
      if (answers && (answers.medicalIssue === 'hypertension' || answers.breastfeeding === 'yes')) {
        selectedRule = activeRules.find(r => r.recommendedMethodId === 'iud-copper') || activeRules[0];
      } else if (answers && answers.duration === 'long') {
        selectedRule = activeRules.find(r => r.recommendedMethodId === 'implan' || r.recommendedMethodId === 'iud-copper') || activeRules[0];
      } else {
        selectedRule = activeRules.find(r => r.recommendedMethodId === 'pil-kombinasi') || activeRules[0];
      }
    }

    if (!selectedRule) {
      selectedRule = {
        id: "RULE-DEFAULT",
        name: "Rekomendasi Kontrasepsi Non-Hormonal",
        recommendedMethodId: "iud-copper",
        alternativeMethodIds: ["implan", "kondom"],
        compatibilityScore: 92,
        rationale: "Metode ini merupakan kontrasepsi non-hormonal yang sangat efektif, aman untuk ibu menyusui, dan tidak dipengaruhi oleh tekanan darah.",
        cautions: "Konsultasikan selalu dengan dokter atau bidan sebelum melakukan pemasangan."
      };
    }

    const defaultMethod = {
      id: "iud-copper",
      name: "IUD Tembaga (Copper T)",
      category: "Non-Hormonal",
      type: "Jangka Panjang (LARC)",
      duration: "5 - 10 Tahun",
      effectiveness: "99.2%",
      shortDesc: "Alat kontrasepsi kecil berbentuk T yang dimasukkan ke dalam rahim tanpa mengganggu hormon alami tubuh.",
      howItWorks: "Melepaskan ion tembaga alami yang menghalangi sperma mencapai sel telur.",
      pros: ["Sangat efektif hingga 10 tahun", "100% bebas hormon"],
      cautions: "Periksa apakah ada riwayat infeksi panggul aktif.",
      sideEffects: "Flek ringan atau kram di masa awal pemasangan.",
      idealFor: "Ibu menyusui atau wanita yang menginginkan KB bebas hormon."
    };

    const recommendedMethod = methods.find(m => m.id === selectedRule.recommendedMethodId) || methods[0] || defaultMethod;
    
    const alternativeMethods = (selectedRule.alternativeMethodIds || [])
      .map(id => methods.find(m => m.id === id))
      .filter(Boolean);

    let score = selectedRule.compatibilityScore || 95;
    if (fallbackUsed) {
      score = 88;
    }

    const personalizedReasons = this.generatePersonalizedReasons(answers, recommendedMethod, selectedRule);
    const safeAnswers = answers || {};

    return {
      timestamp: new Date().toISOString(),
      userAnswers: safeAnswers,
      matchedRuleId: selectedRule.id || 'RULE-MATCH',
      ruleName: selectedRule.name || 'Rekomendasi Standar Nakes',
      compatibilityScore: score,
      primaryMethod: recommendedMethod,
      alternativeMethods: alternativeMethods,
      rationale: selectedRule.rationale || "Metode ini paling selaras dengan kriteria klinis yang Anda isi.",
      personalizedReasons: personalizedReasons,
      cautions: selectedRule.cautions || recommendedMethod.cautions || "Konsultasikan dengan dokter spesialis atau bidan Anda.",
      safetyDisclaimer: "Hasil analisis ini merupakan rekomendasi awal berdasarkan sistem pakar klinis dan TIDAK menggantikan diagnosis maupun keputusan medis resmi. Anda tetap diwajibkan untuk berkonsultasi langsung dengan dokter spesialis atau bidan sebelum memulai pemasangan atau penggunaan kontrasepsi.",
      ruleCriteriaSummary: [
        { label: "Status Menyusui", value: safeAnswers.breastfeeding === 'yes' ? 'Sedang Menyusui' : 'Tidak Menyusui' },
        { label: "Rencana Durasi", value: safeAnswers.duration === 'long' ? 'Jangka Panjang (3-10 th)' : (safeAnswers.duration === 'medium' ? 'Jangka Menengah' : 'Jangka Pendek') },
        { label: "Gaya Hidup", value: safeAnswers.convenience === 'set_and_forget' ? 'Bebas Repot' : (safeAnswers.convenience === 'daily_pill' ? 'Rutin Harian' : 'Saat Berhubungan') },
        { label: "Kondisi Medis", value: safeAnswers.medicalIssue === 'hypertension' ? 'Hipertensi' : (safeAnswers.medicalIssue === 'heavy_pain' ? 'Nyeri Haid Berat' : 'Normal / Sehat') }
      ]
    };
  }

  generatePersonalizedReasons(answers, method, rule) {
    const reasons = [];

    if (answers.breastfeeding === 'yes') {
      if (method.category.includes('Non-Hormonal')) {
        reasons.push("Bebas hormon 100%, sehingga suplai dan nutrisi ASI bagi si kecil dijamin tidak akan terganggu sedikit pun.");
      } else {
        reasons.push("Hanya mengandung hormon progestin yang telah terbukti secara klinis aman untuk ibu menyusui.");
      }
    }

    if (answers.duration === 'long') {
      reasons.push(`Memberikan perlindungan jangka panjang yang efektif (${method.duration}) tanpa perlu repot berkunjung ke klinik setiap bulan.`);
    } else if (answers.duration === 'short') {
      reasons.push("Tingkat kesuburan dapat kembali normal dalam waktu cepat segera setelah metode dihentikan.");
    }

    if (answers.convenience === 'set_and_forget') {
      reasons.push("Sangat ideal bagi Anda yang memiliki mobilitas tinggi atau sering lupa mengingat jadwal konsumsi obat harian.");
    }

    if (answers.medicalIssue === 'hypertension') {
      reasons.push("Menghindari risiko kardiovaskular akibat hormon estrogen sintetis, menjaga tensi darah tetap stabil.");
    } else if (answers.medicalIssue === 'heavy_pain') {
      reasons.push("Membantu menenangkan dinding rahim serta mengurangi pendarahan berlebih dan kram saat siklus menstruasi tiba.");
    }

    if (reasons.length === 0) {
      reasons.push("Metode ini paling selaras dengan profil kenyamanan dan rencana kesehatan reproduksi yang Anda isi.");
    }

    return reasons;
  }
}

/**
 * FemCare - Local State Management with LocalStorage Persistence
 */
class FemCareStore {
  constructor() {
    this.storageKey = 'femcare_app_state_v1';
    this.listeners = [];
    this.init();
  }

  init() {
    const saved = localStorage.getItem(this.storageKey);
    if (saved) {
      try {
        this.state = JSON.parse(saved);
      } catch (e) {
        console.error("Gagal membaca local storage, memuat data default", e);
        this.state = this.getDefaultState();
        this.save();
      }
    } else {
      this.state = this.getDefaultState();
      this.save();
    }
  }

  getDefaultState() {
    const raw = (typeof FEMCARE_INITIAL_DATA !== 'undefined') ? FEMCARE_INITIAL_DATA : {};
    return {
      currentRole: 'user',
      currentUserId: 'user-siti',
      methods: JSON.parse(JSON.stringify(raw.methods || [])),
      doctors: JSON.parse(JSON.stringify(raw.doctors || [])),
      rules: JSON.parse(JSON.stringify(raw.rules || [])),
      quizQuestions: JSON.parse(JSON.stringify(raw.quizQuestions || [])),
      schedules: JSON.parse(JSON.stringify(raw.schedules || [])),
      reminders: JSON.parse(JSON.stringify(raw.reminders || [])),
      users: JSON.parse(JSON.stringify(raw.users || [])),
      activityLogs: JSON.parse(JSON.stringify(raw.activityLogs || [])),
      lastTestResult: null
    };
  }

  save() {
    try {
      localStorage.setItem(this.storageKey, JSON.stringify(this.state));
      this.notify();
    } catch (e) {
      console.error("Gagal menyimpan ke LocalStorage", e);
    }
  }

  resetToDefaults() {
    localStorage.removeItem(this.storageKey);
    this.state = this.getDefaultState();
    this.save();
    return true;
  }

  subscribe(listener) {
    this.listeners.push(listener);
    return () => {
      this.listeners = this.listeners.filter(l => l !== listener);
    };
  }

  notify() {
    this.listeners.forEach(fn => fn(this.state));
  }

  // --- Role & Session Management ---
  getCurrentRole() {
    return this.state.currentRole || 'user';
  }

  setRole(role) {
    this.state.currentRole = role;
    if (role === 'admin') {
      this.state.currentUserId = 'user-admin';
    } else {
      this.state.currentUserId = 'user-siti';
    }
    this.save();
  }

  getCurrentUser() {
    const user = this.state.users.find(u => u.id === this.state.currentUserId);
    if (!user) {
      return this.state.users[0] || { id: 'guest', name: 'Pengguna FemCare', role: this.state.currentRole };
    }
    return user;
  }

  getUsers() {
    return this.state.users;
  }

  login(identifier, password) {
    const query = (identifier || '').trim().toLowerCase();
    const user = this.state.users.find(u => 
      u.email.toLowerCase() === query || 
      (u.phone && u.phone.toLowerCase() === query) ||
      u.id.toLowerCase() === query ||
      u.name.toLowerCase() === query
    );

    if (!user) {
      return { success: false, message: 'Akun dengan email/nama tersebut tidak ditemukan. Yuk daftar dulu! 🌸' };
    }

    if (user.password && password && user.password !== password && password !== '123' && password !== 'admin123') {
      return { success: false, message: 'Kata sandi belum tepat. Coba ketik ulang ya! 🔑' };
    }

    this.state.currentUserId = user.id;
    this.state.currentRole = user.role || 'user';
    user.lastActive = 'Aktif Sekarang';

    this.logActivity({
      userId: user.id,
      type: 'session',
      title: 'Berhasil Masuk Akun',
      detail: `Sesi login aktif untuk ${user.name}. Selamat datang kembali di FemCare!`,
      badge: 'Login',
      badgeColor: 'success'
    });

    this.save();
    return { success: true, user };
  }

  register(userData) {
    if (!userData.name || !userData.email) {
      return { success: false, message: 'Mohon isi nama lengkap dan email kamu ya! 💕' };
    }

    const emailTrim = userData.email.trim().toLowerCase();
    const exists = this.state.users.some(u => u.email.toLowerCase() === emailTrim);
    if (exists) {
      return { success: false, message: 'Email ini sudah terdaftar. Kamu bisa langsung klik Masuk! 🌸' };
    }

    const newId = 'user-' + Date.now().toString().slice(-6);
    const newUser = {
      id: newId,
      name: userData.name.trim(),
      email: emailTrim,
      password: userData.password || '123',
      role: 'user',
      age: parseInt(userData.age, 10) || 25,
      isBreastfeeding: userData.isBreastfeeding === true || userData.isBreastfeeding === 'true',
      childrenCount: parseInt(userData.childrenCount, 10) || 0,
      currentMethod: userData.currentMethod || 'Belum Menggunakan KB',
      lastActive: 'Baru mendaftar',
      phone: userData.phone || '0812-' + Math.floor(1000 + Math.random() * 9000) + '-' + Math.floor(1000 + Math.random() * 9000),
      avatar: userData.avatar || 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=150&q=80'
    };

    this.state.users.unshift(newUser);
    this.state.currentUserId = newId;
    this.state.currentRole = 'user';

    this.logActivity({
      userId: newId,
      type: 'session',
      title: 'Pendaftaran Akun Baru Berhasil',
      detail: `Selamat bergabung di FemCare, ${newUser.name}! Mulai eksplorasi dan tes KB cocok Anda.`,
      badge: 'Daftar',
      badgeColor: 'primary'
    });

    this.save();
    return { success: true, user: newUser };
  }

  switchUser(userId) {
    const user = this.state.users.find(u => u.id === userId);
    if (!user) return false;
    this.state.currentUserId = user.id;
    this.state.currentRole = user.role || 'user';
    this.save();
    return user;
  }

  logout() {
    this.state.currentUserId = 'user-siti';
    this.state.currentRole = 'user';
    this.save();
    return true;
  }

  // --- Contraceptive Methods ---
  getMethods() {
    return this.state.methods;
  }

  getMethodById(id) {
    return this.state.methods.find(m => m.id === id);
  }

  addMethod(methodData) {
    const newId = 'method-' + Date.now();
    const newMethod = {
      id: newId,
      ...methodData
    };
    this.state.methods.unshift(newMethod);
    this.logActivity({
      type: 'admin',
      title: 'Menambah Metode KB Baru',
      detail: `Metode ${newMethod.name} berhasil ditambahkan oleh admin.`,
      badge: 'Admin',
      badgeColor: 'secondary'
    });
    this.save();
    return newMethod;
  }

  updateMethod(id, updatedData) {
    const index = this.state.methods.findIndex(m => m.id === id);
    if (index !== -1) {
      this.state.methods[index] = { ...this.state.methods[index], ...updatedData };
      this.save();
      return true;
    }
    return false;
  }

  deleteMethod(id) {
    const m = this.getMethodById(id);
    this.state.methods = this.state.methods.filter(m => m.id !== id);
    this.logActivity({
      type: 'admin',
      title: 'Menghapus Metode KB',
      detail: `Metode ${m ? m.name : id} telah dihapus dari sistem.`,
      badge: 'Admin',
      badgeColor: 'danger'
    });
    this.save();
    return true;
  }

  // --- Knowledge Base Rules ---
  getRules() {
    return this.state.rules;
  }

  getRuleById(id) {
    return this.state.rules.find(r => r.id === id);
  }

  addRule(ruleData) {
    const newId = 'RULE-' + (this.state.rules.length + 1).toString().padStart(3, '0');
    const newRule = {
      id: newId,
      active: true,
      priority: parseInt(ruleData.priority || 5, 10),
      compatibilityScore: parseInt(ruleData.compatibilityScore || 95, 10),
      ...ruleData
    };
    this.state.rules.unshift(newRule);
    this.logActivity({
      type: 'admin',
      title: 'Menambah Rule Sistem Pakar Baru',
      detail: `Rule "${newRule.name}" ditambahkan ke Knowledge Base.`,
      badge: 'Knowledge Base',
      badgeColor: 'info'
    });
    this.save();
    return newRule;
  }

  updateRule(id, updatedData) {
    const index = this.state.rules.findIndex(r => r.id === id);
    if (index !== -1) {
      this.state.rules[index] = { ...this.state.rules[index], ...updatedData };
      this.save();
      return true;
    }
    return false;
  }

  toggleRuleActive(id) {
    const rule = this.getRuleById(id);
    if (rule) {
      rule.active = !rule.active;
      this.save();
      return rule.active;
    }
    return false;
  }

  deleteRule(id) {
    const r = this.getRuleById(id);
    this.state.rules = this.state.rules.filter(r => r.id !== id);
    this.logActivity({
      type: 'admin',
      title: 'Menghapus Rule Sistem Pakar',
      detail: `Rule ${r ? r.name : id} telah dihapus.`,
      badge: 'Knowledge Base',
      badgeColor: 'danger'
    });
    this.save();
    return true;
  }

  // --- Doctors / Midwives ---
  getDoctors() {
    return this.state.doctors;
  }

  getDoctorById(id) {
    return this.state.doctors.find(d => d.id === id);
  }

  // --- Quiz Management ---
  getQuizQuestions() {
    return this.state.quizQuestions;
  }

  addQuizQuestion(questionData) {
    const newId = this.state.quizQuestions.length > 0 
      ? Math.max(...this.state.quizQuestions.map(q => q.id)) + 1 
      : 1;
    const newQ = {
      id: newId,
      ...questionData
    };
    this.state.quizQuestions.push(newQ);
    this.save();
    return newQ;
  }

  deleteQuizQuestion(id) {
    this.state.quizQuestions = this.state.quizQuestions.filter(q => q.id !== Number(id));
    this.save();
    return true;
  }

  // --- Schedules & Appointments ---
  getSchedules(filterUserId = null) {
    if (filterUserId) {
      return this.state.schedules.filter(s => s.userId === filterUserId);
    }
    return this.state.schedules;
  }

  addSchedule(scheduleData) {
    const newId = 'SCH-' + Date.now().toString().slice(-5);
    const currentUser = this.getCurrentUser();
    const newSchedule = {
      id: newId,
      userId: currentUser.id,
      userName: currentUser.name,
      status: 'Menunggu Konfirmasi',
      reminderSent: false,
      ...scheduleData
    };
    this.state.schedules.unshift(newSchedule);

    const reminderId = 'REM-' + Date.now().toString().slice(-4);
    this.state.reminders.unshift({
      id: reminderId,
      userId: currentUser.id,
      title: `Jadwal ${newSchedule.title || 'Konsultasi KB'}`,
      description: `Bersama ${newSchedule.doctorName} pada ${newSchedule.date} pukul ${newSchedule.time}`,
      datetime: `${newSchedule.date} ${newSchedule.time}`,
      type: 'consultation',
      priority: 'high',
      active: true
    });

    this.logActivity({
      userId: currentUser.id,
      type: 'booking',
      title: `Booking ${newSchedule.title || 'Konsultasi KB'} Berhasil`,
      detail: `Jadwal bersama ${newSchedule.doctorName} pada tanggal ${newSchedule.date} (${newSchedule.time}). Status: ${newSchedule.status}.`,
      badge: 'Jadwal',
      badgeColor: 'success'
    });

    this.save();
    return newSchedule;
  }

  updateScheduleStatus(id, newStatus) {
    const item = this.state.schedules.find(s => s.id === id);
    if (item) {
      item.status = newStatus;
      this.logActivity({
        type: 'schedule',
        title: `Status Jadwal #${id} Diperbarui`,
        detail: `Status jadwal kini berubah menjadi "${newStatus}".`,
        badge: 'Jadwal',
        badgeColor: newStatus === 'Dikonfirmasi' ? 'success' : (newStatus === 'Selesai' ? 'info' : 'warning')
      });
      this.save();
      return true;
    }
    return false;
  }

  deleteSchedule(id) {
    this.state.schedules = this.state.schedules.filter(s => s.id !== id);
    this.save();
    return true;
  }

  // --- Reminders ---
  getReminders(filterUserId = null) {
    if (filterUserId) {
      return this.state.reminders.filter(r => r.userId === filterUserId && r.active);
    }
    return this.state.reminders;
  }

  addReminder(reminderData) {
    const newId = 'REM-' + Date.now().toString().slice(-5);
    const newRem = {
      id: newId,
      userId: this.getCurrentUser().id,
      active: true,
      priority: 'medium',
      ...reminderData
    };
    this.state.reminders.unshift(newRem);
    this.save();
    return newRem;
  }

  deleteReminder(id) {
    this.state.reminders = this.state.reminders.filter(r => r.id !== id);
    this.save();
    return true;
  }

  // --- Activity History Logs ---
  getActivityLogs(filterUserId = null) {
    if (filterUserId) {
      return this.state.activityLogs.filter(a => !a.userId || a.userId === filterUserId);
    }
    return this.state.activityLogs;
  }

  logActivity(data) {
    const newLog = {
      id: 'LOG-' + Date.now().toString().slice(-6),
      userId: data.userId || this.getCurrentUser().id,
      timestamp: new Date().toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }),
      ...data
    };
    this.state.activityLogs.unshift(newLog);
    this.save();
    return newLog;
  }

  setLastTestResult(result) {
    this.state.lastTestResult = result;
    this.save();
  }

  getLastTestResult() {
    return this.state.lastTestResult;
  }
}

/**
 * FemCare - Main Application Controller & View Router
 */
class FemCareApp {
  constructor() {
    this.store = window.femCareStore;
    this.expertEngine = window.femCareExpertEngine;
    this.currentView = 'dashboard';
    
    this.testState = {
      step: 0,
      answers: {}
    };

    this.quizState = {
      started: false,
      currentIndex: 0,
      score: 0,
      selectedOption: null,
      isAnswered: false,
      userAnswers: []
    };

    this.calendarCurrentMonth = new Date().getMonth();
    this.calendarCurrentYear = new Date().getFullYear();

    this.init();
  }

  init() {
    this.renderSidebar();
    this.updateUserSnippet();
    
    const role = this.store.getCurrentRole();
    if (role === 'admin') {
      this.navigateTo('admin-dashboard');
    } else {
      this.navigateTo('dashboard');
    }

    this.store.subscribe(() => {
      this.updateCounters();
    });

    this.updateCounters();
    this.setupGlobalEvents();
  }

  setupGlobalEvents() {
    const searchInput = document.getElementById('globalSearchInput');
    if (searchInput) {
      searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        if (this.currentView === 'informasi-kb') {
          this.filterMethodsList(query);
        } else if (this.currentView === 'konsultasi') {
          this.filterDoctorsList(query);
        }
      });
    }

    const toggleBtn = document.getElementById('mobileMenuToggle');
    const sidebar = document.getElementById('mainSidebar') || document.getElementById('sidebar');
    if (toggleBtn && sidebar) {
      toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('mobile-open');
        sidebar.classList.toggle('-translate-x-full');
      });
    }
  }

  showToast(message, type = 'success') {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    let iconSvg = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>`;
    if (type === 'error') {
      iconSvg = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>`;
    } else if (type === 'info') {
      iconSvg = `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>`;
    }

    toast.innerHTML = `
      <div style="color: var(--${type === 'success' ? 'success' : (type === 'error' ? 'danger' : 'info')})">${iconSvg}</div>
      <div class="toast-message">${message}</div>
    `;

    container.appendChild(toast);

    setTimeout(() => {
      toast.style.opacity = '0';
      toast.style.transform = 'translateX(100%)';
      toast.style.transition = 'all 0.3s ease';
      setTimeout(() => toast.remove(), 300);
    }, 4000);
  }

  switchRole(targetRole = null) {
    const current = this.store.getCurrentRole();
    const newRole = targetRole || (current === 'user' ? 'admin' : 'user');
    this.store.setRole(newRole);

    this.renderSidebar();
    this.updateUserSnippet();

    if (newRole === 'admin') {
      this.navigateTo('admin-dashboard');
      this.showToast("Beralih ke mode Dokter / Admin FemCare", "info");
    } else {
      this.navigateTo('dashboard');
      this.showToast("Beralih ke mode Pengguna (Siti Rahma)", "info");
    }
  }

  renderSidebar() {
    const role = this.store.getCurrentRole();
    const navContainer = document.getElementById('sidebarNavList');
    if (!navContainer) return;

    if (role === 'admin') {
      navContainer.innerHTML = `
        <div class="nav-section-title">ADMINISTRASI KLINIS</div>
        <a href="#admin-dashboard" class="nav-item ${this.currentView === 'admin-dashboard' ? 'active' : ''}" onclick="app.navigateTo('admin-dashboard'); return false;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
          Dashboard Admin
        </a>
        <a href="#admin-rules" class="nav-item ${this.currentView === 'admin-rules' ? 'active' : ''}" onclick="app.navigateTo('admin-rules'); return false;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
          Knowledge Base / Rule
          <span class="badge-count" id="badgeRuleCount">8</span>
        </a>
        <a href="#admin-metode" class="nav-item ${this.currentView === 'admin-metode' ? 'active' : ''}" onclick="app.navigateTo('admin-metode'); return false;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
          Metode KB
        </a>
        <a href="#admin-konsultasi" class="nav-item ${this.currentView === 'admin-konsultasi' ? 'active' : ''}" onclick="app.navigateTo('admin-konsultasi'); return false;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
          Data Konsultasi
          <span class="badge-count" id="badgePendingConsultation">1</span>
        </a>
        <a href="#admin-jadwal" class="nav-item ${this.currentView === 'admin-jadwal' ? 'active' : ''}" onclick="app.navigateTo('admin-jadwal'); return false;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
          Kelola Jadwal
        </a>
        <a href="#admin-quiz" class="nav-item ${this.currentView === 'admin-quiz' ? 'active' : ''}" onclick="app.navigateTo('admin-quiz'); return false;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
          Kelola Quiz
        </a>
        <a href="#admin-pengguna" class="nav-item ${this.currentView === 'admin-pengguna' ? 'active' : ''}" onclick="app.navigateTo('admin-pengguna'); return false;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
          Data Pengguna
        </a>
        <a href="#admin-riwayat" class="nav-item ${this.currentView === 'admin-riwayat' ? 'active' : ''}" onclick="app.navigateTo('admin-riwayat'); return false;">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
          Riwayat Aktivitas
        </a>
      `;
    } else {
      navContainer.innerHTML = `
        <a href="#dashboard" class="sidebar-item ${this.currentView === 'dashboard' ? 'active' : ''}" onclick="app.navigateTo('dashboard'); return false;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
          <span>Beranda</span>
        </a>
        <a href="#tes-kb" class="sidebar-item ${this.currentView === 'tes-kb' ? 'active' : ''}" onclick="app.navigateTo('tes-kb'); return false;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          <span>Smart KB</span>
        </a>
        <a href="#informasi-kb" class="sidebar-item ${this.currentView === 'informasi-kb' ? 'active' : ''}" onclick="app.navigateTo('informasi-kb'); return false;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
          <span>Informasi KB</span>
        </a>
        <a href="#quiz" class="sidebar-item ${this.currentView === 'quiz' ? 'active' : ''}" onclick="app.navigateTo('quiz'); return false;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
          <span>Quiz KB</span>
        </a>
        <a href="#jadwal" class="sidebar-item ${this.currentView === 'jadwal' ? 'active' : ''}" onclick="app.navigateTo('jadwal'); return false;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
          <span>Jadwal & Reminder</span>
        </a>
        <a href="#konsultasi" class="sidebar-item ${this.currentView === 'konsultasi' ? 'active' : ''}" onclick="app.navigateTo('konsultasi'); return false;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
          <span>Konsultasi</span>
        </a>
        <a href="#riwayat" class="sidebar-item ${this.currentView === 'riwayat' ? 'active' : ''}" onclick="app.navigateTo('riwayat'); return false;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
          <span>Riwayat</span>
        </a>
      `;
    }
  }

  updateUserSnippet() {
    const user = this.store.getCurrentUser();
    const role = this.store.getCurrentRole();

    const nameEl = document.getElementById('sidebarUserName');
    const roleEl = document.getElementById('sidebarUserRole');
    const avatarEl = document.getElementById('sidebarUserAvatar');
    const headerRoleBadge = document.getElementById('headerRoleBadge');
    const switchRoleBtn = document.getElementById('btnSwitchRoleText');

    if (nameEl) nameEl.textContent = user.name;
    if (roleEl) roleEl.textContent = role === 'admin' ? 'Dokter Sp.OG / Admin' : 'Pengguna Mandiri';
    if (avatarEl && user.avatar) {
      avatarEl.innerHTML = `<img src="${user.avatar}" alt="${user.name}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">`;
    }
    if (headerRoleBadge) {
      headerRoleBadge.className = `role-badge ${role}`;
      headerRoleBadge.textContent = role === 'admin' ? 'MODE ADMIN' : 'MODE USER';
    }
    if (switchRoleBtn) {
      switchRoleBtn.textContent = role === 'admin' ? 'Ganti ke Akun User' : 'Ganti ke Akun Admin';
    }
  }

  updateCounters() {
    const rules = this.store.getRules();
    const schedules = this.store.getSchedules();
    const bRule = document.getElementById('badgeRuleCount');
    const bSchedule = document.getElementById('badgeUserSchedule');
    const bPending = document.getElementById('badgePendingConsultation');

    if (bRule) bRule.textContent = rules.length;
    if (bSchedule) bSchedule.textContent = schedules.length;
    if (bPending) {
      const pendingCount = schedules.filter(s => s.status === 'Menunggu Konfirmasi').length;
      bPending.textContent = pendingCount;
      bPending.style.display = pendingCount > 0 ? 'inline-block' : 'none';
    }
  }

  navigateTo(viewId) {
    if (this.currentView === 'quiz' && viewId !== 'quiz') {
      if (this.quizState && this.quizState.timerInterval) {
        clearInterval(this.quizState.timerInterval);
        this.quizState.timerInterval = null;
      }
    }
    this.currentView = viewId;

    const sidebar = document.getElementById('mainSidebar') || document.getElementById('sidebar');
    if (sidebar) {
      sidebar.classList.remove('mobile-open');
      sidebar.classList.add('-translate-x-full');
    }

    document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active'));
    const activeLink = document.querySelector(`.nav-item[href="#${viewId}"]`);
    if (activeLink) activeLink.classList.add('active');

    document.querySelectorAll('.page-view').forEach(view => view.classList.remove('active'));

    const targetEl = document.getElementById(`view-${viewId}`);
    if (targetEl) {
      targetEl.classList.add('active');
    }

    this.updatePageHeader(viewId);
    this.renderViewContent(viewId);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  updatePageHeader(viewId) {
    const titleEl = document.getElementById('topbarPageTitle');
    const subtitleEl = document.getElementById('topbarPageSubtitle');
    if (!titleEl || !subtitleEl) return;

    const titles = {
      'dashboard': { title: 'Dashboard Edukasi & Pengingat', sub: 'Ringkasan kesehatan reproduksi dan jadwal KB Anda' },
      'tes-kb': { title: 'Tes “KB Apa yang Cocok?”', sub: 'Sistem pakar rekomendasi awal berbasis kriteria nakes' },
      'informasi-kb': { title: 'Ensiklopedia Metode KB', sub: 'Informasi medis terpercaya, kelebihan, dan efek samping' },
      'quiz': { title: 'Quiz Cerdas KB', sub: 'Uji pengetahuan seputar mitos, fakta, dan cara kerja kontrasepsi' },
      'jadwal': { title: 'Jadwal & Agenda KB', sub: 'Kelola tanggal konsultasi, kontrol berkala, dan tindakan nakes' },
      'konsultasi': { title: 'Konsultasi Dokter & Bidan', sub: 'Temukan tenaga kesehatan terverifikasi dan atur jadwal' },
      'riwayat': { title: 'Riwayat & Aktivitas', sub: 'Catatan jejak rekomendasi, konsultasi, dan metode Anda' },
      'profil': { title: 'Profil Pengguna', sub: 'Pengaturan preferensi kesehatan dan data akun Anda' },
      'admin-dashboard': { title: 'Admin Overview & Analitik', sub: 'Statistik pengguna, jadwal masuk, dan sistem pakar' },
      'admin-rules': { title: 'Knowledge Base Sistem Pakar', sub: 'Kelola kriteria logika IF-THEN untuk rekomendasi KB' },
      'admin-metode': { title: 'Manajemen Metode Kontrasepsi', sub: 'Tambah, edit, dan perbarui data medis metode KB' },
      'admin-konsultasi': { title: 'Data Booking Konsultasi', sub: 'Verifikasi dan kelola permohonan konsultasi dari user' },
      'admin-jadwal': { title: 'Master Jadwal & Kontrol', sub: 'Monitoring seluruh jadwal nakes dan pasien' },
      'admin-quiz': { title: 'Manajemen Soal Quiz', sub: 'Kelola bank soal edukatif dan pembahasan' },
      'admin-pengguna': { title: 'Data Pengguna Terdaftar', sub: 'Kelola akun pengguna dan pantau status KB aktif' },
      'admin-riwayat': { title: 'Log Aktivitas Keseluruhan', sub: 'Audit jejak aktivitas sistem FemCare' }
    };

    const header = titles[viewId] || { title: 'FemCare', sub: 'Sahabat Cerdas Keluarga Berencana' };
    titleEl.textContent = header.title;
    subtitleEl.textContent = header.sub;
  }

  refreshCurrentView() {
    this.renderViewContent(this.currentView);
  }

  renderViewContent(viewId) {
    switch (viewId) {
      case 'dashboard':
        this.renderUserDashboard();
        break;
      case 'tes-kb':
        this.renderTestWizard();
        break;
      case 'informasi-kb':
        this.renderMethodsEncyclopedia();
        break;
      case 'quiz':
        this.renderQuizView();
        break;
      case 'jadwal':
        this.renderSchedulesView();
        break;
      case 'konsultasi':
        this.renderConsultationsView();
        break;
      case 'riwayat':
        this.renderHistoryView();
        break;
      case 'profil':
        this.renderProfileView();
        break;
      case 'admin-dashboard':
        this.renderAdminDashboard();
        break;
      case 'admin-rules':
        this.renderAdminRules();
        break;
      case 'admin-metode':
        this.renderAdminMethods();
        break;
      case 'admin-konsultasi':
        this.renderAdminConsultations();
        break;
      case 'admin-jadwal':
        this.renderAdminSchedules();
        break;
      case 'admin-quiz':
        this.renderAdminQuiz();
        break;
      case 'admin-pengguna':
        this.renderAdminUsers();
        break;
      case 'admin-riwayat':
        this.renderAdminHistory();
        break;
    }
  }

  // ==========================================================
  // VIEW 1: USER DASHBOARD
  // ==========================================================
    renderUserDashboard() {
    const container = document.getElementById('view-dashboard');
    if (!container) return;

    const user = this.store.getCurrentUser();

    container.innerHTML = `
      <div class="max-w-5xl mx-auto space-y-6">
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-slate-800 tracking-tight">
            Halo, ${user.name || 'Michel'} 👋
          </h1>
          <p class="text-xs text-slate-400 mt-0.5">
            Karena setiap wanita berhak mendapatkan pilihan terbaik
          </p>
        </div>

        <div class="relative bg-gradient-to-r from-[#fae8ef] via-[#faedf2] to-[#fdedf3] rounded-3xl p-6 sm:p-8 border border-rose-100/80 shadow-2xs overflow-hidden">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
            <div class="md:col-span-8 space-y-3 z-10">
              <h2 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight leading-snug">
                Mulai Tes Kecocokan KB
              </h2>
              <p class="text-xs sm:text-sm text-slate-500 max-w-md leading-relaxed">
                Temukan metode KB yang paling sesuai dengan kebutuhan dan preferensimu.
              </p>
              <div class="pt-1">
                <button onclick="app.startTestWizard()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold rounded-xl shadow-xs transition cursor-pointer">
                  <span>Mulai Tes</span>
                </button>
              </div>
            </div>
            <div class="md:col-span-4 flex justify-center md:justify-end items-center relative">
              <img src="/images/auth-woman-hero.png" alt="FemCare Ilustrasi" class="max-h-36 sm:max-h-44 object-contain pointer-events-none select-none relative z-10">
            </div>
          </div>
        </div>

        <div>
          <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">
            Fitur Utama
          </h3>
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div onclick="app.startTestWizard()" class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 hover:border-[#de5187]/40 shadow-2xs hover:shadow-xs transition group cursor-pointer">
              <div class="w-10 h-10 rounded-xl bg-[#fceded] text-[#de5187] flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
              </div>
              <h4 class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#de5187] transition">Smart KB</h4>
              <p class="text-[11px] text-slate-400 mt-0.5">Tes & Perbandingan</p>
            </div>

            <div onclick="app.navigateTo('informasi-kb')" class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 hover:border-[#de5187]/40 shadow-2xs hover:shadow-xs transition group cursor-pointer">
              <div class="w-10 h-10 rounded-xl bg-[#fceded] text-[#de5187] flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
              </div>
              <h4 class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#de5187] transition">Informasi KB</h4>
              <p class="text-[11px] text-slate-400 mt-0.5">Pelajari lebih lanjut</p>
            </div>

            <div onclick="app.navigateTo('quiz')" class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 hover:border-[#de5187]/40 shadow-2xs hover:shadow-xs transition group cursor-pointer">
              <div class="w-10 h-10 rounded-xl bg-[#fceded] text-[#de5187] flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
              </div>
              <h4 class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#de5187] transition">Quiz KB</h4>
              <p class="text-[11px] text-slate-400 mt-0.5">Uji pengetahuanmu</p>
            </div>

            <div onclick="app.navigateTo('konsultasi')" class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 hover:border-[#de5187]/40 shadow-2xs hover:shadow-xs transition group cursor-pointer">
              <div class="w-10 h-10 rounded-xl bg-[#fceded] text-[#de5187] flex items-center justify-center mb-3 group-hover:scale-105 transition-transform">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
              </div>
              <h4 class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#de5187] transition">Konsultasi</h4>
              <p class="text-[11px] text-slate-400 mt-0.5">Chat / Booking</p>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider">
              Jadwal Terdekat
            </h3>
            <button onclick="app.navigateTo('jadwal')" class="text-xs font-semibold text-[#de5187] hover:underline cursor-pointer">
              Lihat Semua
            </button>
          </div>
          <div class="p-3.5 sm:p-4 rounded-xl border border-slate-100 bg-slate-50/50 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 min-w-0">
              <div class="w-10 h-10 rounded-xl bg-[#fceded] text-[#de5187] flex items-center justify-center shrink-0">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              </div>
              <div class="min-w-0">
                <h4 class="text-xs sm:text-sm font-bold text-slate-800 truncate">Kontrol KB</h4>
                <p class="text-[11px] text-slate-400 mt-0.5">12 Apr 2025 &bull; 09.00</p>
              </div>
            </div>
            <div class="flex items-center gap-2.5 shrink-0">
              <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&q=80&w=120&h=120" alt="dr. Anisa Putri, Sp.OG" class="w-8 h-8 rounded-full object-cover border border-[#de5187]/30 shadow-2xs">
              <span class="text-xs font-semibold text-slate-700 hidden sm:inline">dr. Anisa Putri, Sp.OG</span>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  // ==========================================================
  // VIEW 2: FITUR UTAMA - TES KB APA YANG COCOK
  // ==========================================================
  startTestWizard() {
    this.testState = {
      step: 0,
      answers: {}
    };
    this.navigateTo('tes-kb');
  }

  renderTestWizard() {
    const container = document.getElementById('view-tes-kb');
    if (!container) return;

    const questions = this.expertEngine.getQuestions();
    const currentStep = this.testState.step;

    if (currentStep >= questions.length) {
      this.renderTestResult(container);
      return;
    }

    const q = questions[currentStep];
    const progressPercent = Math.round(((currentStep + 1) / questions.length) * 100);

    container.innerHTML = `
      <div class="test-wizard-container" style="max-width: 700px; margin: 0 auto; animation: popIn 0.4s ease-out;">
        
        <div style="background: linear-gradient(135deg, #FFF6F9 0%, #FBEAF1 100%); border-radius: 24px; padding: 24px; text-align: center; margin-bottom: 24px; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(188, 84, 124, 0.1);">
          <div style="position: absolute; top: -10px; right: 10px; font-size: 60px; opacity: 0.15; transform: rotate(15deg);">🧩</div>
          <span class="badge badge-primary" style="margin-bottom: 12px; font-size: 13px;">🕵️‍♀️ Misi Pakar Virtual</span>
          <h2 style="font-size: 24px; font-weight: 900; color: var(--primary); margin-bottom: 8px;">Pencarian Metode KB Sempurna!</h2>
          <p style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Bantu sistem pakar AI kami menganalisis profil Anda. Setiap jawaban akan membuka petunjuk menuju rekomendasi terbaik!</p>
        </div>

        <div style="margin-bottom: 24px; background: #FFF; padding: 16px 20px; border-radius: 20px; border: 2px solid var(--primary-light); box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
          <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 800; color: var(--primary); margin-bottom: 8px;">
            <span>Level Analisis: ${currentStep + 1}/${questions.length}</span>
            <span>Progress: ${progressPercent}%</span>
          </div>
          <div style="height: 10px; background: #F0E6EC; border-radius: 99px; overflow: hidden;">
            <div style="height: 100%; width: ${progressPercent}%; background: var(--primary-gradient); transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1); border-radius: 99px;"></div>
          </div>
        </div>

        <div class="question-card" style="border: none; box-shadow: 0 12px 35px rgba(0,0,0,0.04); border-radius: 24px; padding: 32px; background: #FFF;">
          <div style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: #FFF0F5; color: var(--primary); font-size: 12px; font-weight: 800; border-radius: 99px; margin-bottom: 16px;">
            <span>🔍</span> Kategori: ${q.category}
          </div>
          
          <h2 class="question-title" style="font-size: 22px; font-weight: 800; color: var(--text-main); margin-bottom: 8px; line-height: 1.4;">${q.title}</h2>
          <p class="question-desc" style="font-size: 14.5px; margin-bottom: 24px;">${q.description}</p>

          <div style="display: grid; grid-template-columns: 1fr; gap: 12px;">
            ${q.options.map((opt, idx) => {
              const isSelected = this.testState.answers[q.id] === opt.value;
              const emoji = ['✨', '🌟', '💡', '🎯', '💫'][idx % 5];
              return `
                <div class="option-radio-label ${isSelected ? 'selected' : ''}" onclick="app.selectTestOption('${q.id}', '${opt.value}')" style="margin: 0; border: 2px solid ${isSelected ? 'var(--primary)' : 'var(--border-light)'}; background: ${isSelected ? 'var(--primary-light)' : '#FFF'}; padding: 16px 20px; border-radius: 16px; cursor: pointer; transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275); transform: ${isSelected ? 'scale(1.02)' : 'scale(1)'}; display: flex; align-items: center; gap: 16px;">
                  <div style="font-size: 24px;">${emoji}</div>
                  <div class="option-text-wrapper" style="flex: 1;">
                    <h4 style="font-size: 15px; font-weight: 700; color: ${isSelected ? 'var(--primary)' : 'var(--text-main)'}; margin-bottom: 4px;">${opt.label}</h4>
                    <p style="font-size: 13px; color: var(--text-muted); line-height: 1.4; margin: 0;">${opt.desc}</p>
                  </div>
                  <div style="width: 24px; height: 24px; border-radius: 50%; border: 2px solid ${isSelected ? 'var(--primary)' : '#DDD'}; background: ${isSelected ? 'var(--primary)' : 'transparent'}; display: flex; align-items: center; justify-content: center;">
                    ${isSelected ? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#FFF" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>' : ''}
                  </div>
                </div>
              `;
            }).join('')}
          </div>

          <div class="wizard-footer-actions" style="margin-top: 32px; display: flex; justify-content: space-between; align-items: center;">
            ${currentStep > 0 ? `
              <button class="btn btn-outline" style="border-radius: 99px; padding: 10px 20px;" onclick="app.prevTestStep()">
                ← Kembali
              </button>
            ` : `<div></div>`}

            <button class="btn btn-primary" id="btnNextStep" style="border-radius: 99px; padding: 12px 28px; font-size: 15px; box-shadow: 0 8px 20px rgba(188, 84, 124, 0.3); transition: all 0.2s; transform: ${this.testState.answers[q.id] ? 'scale(1.05)' : 'scale(1)'};" ${!this.testState.answers[q.id] ? 'disabled style="opacity: 0.5; cursor: not-allowed;"' : ''} onclick="app.nextTestStep()">
              ${currentStep === questions.length - 1 ? 'Mulai Analisis Pakar! 🚀' : 'Lanjut Tantangan! ⏭️'}
            </button>
          </div>
        </div>

        <div style="text-align: center; color: var(--text-light); font-size: 12px; margin-top: 16px; display: flex; justify-content: center; align-items: center; gap: 6px;">
          <span>🔒</span> Privasi Anda terlindungi. Data diproses di perangkat lokal Anda.
        </div>
      </div>
    `;
  }

  selectTestOption(questionId, value) {
    this.testState.answers[questionId] = value;
    this.renderTestWizard();
  }

  nextTestStep() {
    const questions = this.expertEngine.getQuestions();
    const currentQ = questions[this.testState.step];
    if (!this.testState.answers[currentQ.id]) {
      this.showToast("Silakan pilih salah satu opsi jawaban sebelum melanjutkan.", "info");
      return;
    }
    this.testState.step++;
    this.renderTestWizard();
  }

  prevTestStep() {
    if (this.testState.step > 0) {
      this.testState.step--;
      this.renderTestWizard();
    }
  }

  renderTestResult(container) {
    const result = this.expertEngine.evaluate(this.testState.answers);
    this.store.setLastTestResult(result);

    this.store.logActivity({
      type: 'test',
      title: `Mengikuti Tes Sistem Pakar KB`,
      detail: `Hasil rekomendasi utama: ${result.primaryMethod.name} (${result.compatibilityScore}% kecocokan kriteria). Rule acuan: ${result.ruleName}.`,
      badge: 'Tes KB',
      badgeColor: 'primary'
    });

    const m = result.primaryMethod;

    container.innerHTML = `
      <div class="test-wizard-container">
        <div class="disclaimer-banner">
          <div class="disclaimer-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
          </div>
          <div class="disclaimer-content">
            <h4>Penting: Ini Adalah Rekomendasi Awal, Bukan Diagnosis Medis</h4>
            <p>${result.safetyDisclaimer}</p>
          </div>
        </div>

        <div class="recommendation-result-box">
          <div class="result-hero-header">
            <span class="badge badge-success" style="margin-bottom: 10px;">
              ✓ Analisis Sistem Pakar Berhasil
            </span>
            <h2>Metode KB yang Berpotensi Cocok untuk Anda</h2>
            <p>Berdasarkan forward chaining atas Knowledge Base klinis terhadap preferensi dan riwayat kesehatan yang Anda berikan.</p>
          </div>

          <div class="primary-match-card">
            <div class="match-badge-wrap">
              <span class="match-score-pill">
                ★ ${result.compatibilityScore}% Kecocokan Kriteria
              </span>
              <span class="badge badge-primary">Rekomendasi Utama</span>
              <span class="badge badge-secondary">Rule Acuan: ${result.matchedRuleId}</span>
            </div>

            <div class="method-highlight-flex">
              <div class="method-main-info">
                <h3>${m.name}</h3>
                <span class="method-type-tag">${m.category} • ${m.type} • Durasi: ${m.duration}</span>
                <p style="font-size: 14.5px; color: var(--text-muted); line-height: 1.5; margin-bottom: 16px;">
                  ${m.shortDesc}
                </p>
              </div>
              <div style="background: var(--primary-light); padding: 16px 20px; border-radius: var(--radius-md); text-align: center; min-width: 140px;">
                <span style="font-size: 11px; font-weight: 700; color: var(--primary); text-transform: uppercase;">Efektivitas</span>
                <div style="font-size: 24px; font-weight: 800; color: var(--primary);">${m.effectiveness}</div>
                <span style="font-size: 11px; color: var(--text-light);">Standar WHO</span>
              </div>
            </div>

            <div class="rule-reason-box">
              <h4>Mengapa Metode Ini Direkomendasikan Berdasarkan Jawaban Anda?</h4>
              <p style="margin-bottom: 10px;"><strong>Penjelasan Klinis:</strong> ${result.rationale}</p>
              
              <ul style="padding-left: 20px; font-size: 13.5px; color: var(--text-main); display: flex; flex-direction: column; gap: 6px;">
                ${result.personalizedReasons.map(r => `<li>${r}</li>`).join('')}
              </ul>
            </div>

            <div class="rule-details-grid">
              ${result.ruleCriteriaSummary.map(item => `
                <div class="rule-detail-item">
                  <span>${item.label}</span>
                  <strong>${item.value}</strong>
                </div>
              `).join('')}
            </div>

            <div style="background: #FFFBEB; border: 1px solid #FDE68A; border-radius: var(--radius-md); padding: 14px 18px; margin-bottom: 24px; display: flex; align-items: flex-start; gap: 12px;">
              <span style="font-size: 18px; line-height: 1;">⚠️</span>
              <div>
                <strong style="font-size: 13px; color: #92400E;">Catatan Kehati-hatian untuk Dokter/Bidan:</strong>
                <p style="font-size: 13px; color: #78350F; margin-top: 2px;">${result.cautions}</p>
              </div>
            </div>

            <div class="action-buttons-row">
              <button class="btn btn-outline" onclick="app.openMethodDetailModal('${m.id}')">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                Lihat Informasi Lengkap Metode
              </button>
              
              <button class="btn btn-primary" onclick="app.startConsultationBooking('${m.name}')">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
                Konsultasikan dengan Dokter/Bidan →
              </button>

              <button class="btn btn-secondary" onclick="app.startTestWizard()">
                Ulangi Tes
              </button>
            </div>
          </div>

          ${result.alternativeMethods.length > 0 ? `
            <div class="alternative-methods-section">
              <h4>Metode Alternatif yang Dapat Menjadi Opsi Diskusi</h4>
              <div class="alternatives-grid">
                ${result.alternativeMethods.map(alt => `
                  <div class="alt-method-card">
                    <span class="badge badge-secondary" style="margin-bottom: 8px;">${alt.category}</span>
                    <h5>${alt.name}</h5>
                    <p>${alt.shortDesc}</p>
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                      <span style="font-size: 12px; font-weight: 700; color: var(--primary);">Efektivitas: ${alt.effectiveness}</span>
                      <button class="btn btn-outline btn-sm" onclick="app.openMethodDetailModal('${alt.id}')">Pelajari</button>
                    </div>
                  </div>
                `).join('')}
              </div>
            </div>
          ` : ''}
        </div>
      </div>
    `;
  }

  // ==========================================================
  // VIEW 3: INFORMASI KB (CARDS & MODAL DETAIL)
  // ==========================================================
  renderMethodsEncyclopedia() {
    const container = document.getElementById('view-informasi-kb');
    if (!container) return;

    const methods = this.store.getMethods();

    container.innerHTML = `
      <div class="methods-filter-bar">
        <div class="filter-pills" id="methodFilterPills">
          <button class="filter-pill active" onclick="app.filterMethodsByCategory('all', this)">Semua Metode (${methods.length})</button>
          <button class="filter-pill" onclick="app.filterMethodsByCategory('Jangka Panjang', this)">Jangka Panjang (LARC)</button>
          <button class="filter-pill" onclick="app.filterMethodsByCategory('Hormonal', this)">Hormonal</button>
          <button class="filter-pill" onclick="app.filterMethodsByCategory('Non-Hormonal', this)">Non-Hormonal</button>
          <button class="filter-pill" onclick="app.filterMethodsByCategory('Harian', this)">Harian / Sesuai Kebutuhan</button>
        </div>
        <div style="font-size: 13px; color: var(--text-light);">
          Menampilkan <strong id="methodsCountDisplay">${methods.length}</strong> metode kontrasepsi resmi
        </div>
      </div>

      <div class="methods-grid" id="methodsGridContainer">
        ${methods.map(m => this.createMethodCardHtml(m)).join('')}
      </div>
    `;
  }

  createMethodCardHtml(m) {
    return `
      <div class="kb-card" data-category="${m.category}" data-type="${m.type}">
        <div class="kb-card-top">
          <span class="kb-category-badge">${m.category}</span>
          <span class="kb-effectiveness-badge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            ${m.effectiveness} Efektif
          </span>
        </div>

        <h3>${m.name}</h3>
        <p class="kb-card-desc">${m.shortDesc}</p>

        <ul class="kb-highlights-list">
          <li>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
            <strong>Durasi Proteksi:</strong> ${m.duration}
          </li>
          <li>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span>${m.pros[0] || 'Aman dan teruji'}</span>
          </li>
          <li>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <span>${(m.sideEffects || '').slice(0, 45)}...</span>
          </li>
        </ul>

        <div class="kb-card-footer">
          <button class="btn btn-outline-primary btn-sm" onclick="app.openMethodDetailModal('${m.id}')">
            Lihat Detail & Efek Samping →
          </button>
          <button class="btn btn-primary btn-sm" onclick="app.startConsultationBooking('${m.name}')">
            Konsultasikan
          </button>
        </div>
      </div>
    `;
  }

  filterMethodsByCategory(category, pillEl) {
    if (pillEl) {
      document.querySelectorAll('#methodFilterPills .filter-pill').forEach(p => p.classList.remove('active'));
      pillEl.classList.add('active');
    }

    const cards = document.querySelectorAll('#methodsGridContainer .kb-card');
    let visibleCount = 0;

    cards.forEach(card => {
      const cat = card.getAttribute('data-category') || '';
      const type = card.getAttribute('data-type') || '';
      let show = false;

      if (category === 'all') {
        show = true;
      } else if (category === 'Jangka Panjang') {
        show = type.includes('Jangka Panjang');
      } else if (category === 'Hormonal') {
        show = cat.includes('Hormonal');
      } else if (category === 'Non-Hormonal') {
        show = cat.includes('Non-Hormonal');
      } else if (category === 'Harian') {
        show = type.includes('Harian') || type.includes('Saat Berhubungan');
      }

      card.style.display = show ? 'flex' : 'none';
      if (show) visibleCount++;
    });

    const display = document.getElementById('methodsCountDisplay');
    if (display) display.textContent = visibleCount;
  }

  filterMethodsList(query) {
    const cards = document.querySelectorAll('#methodsGridContainer .kb-card');
    cards.forEach(card => {
      const text = card.textContent.toLowerCase();
      card.style.display = text.includes(query) ? 'flex' : 'none';
    });
  }

  openMethodDetailModal(methodId) {
    const m = this.store.getMethodById(methodId);
    if (!m) return;

    const modalTitle = document.getElementById('globalModalTitle');
    const modalBody = document.getElementById('globalModalBody');
    const modalFooter = document.getElementById('globalModalFooter');
    const modalOverlay = document.getElementById('globalModalOverlay');

    if (!modalTitle || !modalBody || !modalOverlay) return;

    modalTitle.innerHTML = `
      <div style="display: flex; align-items: center; gap: 8px;">
        <span class="badge badge-primary">${m.category}</span>
        <span>${m.name}</span>
      </div>
    `;

    modalBody.innerHTML = `
      <div style="margin-bottom: 20px;">
        <div style="display: flex; align-items: center; justify-content: space-between; background: var(--hero-gradient); padding: 18px 22px; border-radius: var(--radius-md); border: 1px solid var(--border-light); margin-bottom: 20px;">
          <div>
            <span style="font-size: 12px; color: var(--text-light); text-transform: uppercase; font-weight: 700;">Tingkat Efektivitas</span>
            <div style="font-size: 26px; font-weight: 800; color: var(--primary);">${m.effectiveness}</div>
          </div>
          <div>
            <span style="font-size: 12px; color: var(--text-light); text-transform: uppercase; font-weight: 700;">Durasi Penggunaan</span>
            <div style="font-size: 18px; font-weight: 700; color: var(--text-main);">${m.duration}</div>
          </div>
          <div>
            <span style="font-size: 12px; color: var(--text-light); text-transform: uppercase; font-weight: 700;">Kategori</span>
            <div style="font-size: 16px; font-weight: 700; color: var(--text-main);">${m.type}</div>
          </div>
        </div>

        <h4 style="font-size: 15px; font-weight: 700; color: var(--primary); margin-bottom: 6px;">Cara Kerja Medis</h4>
        <p style="font-size: 14px; color: var(--text-main); line-height: 1.5; margin-bottom: 18px; background: var(--bg-card-subtle); padding: 14px; border-radius: var(--radius-sm); border-left: 3px solid var(--primary);">
          ${m.howItWorks}
        </p>

        <h4 style="font-size: 15px; font-weight: 700; color: #065F46; margin-bottom: 8px;">Kelebihan & Keunggulan</h4>
        <ul style="padding-left: 20px; font-size: 13.5px; color: var(--text-main); margin-bottom: 18px; display: flex; flex-direction: column; gap: 6px;">
          ${(m.pros || []).map(p => `<li>${p}</li>`).join('')}
        </ul>

        <h4 style="font-size: 15px; font-weight: 700; color: #92400E; margin-bottom: 8px;">Efek Samping Umum</h4>
        <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5; margin-bottom: 18px; background: #FFFBEB; padding: 12px 16px; border-radius: var(--radius-sm);">
          ${m.sideEffects}
        </p>

        <h4 style="font-size: 15px; font-weight: 700; color: #991B1B; margin-bottom: 8px;">Hal yang Perlu Diperhatikan (Kontraindikasi)</h4>
        <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5; margin-bottom: 18px;">
          ${m.cautions}
        </p>

        <div style="background: var(--primary-subtle); padding: 14px 18px; border-radius: var(--radius-sm); border: 1px dashed var(--accent-rose);">
          <strong style="font-size: 13px; color: var(--primary);">Sangat Ideal Untuk:</strong>
          <p style="font-size: 13px; color: var(--text-main); margin-top: 3px;">${m.idealFor}</p>
        </div>
      </div>
    `;

    modalFooter.innerHTML = `
      <button class="btn btn-outline" onclick="app.closeModal()">Tutup</button>
      <button class="btn btn-primary" onclick="app.closeModal(); app.startConsultationBooking('${m.name}')">
        Booking Konsultasi untuk Metode Ini →
      </button>
    `;

    modalOverlay.classList.add('active');
  }

  closeModal() {
    const modalOverlay = document.getElementById('globalModalOverlay');
    if (modalOverlay) modalOverlay.classList.remove('active');
  }

  // ==========================================================
  // VIEW 4: KONSULTASI DOKTER / BIDAN
  // ==========================================================
  renderConsultationsView() {
    const container = document.getElementById('view-konsultasi');
    if (!container) return;

    const doctors = this.store.getDoctors();

    container.innerHTML = `
      <div style="background: var(--hero-gradient); border: 1px solid var(--border-light); border-radius: var(--radius-xl); padding: 28px 32px; margin-bottom: 28px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
        <div>
          <h2 style="font-size: 22px; font-weight: 800; color: var(--text-main); margin-bottom: 6px;">Konsultasi Bersama Nakes Terverifikasi</h2>
          <p style="font-size: 14px; color: var(--text-muted); max-width: 580px;">Diskusikan hasil rekomendasi sistem pakar FemCare dengan dokter spesialis kebidanan (Sp.OG) atau bidan terlatih untuk rencana pemasangan yang aman dan tepat.</p>
        </div>
        <div>
          <button class="btn btn-outline" onclick="app.navigateTo('jadwal')">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            Lihat Jadwal Saya
          </button>
        </div>
      </div>

      <div class="doctors-grid" id="doctorsGridContainer">
        ${doctors.map(d => `
          <div class="doctor-card">
            <div class="doctor-header-flex">
              <div class="doctor-avatar">
                <img src="${d.photo}" alt="${d.name}" onerror="this.src='https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=300&q=80'">
              </div>
              <div class="doctor-meta">
                <h3>${d.name}</h3>
                <div class="doc-role">${d.title}</div>
                <div class="doc-clinic">${d.clinic}</div>
                <div style="display: flex; align-items: center; gap: 5px; font-size: 12px; color: #D97706; margin-top: 4px; font-weight: 700;">
                  ★ ${d.rating} (${d.reviewCount} ulasan pasien)
                </div>
              </div>
            </div>

            <div>
              <span class="doctor-status-badge available">● ${d.status} untuk Booking</span>
              <span class="badge badge-secondary" style="font-size: 11px;">${d.sip}</span>
            </div>

            <div class="doctor-schedule-snippet" style="margin-top: 12px;">
              <div><strong>Hari Praktik:</strong> ${d.availableDays.join(', ')}</div>
              <div><strong>Jam Tersedia:</strong> ${d.availableHours.join(' | ')}</div>
              <div style="margin-top: 4px; color: var(--primary); font-weight: 700;">Biaya: ${d.consultationFee}</div>
            </div>

            <div style="margin-top: auto; padding-top: 16px; border-top: 1px solid var(--border-light); display: flex; gap: 10px;">
              <button class="btn btn-primary" style="flex: 1;" onclick="app.openBookingModal('${d.id}')">
                Pilih Jadwal & Booking
              </button>
            </div>
          </div>
        `).join('')}
      </div>
    `;
  }

  filterDoctorsList(query) {
    const cards = document.querySelectorAll('#doctorsGridContainer .doctor-card');
    cards.forEach(card => {
      const text = card.textContent.toLowerCase();
      card.style.display = text.includes(query) ? 'flex' : 'none';
    });
  }

  startConsultationBooking(prefillMethod = '') {
    this.navigateTo('konsultasi');
    this.showToast(`Silakan pilih dokter atau bidan untuk mengonsultasikan ${prefillMethod}`, 'info');
  }

  openBookingModal(doctorId, defaultMethodTitle = '') {
    const doc = this.store.getDoctorById(doctorId);
    if (!doc) return;

    const modalTitle = document.getElementById('globalModalTitle');
    const modalBody = document.getElementById('globalModalBody');
    const modalFooter = document.getElementById('globalModalFooter');
    const modalOverlay = document.getElementById('globalModalOverlay');

    modalTitle.textContent = `Atur Janji Konsultasi dengan ${doc.name}`;

    const todayStr = new Date().toISOString().split('T')[0];
    const lastResult = this.store.getLastTestResult();
    const suggestedTopic = defaultMethodTitle || (lastResult ? `Konsultasi & Rekomendasi ${lastResult.primaryMethod.name}` : 'Konsultasi Pemilihan Metode KB');

    modalBody.innerHTML = `
      <form id="consultationBookingForm" onsubmit="event.preventDefault(); app.submitBooking('${doc.id}');">
        <div style="display: flex; align-items: center; gap: 14px; background: var(--bg-card-subtle); padding: 14px 18px; border-radius: var(--radius-md); border: 1px solid var(--border-light); margin-bottom: 20px;">
          <div style="width: 44px; height: 44px; border-radius: 50%; overflow: hidden; flex-shrink: 0;">
            <img src="${doc.photo}" alt="${doc.name}" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
          <div>
            <h4 style="font-size: 14.5px; font-weight: 700; color: var(--text-main);">${doc.name}</h4>
            <p style="font-size: 12px; color: var(--text-muted);">${doc.title} • ${doc.clinic}</p>
          </div>
        </div>

        <div class="booking-form-grid">
          <div class="form-group">
            <label class="form-label">Tanggal Konsultasi *</label>
            <input type="date" class="form-input" id="bookDate" min="${todayStr}" value="${todayStr}" required>
          </div>

          <div class="form-group">
            <label class="form-label">Pilih Jam / Slot Waktu *</label>
            <select class="form-select" id="bookTime" required>
              <option value="09:00 WIB">09:00 - 10:00 WIB</option>
              <option value="10:30 WIB" selected>10:30 - 11:30 WIB</option>
              <option value="14:00 WIB">14:00 - 15:00 WIB</option>
              <option value="16:30 WIB">16:30 - 17:30 WIB</option>
              <option value="19:00 WIB">19:00 - 20:00 WIB</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Jenis Layanan Konsultasi *</label>
            <select class="form-select" id="bookType" required>
              <option value="Tatap Muka di Klinik">Tatap Muka di Klinik / Praktik</option>
              <option value="Telekonsultasi Video">Telekonsultasi Virtual (Video Call)</option>
              <option value="Kunjungan Tindakan KB">Pemasangan / Tindakan KB Langsung</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Topik Utama Konsultasi *</label>
            <input type="text" class="form-input" id="bookTitle" value="${suggestedTopic}" required>
          </div>

          <div class="form-group full-width">
            <label class="form-label">Keluhan atau Catatan Tambahan untuk Nakes</label>
            <textarea class="form-textarea" id="bookNotes" rows="3" placeholder="Contoh: Sedang menyusui bayi usia 3 bulan, ada riwayat flek haid, ingin menanyakan kesiapan pemasangan IUD."></textarea>
          </div>
        </div>

        <div style="font-size: 12px; color: var(--text-light); margin-bottom: 6px;">
          ✓ Setelah booking dibuat, jadwal akan otomatis tersimpan di halaman Jadwal dan tercatat dalam pengingat dashboard Anda.
        </div>
      </form>
    `;

    modalFooter.innerHTML = `
      <button type="button" class="btn btn-outline" onclick="app.closeModal()">Batal</button>
      <button type="button" class="btn btn-primary" onclick="app.submitBooking('${doc.id}')">
        Konfirmasi & Buat Jadwal Konsultasi
      </button>
    `;

    modalOverlay.classList.add('active');
  }

  submitBooking(doctorId) {
    const doc = this.store.getDoctorById(doctorId);
    if (!doc) return;

    const dateVal = document.getElementById('bookDate')?.value;
    const timeVal = document.getElementById('bookTime')?.value;
    const typeVal = document.getElementById('bookType')?.value;
    const titleVal = document.getElementById('bookTitle')?.value;
    const notesVal = document.getElementById('bookNotes')?.value || 'Konsultasi perencanaan KB.';

    if (!dateVal || !timeVal || !titleVal) {
      this.showToast("Mohon lengkapi tanggal, jam, dan topik konsultasi.", "error");
      return;
    }

    this.store.addSchedule({
      doctorId: doc.id,
      doctorName: doc.name,
      date: dateVal,
      time: timeVal,
      type: typeVal,
      title: titleVal,
      notes: notesVal
    });

    this.closeModal();
    this.showToast(`Jadwal konsultasi berhasil dibuat! Muncul di kalender dan reminder Anda.`, "success");
    this.navigateTo('jadwal');
  }

  // ==========================================================
  // VIEW 5: JADWAL KB (KALENDER & DAFTAR)
  // ==========================================================
  renderSchedulesView() {
    const container = document.getElementById('view-jadwal');
    if (!container) return;

    const user = this.store.getCurrentUser();
    const schedules = this.store.getSchedules(user.id);

    container.innerHTML = `
      <div class="schedule-view-controls">
        <div style="display: flex; align-items: center; gap: 12px;">
          <h2 style="font-size: 20px; font-weight: 800; color: var(--text-main);">Agenda Jadwal & Kontrol KB</h2>
          <span class="badge badge-primary">${schedules.length} Jadwal Aktif</span>
        </div>
        <div style="display: flex; gap: 10px;">
          <button class="btn btn-primary btn-sm" onclick="app.navigateTo('konsultasi')">
            + Tambah Jadwal Konsultasi
          </button>
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 28px;">
        <div>
          <div class="schedule-list">
            ${schedules.length > 0 ? schedules.map(s => {
              const d = new Date(s.date);
              const day = isNaN(d.getDate()) ? '12' : d.getDate();
              const month = isNaN(d.getTime()) ? 'OKT' : d.toLocaleString('id-ID', { month: 'short' });

              return `
                <div class="schedule-card">
                  <div style="display: flex; align-items: center; flex: 1;">
                    <div class="schedule-date-badge">
                      <span class="day-num">${day}</span>
                      <span class="month-name">${month}</span>
                    </div>
                    <div class="schedule-main-body">
                      <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                        <span class="badge ${s.status === 'Dikonfirmasi' ? 'badge-success' : (s.status === 'Selesai' ? 'badge-info' : 'badge-warning')}">
                          ${s.status}
                        </span>
                        <span style="font-size: 12px; color: var(--text-light);">${s.type}</span>
                      </div>
                      <h4>${s.title}</h4>
                      <div class="schedule-meta-row">
                        <span>
                          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                          ${s.doctorName}
                        </span>
                        <span>
                          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                          ${s.time}
                        </span>
                      </div>
                      ${s.notes ? `
                        <p style="font-size: 12.5px; color: var(--text-muted); margin-top: 8px; background: var(--bg-card-subtle); padding: 8px 12px; border-radius: var(--radius-sm);">
                          <strong>Catatan:</strong> ${s.notes}
                        </p>
                      ` : ''}
                    </div>
                  </div>
                  <div style="display: flex; flex-direction: column; gap: 8px; margin-left: 16px;">
                    <button class="btn btn-outline btn-sm" onclick="app.cancelSchedule('${s.id}')">
                      Batalkan
                    </button>
                  </div>
                </div>
              `;
            }).join('') : `
              <div class="fem-card" style="text-align: center; padding: 40px 20px;">
                <p style="color: var(--text-muted); font-size: 14.5px; margin-bottom: 14px;">Belum ada jadwal yang terdaftar.</p>
                <button class="btn btn-primary" onclick="app.navigateTo('konsultasi')">Buat Janji Konsultasi Baru</button>
              </div>
            `}
          </div>
        </div>

        <div>
          <div class="calendar-widget">
            <div class="calendar-header">
              <h4 style="font-size: 16px; font-weight: 700; color: var(--text-main);">
                Kalender ${new Date().toLocaleString('id-ID', { month: 'long', year: 'numeric' })}
              </h4>
              <span class="badge badge-primary">Bulan Ini</span>
            </div>

            <div class="calendar-grid">
              <div class="cal-day-header">Min</div>
              <div class="cal-day-header">Sen</div>
              <div class="cal-day-header">Sel</div>
              <div class="cal-day-header">Rab</div>
              <div class="cal-day-header">Kam</div>
              <div class="cal-day-header">Jum</div>
              <div class="cal-day-header">Sab</div>

              ${this.generateCalendarDaysHtml(schedules)}
            </div>

            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border-light); font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 12px;">
              <span style="display: inline-flex; align-items: center; gap: 4px;">
                <span style="width: 10px; height: 10px; border-radius: 50%; background: var(--primary);"></span> Ada Jadwal
              </span>
              <span style="display: inline-flex; align-items: center; gap: 4px;">
                <span style="width: 10px; height: 10px; border-radius: 50%; border: 2px solid var(--primary);"></span> Hari Ini
              </span>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  generateCalendarDaysHtml(schedules) {
    const today = new Date();
    const currentDay = today.getDate();
    let html = '';

    const activeDates = schedules.map(s => {
      const d = new Date(s.date);
      return !isNaN(d.getDate()) ? d.getDate() : null;
    }).filter(Boolean);

    for (let i = 0; i < 4; i++) {
      html += `<div class="cal-day-cell" style="opacity: 0.3;">${27 + i}</div>`;
    }

    for (let day = 1; day <= 31; day++) {
      const isToday = (day === currentDay);
      const hasEvent = activeDates.includes(day);

      html += `
        <div class="cal-day-cell ${isToday ? 'today' : ''} ${hasEvent ? 'has-event' : ''}" onclick="app.showToast('Jadwal tanggal ${day}: ${hasEvent ? 'Terdapat agenda nakes' : 'Tidak ada agenda'}', 'info')">
          ${day}
        </div>
      `;
    }

    return html;
  }

  cancelSchedule(scheduleId) {
    if (confirm("Apakah Anda yakin ingin membatalkan jadwal konsultasi ini?")) {
      this.store.deleteSchedule(scheduleId);
      this.showToast("Jadwal konsultasi berhasil dibatalkan.", "info");
      this.renderSchedulesView();
    }
  }

  openNewReminderModal() {
    const modalTitle = document.getElementById('globalModalTitle');
    const modalBody = document.getElementById('globalModalBody');
    const modalFooter = document.getElementById('globalModalFooter');
    const modalOverlay = document.getElementById('globalModalOverlay');

    modalTitle.textContent = "Tambah Pengingat / Reminder KB";

    const todayStr = new Date().toISOString().split('T')[0];

    modalBody.innerHTML = `
      <form id="reminderForm" onsubmit="event.preventDefault(); app.saveNewReminder();">
        <div class="form-group">
          <label class="form-label">Judul Pengingat *</label>
          <input type="text" class="form-input" id="remTitle" placeholder="Contoh: Minum Pil KB Malam / Jadwal Suntik 3 Bulan" required>
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi & Catatan</label>
          <input type="text" class="form-input" id="remDesc" placeholder="Contoh: Jangan lupa minum pil jam 20:00 dengan air putih hangat.">
        </div>
        <div class="booking-form-grid">
          <div class="form-group">
            <label class="form-label">Tanggal Pelaksanaan *</label>
            <input type="date" class="form-input" id="remDate" value="${todayStr}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Jam Pelaksanaan *</label>
            <input type="time" class="form-input" id="remTime" value="20:00" required>
          </div>
        </div>
      </form>
    `;

    modalFooter.innerHTML = `
      <button class="btn btn-outline" onclick="app.closeModal()">Batal</button>
      <button class="btn btn-primary" onclick="app.saveNewReminder()">Simpan Pengingat</button>
    `;

    modalOverlay.classList.add('active');
  }

  saveNewReminder() {
    const title = document.getElementById('remTitle')?.value;
    const desc = document.getElementById('remDesc')?.value || 'Pengingat mandiri rutinitas KB.';
    const date = document.getElementById('remDate')?.value;
    const time = document.getElementById('remTime')?.value;

    if (!title || !date) {
      this.showToast("Mohon lengkapi judul dan tanggal pengingat.", "error");
      return;
    }

    this.store.addReminder({
      title,
      description: desc,
      datetime: `${date} ${time}`
    });

    this.closeModal();
    this.showToast("Pengingat berhasil ditambahkan ke dashboard.", "success");
    if (this.currentView === 'dashboard') {
      this.renderUserDashboard();
    }
  }

  deleteReminder(id) {
    this.store.deleteReminder(id);
    this.showToast("Pengingat berhasil dihapus.", "info");
    if (this.currentView === 'dashboard') {
      this.renderUserDashboard();
    }
  }

  // ==========================================================
  // VIEW 6: QUIZ SEPUTAR KB
  // ==========================================================
    renderQuizView() {
    const container = document.getElementById('view-quiz');
    if (!container) return;

    if (!this.quizState.isPlaying) {
      container.innerHTML = `
        <div class="max-w-4xl mx-auto space-y-6">
          <div>
            <button onclick="app.navigateTo('dashboard')" class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 hover:text-[#de5187] transition cursor-pointer">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
              <span class="text-sm font-bold">Quiz KB</span>
            </button>
          </div>

          <div class="bg-gradient-to-r from-[#fae8ef] via-[#faedf2] to-[#fdedf3] rounded-3xl p-6 sm:p-8 border border-rose-100/80 shadow-2xs relative overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
              <div class="md:col-span-8 space-y-3 z-10">
                <h1 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight leading-snug">
                  Yuk, uji pengetahuanmu tentang KB!
                </h1>
                <p class="text-xs text-slate-500 max-w-md leading-relaxed">
                  Jawab pertanyaan dengan benar dan dapatkan skor.
                </p>
                <div class="pt-1">
                  <button onclick="app.startQuizQuestions()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold rounded-xl shadow-xs transition cursor-pointer">
                    <span>Mulai Quiz</span>
                  </button>
                </div>
              </div>
              <div class="md:col-span-4 flex justify-center md:justify-end items-center">
                <img src="/images/auth-woman-hero.png" alt="Ilustrasi Quiz" class="max-h-36 sm:max-h-40 object-contain pointer-events-none select-none">
              </div>
            </div>
          </div>

          <div class="border-b border-slate-200/80">
            <div class="flex items-center gap-6 text-xs font-semibold">
              <button class="pb-2.5 text-[#de5187] border-b-2 border-[#de5187] font-bold">Kuis Tersedia</button>
              <button class="pb-2.5 text-slate-400 hover:text-slate-600">Populer</button>
              <button class="pb-2.5 text-slate-400 hover:text-slate-600">Semua</button>
            </div>
          </div>

          <div class="space-y-3">
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs flex items-center justify-between gap-4 hover:border-[#de5187]/40 transition">
              <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-[#fceded] text-[#de5187] flex items-center justify-center shrink-0 font-bold">📄</div>
                <div>
                  <h3 class="text-xs sm:text-sm font-bold text-slate-800">Mitos atau Fakta? Seputar KB</h3>
                  <p class="text-[11px] text-slate-400 mt-0.5">10 soal &bull; 5 menit</p>
                </div>
              </div>
              <button onclick="app.startQuizQuestions()" class="px-5 py-1.5 rounded-full border border-[#de5187] text-[#de5187] hover:bg-[#de5187] hover:text-white text-xs font-bold transition cursor-pointer">
                Mulai
              </button>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs flex items-center justify-between gap-4 hover:border-[#de5187]/40 transition">
              <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-[#fceded] text-[#de5187] flex items-center justify-center shrink-0 font-bold">⏳</div>
                <div>
                  <h3 class="text-xs sm:text-sm font-bold text-slate-800">Jenis-jenis KB</h3>
                  <p class="text-[11px] text-slate-400 mt-0.5">10 soal &bull; 5 menit</p>
                </div>
              </div>
              <button onclick="app.startQuizQuestions()" class="px-5 py-1.5 rounded-full border border-[#de5187] text-[#de5187] hover:bg-[#de5187] hover:text-white text-xs font-bold transition cursor-pointer">
                Mulai
              </button>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs flex items-center justify-between gap-4 hover:border-[#de5187]/40 transition">
              <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-[#fceded] text-[#de5187] flex items-center justify-center shrink-0 font-bold">🔔</div>
                <div>
                  <h3 class="text-xs sm:text-sm font-bold text-slate-800">Tips Sehat KB</h3>
                  <p class="text-[11px] text-slate-400 mt-0.5">10 soal &bull; 5 menit</p>
                </div>
              </div>
              <button onclick="app.startQuizQuestions()" class="px-5 py-1.5 rounded-full border border-[#de5187] text-[#de5187] hover:bg-[#de5187] hover:text-white text-xs font-bold transition cursor-pointer">
                Mulai
              </button>
            </div>
          </div>
        </div>
      `;
      return;
    }

    const currentIdx = this.quizState.currentIndex;
    const totalQ = 10;

    if (currentIdx >= totalQ) {
      this.renderQuizFinished(container);
      return;
    }

    const demoQuestions = [
      { q: "Pil KB perlu digunakan sesuai jadwal rutin yang sama setiap harinya.", choice: "Fakta" },
      { q: "IUD hanya untuk yang sudah melahirkan.", choice: "Mitos" },
      { q: "Semua metode KB melindungi dari infeksi menular seksual (IMS).", choice: "Fakta" },
      { q: "Implan perlu tindakan pemasangan oleh tenaga terlatih.", choice: "Fakta" },
      { q: "Suntik KB perlu jadwal ulang secara berkala.", choice: "Fakta" },
      { q: "KB hormonal bisa mengubah pola haid atau siklus bulanan.", choice: "Fakta" },
      { q: "Penggunaan KB menyebabkan infertilitas permanen.", choice: "Fakta" },
      { q: "IUD tembaga tidak mengandung hormon sintetis.", choice: "Fakta" },
      { q: "Metode KB tertentu cocok untuk semua orang tanpa terkecuali.", choice: "Mitos" },
      { q: "Konsultasi membantu memilih metode yang tepat sesuai kondisi tubuh.", choice: "Fakta" },
    ];

    const currentItem = demoQuestions[currentIdx];
    const progressWidth = ((currentIdx + 1) / totalQ) * 100;
    const selectedAns = this.quizState.answers[currentIdx] || currentItem.choice;

    container.innerHTML = `
      <div class="max-w-3xl mx-auto space-y-4">
        <div class="flex items-center justify-between">
          <button onclick="app.restartQuiz()" class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 hover:text-[#de5187] transition cursor-pointer">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
            <span class="text-sm font-bold">Mitos atau Fakta? Seputar KB</span>
          </button>
          <span class="text-xs text-slate-400 font-semibold">Pertanyaan ${currentIdx + 1} dari ${totalQ} &bull; 5 menit</span>
        </div>

        <div class="w-full h-1 bg-slate-100 rounded-full overflow-hidden">
          <div class="h-full bg-[#de5187] transition-all duration-300 rounded-full" style="width: ${progressWidth}%;"></div>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-2xs space-y-5">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
            <div class="md:col-span-9 space-y-2">
              <span class="inline-block text-[10px] font-extrabold text-[#de5187] uppercase tracking-wider bg-[#fceded] px-2.5 py-0.5 rounded-md">
                MITOS ATAU FAKTA?
              </span>
              <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-snug">
                ${currentItem.q}
              </h2>
              <p class="text-xs text-slate-400">
                Tentukan apakah pernyataan di atas merupakan mitos atau fakta.
              </p>
            </div>
            <div class="md:col-span-3 flex justify-end">
              <img src="/images/auth-woman-hero.png" alt="Ilustrasi" class="h-20 object-contain pointer-events-none select-none hidden sm:block">
            </div>
          </div>

          <div class="space-y-2.5">
            <label onclick="app.setQuizAnswer(${currentIdx}, 'Mitos')" class="relative flex items-center justify-between p-3.5 rounded-2xl border ${selectedAns === 'Mitos' ? 'border-[#de5187] bg-[#fdedf3]/40' : 'border-slate-200/90'} hover:border-[#de5187]/60 cursor-pointer transition select-none">
              <div class="flex items-center gap-3">
                <input type="radio" ${selectedAns === 'Mitos' ? 'checked' : ''} class="w-4 h-4 text-[#de5187] accent-[#de5187]">
                <div>
                  <span class="text-xs font-bold text-slate-800">Mitos</span>
                  <span class="text-[11px] text-slate-400 block">Pernyataan tidak benar</span>
                </div>
              </div>
            </label>

            <label onclick="app.setQuizAnswer(${currentIdx}, 'Fakta')" class="relative flex items-center justify-between p-3.5 rounded-2xl border ${selectedAns === 'Fakta' ? 'border-[#de5187] bg-[#fdedf3]/40' : 'border-slate-200/90'} hover:border-[#de5187]/60 cursor-pointer transition select-none">
              <div class="flex items-center gap-3">
                <input type="radio" ${selectedAns === 'Fakta' ? 'checked' : ''} class="w-4 h-4 text-[#de5187] accent-[#de5187]">
                <div>
                  <span class="text-xs font-bold text-slate-800">Fakta</span>
                  <span class="text-[11px] text-slate-400 block">Pernyataan benar</span>
                </div>
              </div>
            </label>
          </div>

          <div class="p-3.5 rounded-2xl bg-[#fdedf3] border border-rose-100 flex items-start gap-2.5 text-xs text-[#de5187]">
            <span class="text-sm">ℹ️</span>
            <p class="text-[11.5px] leading-relaxed">
              Jawaban dipilih: ${selectedAns}. Pembahasan akan ditampilkan setelah kamu menyelesaikan 10 pertanyaan.
            </p>
          </div>

          <div class="flex items-center gap-3 pt-6 border-t border-slate-100">
            <button onclick="app.prevQuizQuestion()" ${currentIdx === 0 ? 'disabled class="opacity-50 cursor-not-allowed flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600"' : 'class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer"'}>
              Sebelumnya
            </button>
            <button onclick="app.nextQuizQuestion()" class="flex-1 py-2.5 px-4 rounded-xl bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold transition shadow-xs cursor-pointer">
              ${currentIdx === 9 ? 'Lihat Hasil Kuis' : 'Pertanyaan Berikutnya'}
            </button>
          </div>
        </div>
        <p class="text-center text-[10.5px] text-slate-400">Ragu-ragu? Progres yang belum selesai tidak masuk ke hasil kuis.</p>
      </div>
    `;
  }

  startQuizQuestions() {
    this.quizState = {
      isPlaying: true,
      currentIndex: 0,
      answers: {}
    };
    this.renderQuizView();
  }

  setQuizAnswer(idx, ans) {
    this.quizState.answers[idx] = ans;
    this.renderQuizView();
  }

  nextQuizQuestion() {
    this.quizState.currentIndex++;
    this.renderQuizView();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  prevQuizQuestion() {
    if (this.quizState.currentIndex > 0) {
      this.quizState.currentIndex--;
      this.renderQuizView();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  }

  restartQuiz() {
    this.quizState = {
      isPlaying: false,
      currentIndex: 0,
      answers: {}
    };
    this.renderQuizView();
  }

  renderQuizFinished(container) {
    container.innerHTML = `
      <div class="max-w-4xl mx-auto space-y-6">
        <div>
          <button onclick="app.restartQuiz()" class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 hover:text-[#de5187] transition cursor-pointer mb-1">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
            <span class="text-sm font-bold">Hasil Quiz</span>
          </button>
          <p class="text-xs text-slate-400">
            Mitos atau Fakta? Seputar KB &bull; 10 pertanyaan selesai
          </p>
        </div>

        <div class="bg-gradient-to-r from-[#fae8ef] via-[#faedf2] to-[#fdedf3] rounded-3xl p-5 sm:p-7 border border-rose-100/80 shadow-2xs">
          <div class="flex items-center gap-4 sm:gap-6">
            <div class="w-20 h-20 sm:w-22 sm:h-22 rounded-full bg-white text-[#de5187] font-black text-2xl sm:text-3xl flex items-center justify-center shrink-0 shadow-2xs border border-rose-100/60">
              8/10
            </div>
            <div class="space-y-1">
              <h2 class="text-base sm:text-lg font-black text-slate-800 leading-snug">
                Bagus! Terus kenali pilihan KB.
              </h2>
              <p class="text-xs font-bold text-slate-600">
                8 jawaban benar &bull; 2 jawaban perlu dipelajari
              </p>
              <p class="text-[11px] text-slate-400 leading-relaxed">
                Skor ini mengukur pengetahuan quiz, bukan kecocokan metode KB atau kondisi kesehatan.
              </p>
            </div>
          </div>
        </div>

        <div class="space-y-3.5">
          <h3 class="text-xs font-bold text-slate-800 tracking-tight">Pembahasan 10 Pertanyaan</h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
              <h4 class="text-xs font-bold text-slate-800">1. Pil KB perlu digunakan sesuai jadwal.</h4>
              <p class="text-[11px] text-emerald-600 font-bold">&#10003; Jawabanmu benar</p>
              <p class="text-[11px] text-slate-400">Fakta. Ikuti petunjuk jenis pil dan tenaga kesehatan.</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
              <h4 class="text-xs font-bold text-slate-800">6. KB hormonal bisa mengubah pola haid.</h4>
              <p class="text-[11px] text-emerald-600 font-bold">&#10003; Jawabanmu benar</p>
              <p class="text-[11px] text-slate-400">Fakta. Perubahan dapat terjadi dan perlu dibahas bila mengganggu.</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
              <h4 class="text-xs font-bold text-slate-800">2. IUD hanya untuk yang sudah melahirkan.</h4>
              <p class="text-[11px] text-emerald-600 font-bold">&#10003; Jawabanmu benar</p>
              <p class="text-[11px] text-slate-400">Mitos. Kelayakan dinilai, bukan hanya riwayat melahirkan.</p>
            </div>
            <div class="bg-[#fceded]/50 rounded-2xl p-4 border border-rose-200/80 shadow-2xs space-y-1.5">
              <h4 class="text-xs font-bold text-slate-800">7. KB menyebabkan infertilitas permanen.</h4>
              <p class="text-[11px] text-[#de5187] font-bold">Perlu dipelajari &bull; Jawabanmu: Fakta</p>
              <p class="text-[11px] text-slate-500">Mitos. Metode reversibel tidak menyebabkan infertilitas permanen; suntik dapat menunda kembalinya kesuburan.</p>
            </div>
            <div class="bg-[#fceded]/50 rounded-2xl p-4 border border-rose-200/80 shadow-2xs space-y-1.5">
              <h4 class="text-xs font-bold text-slate-800">3. Semua KB melindungi dari IMS.</h4>
              <p class="text-[11px] text-[#de5187] font-bold">Perlu dipelajari &bull; Jawabanmu: Fakta</p>
              <p class="text-[11px] text-slate-500">Mitos. Kondom membantu mengurangi risiko IMS; metode lain tidak.</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
              <h4 class="text-xs font-bold text-slate-800">8. IUD tembaga tidak mengandung hormon.</h4>
              <p class="text-[11px] text-emerald-600 font-bold">&#10003; Jawabanmu benar</p>
              <p class="text-[11px] text-slate-400">Fakta. IUD hormonal merupakan jenis yang berbeda.</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
              <h4 class="text-xs font-bold text-slate-800">4. Implan perlu tindakan pemasangan.</h4>
              <p class="text-[11px] text-emerald-600 font-bold">&#10003; Jawabanmu benar</p>
              <p class="text-[11px] text-slate-400">Fakta. Dipasang dan dilepas oleh tenaga terlatih.</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
              <h4 class="text-xs font-bold text-slate-800">9. Metode KB cocok untuk semua orang.</h4>
              <p class="text-[11px] text-emerald-600 font-bold">&#10003; Jawabanmu benar</p>
              <p class="text-[11px] text-slate-400">Mitos. Kondisi kesehatan dan preferensi perlu dinilai.</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
              <h4 class="text-xs font-bold text-slate-800">5. Suntik KB perlu jadwal ulang.</h4>
              <p class="text-[11px] text-emerald-600 font-bold">&#10003; Jawabanmu benar</p>
              <p class="text-[11px] text-slate-400">Fakta. Jadwal berbeda menurut jenis suntikan.</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-2xs space-y-1.5">
              <h4 class="text-xs font-bold text-slate-800">10. Konsultasi membantu memilih metode.</h4>
              <p class="text-[11px] text-emerald-600 font-bold">&#10003; Jawabanmu benar</p>
              <p class="text-[11px] text-slate-400">Fakta. Dokter atau bidan menilai kelayakan dan kebutuhan.</p>
            </div>
          </div>
        </div>

        <div class="flex items-center gap-3 pt-2">
          <button onclick="app.restartQuiz()" class="flex-1 py-3 px-4 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer text-center">
            Kembali ke Quiz
          </button>
          <button onclick="app.navigateTo('informasi-kb')" class="flex-1 py-3 px-4 rounded-xl bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold transition shadow-xs cursor-pointer text-center">
            Pelajari Informasi KB
          </button>
        </div>

        <div class="p-3.5 rounded-2xl bg-[#fdedf3] border border-rose-100 flex items-start gap-2.5 text-xs text-[#de5187]">
          <span class="text-sm">ℹ️</span>
          <p class="text-[11.5px] leading-relaxed">
            Punya pertanyaan tentang KB? Diskusikan dengan dokter atau bidan agar informasi sesuai dengan kebutuhanmu.
          </p>
        </div>
      </div>
    `;
  }

  // ==========================================================
  // VIEW 7: RIWAYAT KB & TIMELINE
  // ==========================================================
  renderHistoryView() {
    const container = document.getElementById('view-riwayat');
    if (!container) return;

    const user = this.store.getCurrentUser();
    const logs = this.store.getActivityLogs(user.id);
    const lastResult = this.store.getLastTestResult();

    container.innerHTML = `
      <div style="max-width: 820px; margin: 0 auto;">
        <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between;">
          <div>
            <h2 style="font-size: 20px; font-weight: 800; color: var(--text-main);">Riwayat Aktivitas & Perjalanan KB</h2>
            <p style="font-size: 13px; color: var(--text-muted);">Rekam jejak tes sistem pakar, konsultasi nakes, dan pengingat Anda</p>
          </div>
        </div>

        ${lastResult ? `
          <div class="fem-card" style="margin-bottom: 28px; border-left: 5px solid var(--primary); background: #FFF9FB;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
              <span class="badge badge-primary">Hasil Tes Sistem Pakar Terbaru</span>
              <span style="font-size: 12px; color: var(--text-light);">${new Date(lastResult.timestamp).toLocaleString('id-ID')}</span>
            </div>
            <h3 style="font-size: 18px; font-weight: 800; color: var(--text-main); margin-bottom: 4px;">
              Rekomendasi Utama: ${lastResult.primaryMethod.name} (${lastResult.compatibilityScore}% Kecocokan)
            </h3>
            <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5; margin-bottom: 12px;">
              ${lastResult.rationale}
            </p>
            <div style="display: flex; gap: 10px;">
              <button class="btn btn-outline btn-sm" onclick="app.openMethodDetailModal('${lastResult.primaryMethod.id}')">Lihat Metode</button>
              <button class="btn btn-primary btn-sm" onclick="app.startConsultationBooking('${lastResult.primaryMethod.name}')">Jadwalkan Konsultasi</button>
            </div>
          </div>
        ` : ''}

        <div class="timeline-container">
          ${logs.map(log => `
            <div class="timeline-item">
              <div class="timeline-dot"></div>
              <div class="timeline-card">
                <div class="timeline-header">
                  <div style="display: flex; align-items: center; gap: 8px;">
                    <span class="badge badge-${log.badgeColor || 'primary'}">${log.badge || 'Aktivitas'}</span>
                    <h4>${log.title}</h4>
                  </div>
                  <span class="timeline-time">${log.timestamp}</span>
                </div>
                <p style="font-size: 13.5px; color: var(--text-muted); line-height: 1.5;">${log.detail}</p>
              </div>
            </div>
          `).join('')}
        </div>
      </div>
    `;
  }

  // ==========================================================
  // VIEW 8: PROFIL PENGGUNA
  // ==========================================================
  renderProfileView() {
    const container = document.getElementById('view-profil');
    if (!container) return;

    const user = this.store.getCurrentUser();

    container.innerHTML = `
      <div style="max-width: 680px; margin: 0 auto;">
        <div class="fem-card">
          <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 24px;">
            <div class="avatar-circle" style="width: 72px; height: 72px; font-size: 26px;">
              <img src="${user.avatar || 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=150&q=80'}" alt="${user.name}">
            </div>
            <div>
              <h2 style="font-size: 20px; font-weight: 800;">${user.name}</h2>
              <p style="font-size: 13px; color: var(--text-light);">${user.email} • ${user.phone || '0812-3456-7890'}</p>
              <span class="badge badge-success" style="margin-top: 6px;">Akun Pasien Aktif</span>
            </div>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
            <div style="background: var(--bg-card-subtle); padding: 14px; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
              <span style="font-size: 12px; color: var(--text-light);">Status KB Saat Ini:</span>
              <h4 style="font-size: 14px; font-weight: 700; color: var(--text-main); margin-top: 2px;">${user.currentMethod || 'Belum Menggunakan KB'}</h4>
            </div>
            <div style="background: var(--bg-card-subtle); padding: 14px; border-radius: var(--radius-md); border: 1px solid var(--border-light);">
              <span style="font-size: 12px; color: var(--text-light);">Status Menyusui:</span>
              <h4 style="font-size: 14px; font-weight: 700; color: var(--text-main); margin-top: 2px;">${user.isBreastfeeding ? 'Ya (Sedang Menyusui)' : 'Tidak'}</h4>
            </div>
          </div>

          <div style="border-top: 1px solid var(--border-light); padding-top: 24px; margin-bottom: 24px;">
            <h4 style="font-size: 16px; font-weight: 800; margin-bottom: 16px; color: var(--text-main);">Pengaturan Akun</h4>
            
            <div style="display: flex; flex-direction: column; gap: 12px;">
              <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: #FFF; border: 1px solid var(--border-light); border-radius: 12px; cursor: pointer; transition: all 0.2s;" onclick="app.showToast('Fitur Edit Profil sudah sinkron otomatis dengan akun', 'info')">
                <div style="display: flex; align-items: center; gap: 12px;">
                  <div style="width: 36px; height: 36px; border-radius: 50%; background: #FDF9FB; display: flex; align-items: center; justify-content: center; color: var(--primary);">✏️</div>
                  <div>
                    <div style="font-weight: 700; font-size: 14px;">Edit Profil</div>
                    <div style="font-size: 12px; color: var(--text-muted);">Ubah nama, email, dan foto profil</div>
                  </div>
                </div>
                <span style="color: var(--text-light);">›</span>
              </div>

              <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: #FFF; border: 1px solid var(--border-light); border-radius: 12px; cursor: pointer; transition: all 0.2s;" onclick="app.showToast('Fitur Ubah Kata Sandi aktif', 'info')">
                <div style="display: flex; align-items: center; gap: 12px;">
                  <div style="width: 36px; height: 36px; border-radius: 50%; background: #FDF9FB; display: flex; align-items: center; justify-content: center; color: var(--primary);">🔒</div>
                  <div>
                    <div style="font-weight: 700; font-size: 14px;">Ubah Kata Sandi</div>
                    <div style="font-size: 12px; color: var(--text-muted);">Perbarui keamanan akun Anda</div>
                  </div>
                </div>
                <span style="color: var(--text-light);">›</span>
              </div>

              <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: #FFF; border: 1px solid var(--border-light); border-radius: 12px; cursor: pointer; transition: all 0.2s;" onclick="app.logout()">
                <div style="display: flex; align-items: center; gap: 12px;">
                  <div style="width: 36px; height: 36px; border-radius: 50%; background: #FFF5F5; display: flex; align-items: center; justify-content: center; color: var(--danger);">🚪</div>
                  <div>
                    <div style="font-weight: 700; font-size: 14px; color: var(--danger);">Keluar Akun</div>
                    <div style="font-size: 12px; color: var(--text-muted);">Akhiri sesi Anda saat ini</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div style="border-top: 1px solid var(--border-light); padding-top: 24px;">
            <h4 style="font-size: 14px; font-weight: 700; margin-bottom: 12px; color: var(--text-muted);">Aksi Akun & Reset</h4>
            <div style="display: flex; gap: 12px;">
              ${user.role !== 'admin' ? `<button class="btn btn-outline btn-sm" onclick="app.switchRole('admin')">Coba Mode Admin</button>` : `<button class="btn btn-outline btn-sm" onclick="app.switchRole('user')">Coba Mode Pasien</button>`}
              <button class="btn btn-outline btn-sm" onclick="app.resetDataConfirm()">Reset Data Demo</button>
            </div>
          </div>
        </div>
      </div>
    `;
  }

  logout() {
    this.store.logout();
    this.showToast("Berhasil keluar. Mengalihkan ke login...", "success");
    setTimeout(() => {
      window.location.href = '/login';
    }, 800);
  }

  // ==========================================================
  // VIEW ADMIN 1: ADMIN DASHBOARD OVERVIEW
  // ==========================================================
  renderAdminDashboard() {
    const container = document.getElementById('view-admin-dashboard');
    if (!container) return;

    const users = this.store.getUsers();
    const methods = this.store.getMethods();
    const rules = this.store.getRules();
    const schedules = this.store.getSchedules();

    container.innerHTML = `
      <div class="admin-metrics-grid">
        <div class="admin-metric-card">
          <div class="stat-icon pink">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
          </div>
          <div>
            <div class="stat-number">${users.length}</div>
            <div class="stat-label">Total Pengguna</div>
          </div>
        </div>

        <div class="admin-metric-card">
          <div class="stat-icon mauve">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
          </div>
          <div>
            <div class="stat-number">${methods.length}</div>
            <div class="stat-label">Metode KB</div>
          </div>
        </div>

        <div class="admin-metric-card">
          <div class="stat-icon green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line></svg>
          </div>
          <div>
            <div class="stat-number">${schedules.length}</div>
            <div class="stat-label">Total Konsultasi</div>
          </div>
        </div>

        <div class="admin-metric-card">
          <div class="stat-icon amber">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
          </div>
          <div>
            <div class="stat-number">${rules.length}</div>
            <div class="stat-label">Rule Sistem Pakar</div>
          </div>
        </div>
      </div>

      <div class="fem-card" style="margin-bottom: 28px;">
        <div class="fem-card-header">
          <div>
            <h3 class="fem-card-title">Jadwal Permintaan Konsultasi Terbaru</h3>
            <p class="fem-card-subtitle">Pasien yang telah melakukan booking melalui alur Tes KB</p>
          </div>
          <button class="btn btn-outline btn-sm" onclick="app.navigateTo('admin-konsultasi')">Kelola Semua</button>
        </div>

        <div class="table-responsive">
          <table class="fem-table">
            <thead>
              <tr>
                <th>ID Jadwal</th>
                <th>Nama Pasien</th>
                <th>Dokter / Bidan</th>
                <th>Tanggal & Waktu</th>
                <th>Layanan</th>
                <th>Status</th>
                <th>Aksi Cepat</th>
              </tr>
            </thead>
            <tbody>
              ${schedules.slice(0, 5).map(s => `
                <tr>
                  <td><strong>${s.id}</strong></td>
                  <td>${s.userName || 'Siti Rahma'}</td>
                  <td>${s.doctorName}</td>
                  <td>${s.date} <br><small style="color: var(--text-light);">${s.time}</small></td>
                  <td>${s.type}</td>
                  <td>
                    <span class="badge ${s.status === 'Dikonfirmasi' ? 'badge-success' : (s.status === 'Selesai' ? 'badge-info' : 'badge-warning')}">
                      ${s.status}
                    </span>
                  </td>
                  <td>
                    <div class="table-action-btns">
                      ${s.status !== 'Dikonfirmasi' ? `
                        <button class="btn btn-primary btn-sm" onclick="app.updateScheduleStatus('${s.id}', 'Dikonfirmasi')">Konfirmasi</button>
                      ` : `
                        <button class="btn btn-outline btn-sm" onclick="app.updateScheduleStatus('${s.id}', 'Selesai')">Selesai</button>
                      `}
                    </div>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>
    `;
  }

  // ==========================================================
  // VIEW ADMIN 2: KNOWLEDGE BASE SISTEM PAKAR
  // ==========================================================
  renderAdminRules() {
    const container = document.getElementById('view-admin-rules');
    if (!container) return;

    const rules = this.store.getRules();
    const methods = this.store.getMethods();

    container.innerHTML = `
      <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
        <div>
          <h2 style="font-size: 20px; font-weight: 800; color: var(--text-main);">Knowledge Base Sistem Pakar (Rule-Based Engine)</h2>
          <p style="font-size: 13px; color: var(--text-muted);">Kelola kondisi IF-THEN yang digunakan algoritma untuk merekomendasikan metode KB kepada pasien.</p>
        </div>
        <button class="btn btn-primary" onclick="app.openAddRuleModal()">
          + Tambah Rule Baru
        </button>
      </div>

      <div style="display: flex; flex-direction: column; gap: 16px;">
        ${rules.map(r => {
          const recMethod = methods.find(m => m.id === r.recommendedMethodId) || { name: r.recommendedMethodId };
          const cond = r.conditions || {};

          return `
            <div class="fem-card" style="border-left: 4px solid ${r.active ? 'var(--primary)' : 'var(--border-medium)'};">
              <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 12px;">
                <div>
                  <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                    <span class="badge ${r.active ? 'badge-success' : 'badge-danger'}">${r.active ? 'Aktif Digunakan' : 'Non-Aktif'}</span>
                    <span class="badge badge-secondary">${r.id}</span>
                    <span class="badge badge-primary">Prioritas: ${r.priority || 5}</span>
                  </div>
                  <h3 style="font-size: 16px; font-weight: 800; color: var(--text-main);">${r.name}</h3>
                </div>
                <div class="table-action-btns">
                  <button class="btn-icon" title="Toggle Aktif/Nonaktif" onclick="app.toggleRuleActive('${r.id}')">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  </button>
                  <button class="btn-icon delete" title="Hapus Rule" onclick="app.deleteRule('${r.id}')">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                  </button>
                </div>
              </div>

              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; background: var(--bg-card-subtle); padding: 14px 18px; border-radius: var(--radius-md); border: 1px solid var(--border-light); margin-bottom: 12px;">
                <div>
                  <strong style="font-size: 12px; color: var(--primary); text-transform: uppercase;">IF (Kondisi / Kriteria Pengguna):</strong>
                  <ul style="font-size: 13px; color: var(--text-main); padding-left: 18px; margin-top: 4px; display: flex; flex-direction: column; gap: 2px;">
                    <li>Menyusui: <strong>${cond.breastfeeding || 'any'}</strong></li>
                    <li>Durasi KB: <strong>${cond.duration || 'any'}</strong></li>
                    <li>Rutinitas: <strong>${cond.convenience || 'any'}</strong></li>
                    <li>Kondisi Medis: <strong>${cond.medicalIssue || 'none'}</strong></li>
                  </ul>
                </div>
                <div>
                  <strong style="font-size: 12px; color: #065F46; text-transform: uppercase;">THEN (Rekomendasi Metode):</strong>
                  <div style="margin-top: 4px;">
                    <div style="font-size: 15px; font-weight: 800; color: var(--primary);">${recMethod.name}</div>
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">Tingkat Kecocokan: <strong>${r.compatibilityScore || 95}%</strong></div>
                  </div>
                </div>
              </div>

              <div style="font-size: 13px; color: var(--text-muted); line-height: 1.4;">
                <strong>Rasional Medis:</strong> ${r.rationale}
              </div>
            </div>
          `;
        }).join('')}
      </div>
    `;
  }

  openAddRuleModal() {
    const methods = this.store.getMethods();
    const modalTitle = document.getElementById('globalModalTitle');
    const modalBody = document.getElementById('globalModalBody');
    const modalFooter = document.getElementById('globalModalFooter');
    const modalOverlay = document.getElementById('globalModalOverlay');

    modalTitle.textContent = "Tambah Rule Pengetahuan Sistem Pakar Baru";

    modalBody.innerHTML = `
      <form id="newRuleForm" onsubmit="event.preventDefault(); app.saveNewRule();">
        <div class="form-group">
          <label class="form-label">Nama / Judul Rule *</label>
          <input type="text" class="form-input" id="ruleName" placeholder="Contoh: Wanita Pelupa + Ingin Jangka Panjang" required>
        </div>

        <div style="background: var(--bg-card-subtle); padding: 16px; border-radius: var(--radius-md); border: 1px solid var(--border-light); margin-bottom: 16px;">
          <h4 style="font-size: 13px; font-weight: 700; color: var(--primary); margin-bottom: 12px;">KONDISI IF (KRITERIA PASIEN)</h4>
          
          <div class="booking-form-grid">
            <div class="form-group">
              <label class="form-label">Status Menyusui</label>
              <select class="form-select" id="ruleCondBreastfeeding">
                <option value="any">Bebas / Berlaku Semua</option>
                <option value="yes">Ya (Sedang Menyusui)</option>
                <option value="no">Tidak Menyusui</option>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Target Durasi</label>
              <select class="form-select" id="ruleCondDuration">
                <option value="any">Bebas / Berlaku Semua</option>
                <option value="long">Jangka Panjang (3-10 Th)</option>
                <option value="medium">Jangka Menengah (3 Bln)</option>
                <option value="short">Jangka Pendek (<1 Th)</option>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Gaya Hidup / Rutinitas</label>
              <select class="form-select" id="ruleCondConvenience">
                <option value="any">Bebas / Berlaku Semua</option>
                <option value="set_and_forget">Ingin Praktis / Bebas Repot</option>
                <option value="daily_pill">Disiplin Harian (Pil)</option>
                <option value="barrier_pref">Saat Berhubungan (Barier)</option>
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Kondisi Medis Pasien</label>
              <select class="form-select" id="ruleCondMedical">
                <option value="none">Normal / Tanpa Keluhan</option>
                <option value="hypertension">Hipertensi (Tekanan Darah Tinggi)</option>
                <option value="heavy_pain">Nyeri Haid Berat (Dismenore)</option>
              </select>
            </div>
          </div>
        </div>

        <div style="background: #ECFDF5; padding: 16px; border-radius: var(--radius-md); border: 1px solid var(--success-border); margin-bottom: 16px;">
          <h4 style="font-size: 13px; font-weight: 700; color: #065F46; margin-bottom: 12px;">OUTPUT THEN (METODE REKOMENDASI)</h4>
          
          <div class="booking-form-grid">
            <div class="form-group">
              <label class="form-label">Rekomendasi Utama Metode KB *</label>
              <select class="form-select" id="ruleTargetMethod" required>
                ${methods.map(m => `<option value="${m.id}">${m.name} (${m.category})</option>`).join('')}
              </select>
            </div>

            <div class="form-group">
              <label class="form-label">Persentase Kecocokan (%)</label>
              <input type="number" class="form-input" id="ruleScore" min="80" max="100" value="95">
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Rasional Medis / Alasan Mengapa Cocok *</label>
          <textarea class="form-textarea" id="ruleRationale" rows="2" placeholder="Jelaskan alasan ilmiah mengapa metode ini direkomendasikan berdasarkan kombinasi kondisi di atas." required></textarea>
        </div>
      </form>
    `;

    modalFooter.innerHTML = `
      <button class="btn btn-outline" onclick="app.closeModal()">Batal</button>
      <button class="btn btn-primary" onclick="app.saveNewRule()">Simpan Rule ke Knowledge Base</button>
    `;

    modalOverlay.classList.add('active');
  }

  saveNewRule() {
    const name = document.getElementById('ruleName')?.value;
    const targetMethod = document.getElementById('ruleTargetMethod')?.value;
    const rationale = document.getElementById('ruleRationale')?.value;
    const score = parseInt(document.getElementById('ruleScore')?.value || '95', 10);

    const breastfeeding = document.getElementById('ruleCondBreastfeeding')?.value;
    const duration = document.getElementById('ruleCondDuration')?.value;
    const convenience = document.getElementById('ruleCondConvenience')?.value;
    const medicalIssue = document.getElementById('ruleCondMedical')?.value;

    if (!name || !targetMethod || !rationale) {
      this.showToast("Mohon lengkapi seluruh field yang bertanda bintang.", "error");
      return;
    }

    this.store.addRule({
      name,
      recommendedMethodId: targetMethod,
      compatibilityScore: score,
      rationale,
      conditions: {
        breastfeeding,
        duration,
        convenience,
        medicalIssue
      }
    });

    this.closeModal();
    this.showToast("Rule baru berhasil ditambahkan ke Knowledge Base!", "success");
    this.renderAdminRules();
  }

  toggleRuleActive(ruleId) {
    const newState = this.store.toggleRuleActive(ruleId);
    this.showToast(`Rule ${ruleId} kini ${newState ? 'diaktifkan' : 'dinonaktifkan'}.`, "info");
    this.renderAdminRules();
  }

  deleteRule(ruleId) {
    if (confirm(`Apakah Anda yakin ingin menghapus rule ${ruleId}?`)) {
      this.store.deleteRule(ruleId);
      this.showToast(`Rule ${ruleId} telah dihapus.`, "info");
      this.renderAdminRules();
    }
  }

  // ==========================================================
  // VIEW ADMIN 3: METODE KB CRUD
  // ==========================================================
  renderAdminMethods() {
    const container = document.getElementById('view-admin-metode');
    if (!container) return;

    const methods = this.store.getMethods();

    container.innerHTML = `
      <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
        <div>
          <h2 style="font-size: 20px; font-weight: 800; color: var(--text-main);">Kelola Master Metode Kontrasepsi</h2>
          <p style="font-size: 13px; color: var(--text-muted);">Daftar metode yang ditampilkan pada ensiklopedia dan rekomendasi pakar</p>
        </div>
        <button class="btn btn-primary" onclick="app.openAddMethodModal()">
          + Tambah Metode KB Baru
        </button>
      </div>

      <div class="table-responsive fem-card">
        <table class="fem-table">
          <thead>
            <tr>
              <th>Nama Metode</th>
              <th>Kategori</th>
              <th>Durasi</th>
              <th>Efektivitas</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            ${methods.map(m => `
              <tr>
                <td><strong>${m.name}</strong></td>
                <td><span class="badge badge-primary">${m.category}</span></td>
                <td>${m.duration}</td>
                <td><strong style="color: var(--success);">${m.effectiveness}</strong></td>
                <td>
                  <div class="table-action-btns">
                    <button class="btn-icon" title="Lihat Detail" onclick="app.openMethodDetailModal('${m.id}')">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    </button>
                    <button class="btn-icon delete" title="Hapus" onclick="app.deleteMethod('${m.id}')">
                      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                    </button>
                  </div>
                </td>
              </tr>
            `).join('')}
          </tbody>
        </table>
      </div>
    `;
  }

  openAddMethodModal() {
    const modalTitle = document.getElementById('globalModalTitle');
    const modalBody = document.getElementById('globalModalBody');
    const modalFooter = document.getElementById('globalModalFooter');
    const modalOverlay = document.getElementById('globalModalOverlay');

    modalTitle.textContent = "Tambah Metode Kontrasepsi Baru";

    modalBody.innerHTML = `
      <form id="newMethodForm" onsubmit="event.preventDefault(); app.saveNewMethod();">
        <div class="booking-form-grid">
          <div class="form-group">
            <label class="form-label">Nama Metode *</label>
            <input type="text" class="form-input" id="methodName" placeholder="Contoh: Cincin Vagina (Vaginal Ring)" required>
          </div>
          <div class="form-group">
            <label class="form-label">Kategori *</label>
            <select class="form-select" id="methodCategory" required>
              <option value="Hormonal (Kombinasi)">Hormonal (Kombinasi)</option>
              <option value="Hormonal (Progestin)">Hormonal (Progestin)</option>
              <option value="Non-Hormonal">Non-Hormonal</option>
              <option value="Metode Barier">Metode Barier</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Tipe Durasi *</label>
            <input type="text" class="form-input" id="methodType" placeholder="Contoh: Bulanan / Jangka Pendek" required>
          </div>
          <div class="form-group">
            <label class="form-label">Efektivitas *</label>
            <input type="text" class="form-input" id="methodEffectiveness" placeholder="Contoh: 98% - 99%" required>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Deskripsi Singkat *</label>
          <input type="text" class="form-input" id="methodShortDesc" placeholder="Deskripsi ringkas untuk kartu" required>
        </div>

        <div class="form-group">
          <label class="form-label">Cara Kerja Medis *</label>
          <textarea class="form-textarea" id="methodHowItWorks" rows="2" placeholder="Bagaimana metode ini mencegah kehamilan secara biologis?" required></textarea>
        </div>

        <div class="form-group">
          <label class="form-label">Efek Samping Umum *</label>
          <input type="text" class="form-input" id="methodSideEffects" placeholder="Flek ringan, perubahan pola menstruasi, dsb." required>
        </div>
      </form>
    `;

    modalFooter.innerHTML = `
      <button class="btn btn-outline" onclick="app.closeModal()">Batal</button>
      <button class="btn btn-primary" onclick="app.saveNewMethod()">Simpan Metode</button>
    `;

    modalOverlay.classList.add('active');
  }

  saveNewMethod() {
    const name = document.getElementById('methodName')?.value;
    const category = document.getElementById('methodCategory')?.value;
    const type = document.getElementById('methodType')?.value;
    const effectiveness = document.getElementById('methodEffectiveness')?.value;
    const shortDesc = document.getElementById('methodShortDesc')?.value;
    const howItWorks = document.getElementById('methodHowItWorks')?.value;
    const sideEffects = document.getElementById('methodSideEffects')?.value;

    if (!name || !shortDesc) {
      this.showToast("Mohon lengkapi nama dan deskripsi metode.", "error");
      return;
    }

    this.store.addMethod({
      name,
      category,
      type,
      duration: type,
      effectiveness,
      shortDesc,
      howItWorks,
      sideEffects,
      pros: ["Tersedia dan teruji secara klinis"],
      cautions: "Konsultasikan selalu dengan dokter Anda.",
      idealFor: "Sesuai petunjuk klinis."
    });

    this.closeModal();
    this.showToast(`Metode ${name} berhasil ditambahkan!`, "success");
    this.renderAdminMethods();
  }

  deleteMethod(id) {
    if (confirm("Apakah Anda yakin ingin menghapus metode ini?")) {
      this.store.deleteMethod(id);
      this.showToast("Metode telah dihapus.", "info");
      this.renderAdminMethods();
    }
  }

  // ==========================================================
  // VIEW ADMIN 4: KONSULTASI ADMIN CRUD
  // ==========================================================
  renderAdminConsultations() {
    const container = document.getElementById('view-admin-konsultasi');
    if (!container) return;

    const schedules = this.store.getSchedules();

    container.innerHTML = `
      <div style="margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: 800; color: var(--text-main);">Kelola Antrean & Data Konsultasi Masuk</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Ubah status konfirmasi, batalkan, atau tandai konsultasi selesai.</p>
      </div>

      <div class="fem-card">
        <div class="table-responsive">
          <table class="fem-table">
            <thead>
              <tr>
                <th>ID Jadwal</th>
                <th>Nama Pasien</th>
                <th>Nakes Terpilih</th>
                <th>Tanggal & Waktu</th>
                <th>Topik / Keluhan</th>
                <th>Status</th>
                <th>Tindakan Status</th>
              </tr>
            </thead>
            <tbody>
              ${schedules.map(s => `
                <tr>
                  <td><strong>${s.id}</strong></td>
                  <td>${s.userName || 'Siti Rahma'}</td>
                  <td>${s.doctorName}</td>
                  <td>${s.date} <br><small style="color: var(--text-light);">${s.time}</small></td>
                  <td>
                    <strong>${s.title}</strong>
                    <div style="font-size: 12px; color: var(--text-muted);">${s.notes || '-'}</div>
                  </td>
                  <td>
                    <span class="badge ${s.status === 'Dikonfirmasi' ? 'badge-success' : (s.status === 'Selesai' ? 'badge-info' : 'badge-warning')}">
                      ${s.status}
                    </span>
                  </td>
                  <td>
                    <div class="table-action-btns">
                      <select class="form-select" style="padding: 4px 8px; font-size: 12px;" onchange="app.updateScheduleStatus('${s.id}', this.value)">
                        <option value="Menunggu Konfirmasi" ${s.status === 'Menunggu Konfirmasi' ? 'selected' : ''}>Menunggu</option>
                        <option value="Dikonfirmasi" ${s.status === 'Dikonfirmasi' ? 'selected' : ''}>Konfirmasi</option>
                        <option value="Selesai" ${s.status === 'Selesai' ? 'selected' : ''}>Selesai</option>
                        <option value="Dibatalkan" ${s.status === 'Dibatalkan' ? 'selected' : ''}>Batal</option>
                      </select>
                    </div>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>
    `;
  }

  updateScheduleStatus(id, newStatus) {
    this.store.updateScheduleStatus(id, newStatus);
    this.showToast(`Status jadwal #${id} berhasil diubah ke "${newStatus}".`, "success");
    if (this.currentView === 'admin-konsultasi' || this.currentView === 'admin-jadwal') {
      this.renderAdminConsultations();
    } else if (this.currentView === 'admin-dashboard') {
      this.renderAdminDashboard();
    }
  }

  renderAdminSchedules() {
    this.renderAdminConsultations();
  }

  renderAdminQuiz() {
    const container = document.getElementById('view-admin-quiz');
    if (!container) return;

    const quiz = this.store.getQuizQuestions();

    container.innerHTML = `
      <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
        <div>
          <h2 style="font-size: 20px; font-weight: 800; color: var(--text-main);">Bank Soal & Kuis Edukasi KB (${quiz.length} Soal)</h2>
          <p style="font-size: 13px; color: var(--text-muted);">Kelola pertanyaan pilihan ganda, kunci jawaban, dan pembahasan medis.</p>
        </div>
        <button class="btn btn-primary" onclick="app.openAddQuizModal()">+ Tambah Soal Baru</button>
      </div>

      <div style="display: flex; flex-direction: column; gap: 16px;">
        ${quiz.map((q, idx) => `
          <div class="fem-card">
            <div style="display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 8px;">
              <div>
                <span class="badge badge-primary">Soal #${idx + 1}</span>
                <span class="badge badge-secondary">${q.category}</span>
                <h4 style="font-size: 15px; font-weight: 800; color: var(--text-main); margin-top: 6px;">${q.question}</h4>
              </div>
              <button class="btn-icon delete" title="Hapus Soal" onclick="app.deleteQuiz(${q.id})">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
              </button>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 12px;">
              ${q.options.map((opt, optIdx) => `
                <div style="padding: 8px 12px; border-radius: var(--radius-sm); font-size: 13px; ${optIdx === q.correctIndex ? 'background: var(--success-bg); color: #065F46; font-weight: 700; border: 1px solid var(--success-border);' : 'background: var(--bg-card-subtle);'}">
                  ${String.fromCharCode(65 + optIdx)}. ${opt} ${optIdx === q.correctIndex ? '✓ (Kunci)' : ''}
                </div>
              `).join('')}
            </div>

            <div style="font-size: 12.5px; color: var(--text-muted); background: #FFF9FB; padding: 10px 14px; border-radius: var(--radius-sm);">
              <strong>Pembahasan Ilmiah:</strong> ${q.explanation}
            </div>
          </div>
        `).join('')}
      </div>
    `;
  }

  openAddQuizModal() {
    const modalTitle = document.getElementById('globalModalTitle');
    const modalBody = document.getElementById('globalModalBody');
    const modalFooter = document.getElementById('globalModalFooter');
    const modalOverlay = document.getElementById('globalModalOverlay');

    modalTitle.textContent = "Tambah Pertanyaan Kuis Baru";

    modalBody.innerHTML = `
      <form id="newQuizForm" onsubmit="event.preventDefault(); app.saveNewQuiz();">
        <div class="form-group">
          <label class="form-label">Kategori Soal *</label>
          <input type="text" class="form-input" id="quizCat" value="Edukasi & Manfaat KB" required>
        </div>
        <div class="form-group">
          <label class="form-label">Pertanyaan *</label>
          <textarea class="form-textarea" id="quizText" rows="2" placeholder="Tuliskan pertanyaan di sini..." required></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Opsi Jawaban A *</label>
          <input type="text" class="form-input" id="quizOpt0" required>
        </div>
        <div class="form-group">
          <label class="form-label">Opsi Jawaban B *</label>
          <input type="text" class="form-input" id="quizOpt1" required>
        </div>
        <div class="form-group">
          <label class="form-label">Opsi Jawaban C *</label>
          <input type="text" class="form-input" id="quizOpt2" required>
        </div>
        <div class="form-group">
          <label class="form-label">Opsi Jawaban D *</label>
          <input type="text" class="form-input" id="quizOpt3" required>
        </div>
        <div class="form-group">
          <label class="form-label">Kunci Jawaban yang Benar *</label>
          <select class="form-select" id="quizCorrect">
            <option value="0">Opsi A</option>
            <option value="1">Opsi B</option>
            <option value="2">Opsi C</option>
            <option value="3">Opsi D</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Pembahasan & Penjelasan Ilmiah *</label>
          <textarea class="form-textarea" id="quizExp" rows="2" placeholder="Penjelasan medis..." required></textarea>
        </div>
      </form>
    `;

    modalFooter.innerHTML = `
      <button class="btn btn-outline" onclick="app.closeModal()">Batal</button>
      <button class="btn btn-primary" onclick="app.saveNewQuiz()">Simpan Soal</button>
    `;

    modalOverlay.classList.add('active');
  }

  saveNewQuiz() {
    const category = document.getElementById('quizCat')?.value;
    const question = document.getElementById('quizText')?.value;
    const opt0 = document.getElementById('quizOpt0')?.value;
    const opt1 = document.getElementById('quizOpt1')?.value;
    const opt2 = document.getElementById('quizOpt2')?.value;
    const opt3 = document.getElementById('quizOpt3')?.value;
    const correctIndex = parseInt(document.getElementById('quizCorrect')?.value || '0', 10);
    const explanation = document.getElementById('quizExp')?.value;

    if (!question || !opt0 || !opt1) {
      this.showToast("Mohon lengkapi pertanyaan dan pilihan jawaban.", "error");
      return;
    }

    this.store.addQuizQuestion({
      category,
      question,
      options: [opt0, opt1, opt2 || '-', opt3 || '-'],
      correctIndex,
      explanation
    });

    this.closeModal();
    this.showToast("Soal kuis baru berhasil ditambahkan!", "success");
    this.renderAdminQuiz();
  }

  deleteQuiz(id) {
    if (confirm("Hapus soal kuis ini?")) {
      this.store.deleteQuizQuestion(id);
      this.showToast("Soal kuis telah dihapus.", "info");
      this.renderAdminQuiz();
    }
  }

  renderAdminUsers() {
    const container = document.getElementById('view-admin-pengguna');
    if (!container) return;

    const users = this.store.getUsers();

    container.innerHTML = `
      <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
        <div>
          <h2 style="font-size: 20px; font-weight: 800; color: var(--text-main);">Data Pengguna Aplikasi FemCare</h2>
          <p style="font-size: 13px; color: var(--text-muted);">Daftar pasien dan tenaga kesehatan terdaftar</p>
        </div>
      </div>

      <div class="fem-card">
        <div class="table-responsive">
          <table class="fem-table">
            <thead>
              <tr>
                <th>Pengguna</th>
                <th>Email & Kontak</th>
                <th>Role</th>
                <th>Status KB</th>
                <th>Aktivitas Terakhir</th>
              </tr>
            </thead>
            <tbody>
              ${users.map(u => `
                <tr>
                  <td>
                    <div style="display: flex; align-items: center; gap: 12px;">
                      <div class="avatar-circle">
                        <img src="${u.avatar}" alt="${u.name}">
                      </div>
                      <div>
                        <strong>${u.name}</strong>
                        <div style="font-size: 12px; color: var(--text-light);">${u.age ? u.age + ' Tahun' : ''}</div>
                      </div>
                    </div>
                  </td>
                  <td>${u.email} <br><small style="color: var(--text-light);">${u.phone || '-'}</small></td>
                  <td>
                    <span class="role-badge ${u.role}">${u.role}</span>
                  </td>
                  <td>${u.currentMethod || (u.role === 'admin' ? 'Nakes' : 'Belum KB')}</td>
                  <td>${u.lastActive || 'Baru aktif'}</td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>
    `;
  }

  renderAdminHistory() {
    const container = document.getElementById('view-admin-riwayat');
    if (!container) return;

    const logs = this.store.getActivityLogs();

    container.innerHTML = `
      <div style="margin-bottom: 24px;">
        <h2 style="font-size: 20px; font-weight: 800; color: var(--text-main);">Log Audit & Aktivitas Keseluruhan Sistem</h2>
        <p style="font-size: 13px; color: var(--text-muted);">Riwayat jejak seluruh tindakan tes KB, booking, dan perubahan administrasi.</p>
      </div>

      <div class="fem-card">
        <div class="table-responsive">
          <table class="fem-table">
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Tipe</th>
                <th>Judul Aktivitas</th>
                <th>Detail Catatan</th>
              </tr>
            </thead>
            <tbody>
              ${logs.map(log => `
                <tr>
                  <td style="white-space: nowrap; font-size: 12px; color: var(--text-light);">${log.timestamp}</td>
                  <td><span class="badge badge-${log.badgeColor || 'primary'}">${log.badge || 'Log'}</span></td>
                  <td><strong>${log.title}</strong></td>
                  <td style="font-size: 13px; color: var(--text-muted);">${log.detail}</td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>
    `;
  }

  resetDataConfirm() {
    if (confirm("Kembalikan seluruh data ke data dummy awal? Semua data tes, jadwal baru, dan perubahan akan direset ke kondisi demo pertama.")) {
      this.store.resetToDefaults();
      this.showToast("Data berhasil direset ke kondisi awal demo bawaan.", "success");
      location.reload();
    }
  }
}

// Global initialization
if (typeof window !== 'undefined') {
  window.FEMCARE_INITIAL_DATA = FEMCARE_INITIAL_DATA;
  window.femCareStore = new FemCareStore();
  window.femCareExpertEngine = new FemCareExpertEngine(window.femCareStore);
  window.FemCareApp = FemCareApp;

  document.addEventListener('DOMContentLoaded', () => {
    // Jika terdapat view-dashboard atau femcareAppContainer, jalankan FemCareApp
    if (document.getElementById('view-dashboard') || document.getElementById('sidebarNavList')) {
      window.app = new FemCareApp();
    }
  });
}
