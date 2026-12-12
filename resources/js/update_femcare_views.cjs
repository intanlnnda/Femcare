const fs = require('fs');
const path = require('path');

const filePath = path.join(__dirname, 'femcare.js');
let code = fs.readFileSync(filePath, 'utf8');

// 1. New renderUserDashboard
const newRenderUserDashboard = `  renderUserDashboard() {
    const container = document.getElementById('view-dashboard');
    if (!container) return;

    const user = this.store.getCurrentUser();

    container.innerHTML = \`
      <div class="max-w-5xl mx-auto space-y-6">
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-slate-800 tracking-tight">
            Halo, \${user.name || 'lyngling'} 👋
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
              <img src="/images/auth-woman-hero.jpg" alt="FemCare Ilustrasi" class="max-h-36 sm:max-h-44 object-contain drop-shadow-sm pointer-events-none relative z-10">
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
    \`;
  }`;

// Replace renderUserDashboard regex
code = code.replace(/renderUserDashboard\(\)\s*\{[\s\S]*?\n  \}\n\n  \/\/ ==========================================================\n  \/\/ VIEW 2: FITUR UTAMA - TES KB APA YANG COCOK/,
`${newRenderUserDashboard}

  // ==========================================================
  // VIEW 2: FITUR UTAMA - TES KB APA YANG COCOK`);

// 2. New renderTestWizard & renderTestResult
const newTestWizard = `  renderTestWizard() {
    const container = document.getElementById('view-tes-kb');
    if (!container) return;

    const currentStep = this.testState.step;
    const totalSteps = 5;

    if (currentStep >= totalSteps) {
      this.renderTestResult(container);
      return;
    }

    const stepTitles = [
      {
        q: "1. Apa tujuan utama kamu menggunakan KB?",
        sub: "Pilih jawaban yang paling sesuai dengan kebutuhanmu.",
        options: ["Menunda kehamilan", "Mengatur jarak kehamilan", "Menghentikan kehamilan sama sekali", "Lainnya"]
      },
      {
        q: "2. Berapa lama kamu ingin menunda kehamilan?",
        sub: "Pilih durasi yang sesuai dengan rencana dan kebutuhanmu.",
        options: ["Jangka panjang (3 tahun atau lebih)", "Jangka menengah (1-2 tahun)", "Jangka pendek (kurang dari 1 tahun)", "Belum yakin dengan rencana saya"],
        note: "✓ Pilihan tersimpan untuk langkah ini. Kamu dapat mengubahnya sebelum melihat hasil."
      },
      {
        q: "3. Bagaimana preferensimu dalam penggunaan KB?",
        sub: "Pikirkan rutinitasmu dan seberapa sering kamu ingin mengingat penggunaan KB.",
        options: ["Tidak ingin mengingat penggunaan setiap hari", "Nyaman menggunakan KB setiap hari", "Nyaman datang kembali secara berkala", "Ingin menggunakan hanya saat diperlukan"],
        note: "Tidak ada jawaban benar atau salah. Pilih yang paling nyaman untukmu."
      },
      {
        q: "4. Apa preferensimu tentang metode hormonal?",
        sub: "Beberapa metode mengandung hormon, sementara metode lain tidak.",
        options: ["Terbuka untuk metode hormonal", "Lebih memilih metode non-hormonal", "Belum tahu, ingin mempelajari keduanya", "Memilih tidak menjawab"],
        note: "Preferensi bukan penilaian kelayakan medis. Dokter atau bidan akan membantu menilai pilihan yang aman."
      },
      {
        q: "5. Adakah kondisi kesehatan yang perlu dibahas?",
        sub: "Opsional. Pilih semua yang relevan atau pilih tidak menjawab.",
        isStep5: true
      }
    ];

    const currentQ = stepTitles[currentStep];
    const progressWidth = ((currentStep + 1) / totalSteps) * 100;
    const currentVal = this.testState.answers['step_' + currentStep] || (currentQ.options ? currentQ.options[0] : 'none');

    container.innerHTML = \`
      <div class="max-w-3xl mx-auto space-y-4">
        <div class="flex items-center justify-between">
          <button onclick="app.navigateTo('dashboard')" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-[#de5187] transition cursor-pointer">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
            <span class="text-sm">Smart KB – Tes Kecocokan</span>
          </button>
          <span class="text-xs text-slate-400 font-semibold">Langkah \${currentStep + 1} dari \${totalSteps}</span>
        </div>

        <div class="w-full h-1 bg-slate-100 rounded-full overflow-hidden">
          <div class="h-full bg-[#de5187] transition-all duration-300 rounded-full" style="width: \${progressWidth}%;"></div>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-2xs space-y-5">
          <div>
            <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-snug">\${currentQ.q}</h2>
            <p class="text-xs text-slate-400 mt-1">\${currentQ.sub}</p>
          </div>

          \${currentQ.isStep5 ? \`
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
              <label class="flex items-start gap-2.5 p-3.5 rounded-2xl border border-slate-200 hover:border-slate-300 transition cursor-pointer select-none">
                <input type="checkbox" class="w-4 h-4 mt-0.5 rounded text-[#de5187] accent-[#de5187]">
                <span class="text-xs text-slate-700">Sedang hamil, baru melahirkan, atau menyusui</span>
              </label>
              <label class="flex items-start gap-2.5 p-3.5 rounded-2xl border border-slate-200 hover:border-slate-300 transition cursor-pointer select-none">
                <input type="checkbox" class="w-4 h-4 mt-0.5 rounded text-[#de5187] accent-[#de5187]">
                <span class="text-xs text-slate-700">Riwayat bekuan darah atau penyakit jantung</span>
              </label>
              <label class="flex items-start gap-2.5 p-3.5 rounded-2xl border border-slate-200 hover:border-slate-300 transition cursor-pointer select-none">
                <input type="checkbox" class="w-4 h-4 mt-0.5 rounded text-[#de5187] accent-[#de5187]">
                <span class="text-xs text-slate-700">Migrain dengan aura atau tekanan darah tinggi</span>
              </label>
              <label class="flex items-start gap-2.5 p-3.5 rounded-2xl border border-slate-200 hover:border-slate-300 transition cursor-pointer select-none">
                <input type="checkbox" class="w-4 h-4 mt-0.5 rounded text-[#de5187] accent-[#de5187]">
                <span class="text-xs text-slate-700">Kondisi lain, obat rutin, atau alergi</span>
              </label>
            </div>
            <p class="text-[11px] text-slate-400">Daftar ini bukan skrining lengkap. Informasi lebih rinci dapat dibahas langsung saat konsultasi.</p>
            <div class="space-y-2 pt-1">
              <label class="relative flex items-center justify-between p-3.5 rounded-2xl border border-slate-200/90 hover:border-[#de5187]/60 cursor-pointer transition select-none bg-[#fdedf3]/40 border-[#de5187]">
                <div class="flex items-center gap-3">
                  <input type="radio" checked class="w-4 h-4 text-[#de5187] accent-[#de5187]">
                  <span class="text-xs font-semibold text-slate-700">Tidak ada kondisi khusus yang saya ketahui</span>
                </div>
              </label>
              <label class="relative flex items-center justify-between p-3.5 rounded-2xl border border-slate-200/90 hover:border-[#de5187]/60 cursor-pointer transition select-none">
                <div class="flex items-center gap-3">
                  <input type="radio" class="w-4 h-4 text-[#de5187] accent-[#de5187]">
                  <span class="text-xs font-semibold text-slate-700">Memilih tidak menjawab / belum tahu</span>
                </div>
              </label>
            </div>
            <div class="p-3.5 rounded-2xl bg-[#fdedf3] border border-rose-100 flex items-start gap-2.5 text-xs text-[#de5187]">
              <span class="text-sm">ℹ️</span>
              <p class="text-[11.5px] leading-relaxed">Informasi ini untuk edukasi, bukan diagnosis. Pilihan metode dan kelayakan medis perlu dinilai bersama dokter atau bidan.</p>
            </div>
            <p class="text-[10.5px] text-slate-400">Hasil merangkum preferensimu, bukan probabilitas kecocokan medis yang tervalidasi.</p>
          \` : \`
            <div class="space-y-2.5">
              \${currentQ.options.map(opt => \`
                <label onclick="app.selectSmartKbOption(\${currentStep}, '\${opt}')" class="relative flex items-center justify-between p-4 rounded-2xl border \${currentVal === opt ? 'border-[#de5187] bg-[#fdedf3]/40' : 'border-slate-200/90'} hover:border-[#de5187]/60 cursor-pointer transition select-none">
                  <div class="flex items-center gap-3">
                    <input type="radio" name="opt_\${currentStep}" \${currentVal === opt ? 'checked' : ''} class="w-4 h-4 text-[#de5187] accent-[#de5187]">
                    <span class="text-xs font-semibold text-slate-700">\${opt}</span>
                  </div>
                </label>
              \`).join('')}
            </div>
            \${currentQ.note ? \`<p class="text-[11px] text-slate-400 pt-1">\${currentQ.note}</p>\` : ''}
          \`}

          <div class="flex items-center gap-3 pt-6 border-t border-slate-100">
            <button onclick="app.prevTestStep()" \${currentStep === 0 ? 'disabled class="opacity-50 cursor-not-allowed flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600"' : 'class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer"'}>
              Kembali
            </button>
            <button onclick="app.nextTestStep()" class="flex-1 py-2.5 px-4 rounded-xl bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold transition shadow-xs cursor-pointer">
              \${currentStep === 4 ? 'Lihat Hasil' : 'Lanjut'}
            </button>
          </div>
        </div>
      </div>
    \`;
  }

  selectSmartKbOption(step, val) {
    this.testState.answers['step_' + step] = val;
    this.renderTestWizard();
  }

  nextTestStep() {
    this.testState.step++;
    this.renderTestWizard();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  prevTestStep() {
    if (this.testState.step > 0) {
      this.testState.step--;
      this.renderTestWizard();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }
  }

  renderTestResult(container) {
    container.innerHTML = \`
      <div class="max-w-4xl mx-auto space-y-5">
        <div>
          <button onclick="app.startTestWizard()" class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 hover:text-[#de5187] transition cursor-pointer mb-1">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
            <span class="text-sm font-bold">Hasil Tes Kecocokan KB</span>
          </button>
          <p class="text-xs text-slate-400">
            Berdasarkan jawaban kamu, berikut beberapa metode KB yang paling sesuai.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
          <div class="md:col-span-8 space-y-3">
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs flex items-center justify-between gap-4 hover:border-[#de5187]/40 transition">
              <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-full bg-[#fceded] text-[#de5187] flex items-center justify-center shrink-0">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-.6-.6c-1-1-1-2.5 0-3.4L15 5"/><path d="m9 11 4 4"/><path d="m5 19-3 3"/><path d="m14 4 6 6"/></svg>
                </div>
                <div>
                  <h3 class="text-sm font-bold text-slate-800">Implan</h3>
                  <p class="text-xs text-slate-400 mt-0.5">Kecocokan 90%</p>
                </div>
              </div>
              <span class="px-3 py-1 rounded-full bg-[#de5187] text-white text-[10.5px] font-bold shadow-2xs">Paling sesuai</span>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs flex items-center justify-between gap-4 hover:border-[#de5187]/40 transition">
              <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-full bg-[#fceded] text-[#de5187] flex items-center justify-center shrink-0">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="5" r="3"/><line x1="12" y1="8" x2="12" y2="21"/><path d="M5 12h14"/></svg>
                </div>
                <div>
                  <h3 class="text-sm font-bold text-slate-800">IUD (Spiral)</h3>
                  <p class="text-xs text-slate-400 mt-0.5">Kecocokan 80%</p>
                </div>
              </div>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs flex items-center justify-between gap-4 hover:border-[#de5187]/40 transition">
              <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-full bg-[#fceded] text-[#de5187] flex items-center justify-center shrink-0">
                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                </div>
                <div>
                  <h3 class="text-sm font-bold text-slate-800">Suntik KB</h3>
                  <p class="text-xs text-slate-400 mt-0.5">Kecocokan 70%</p>
                </div>
              </div>
            </div>
          </div>

          <div class="md:col-span-4 bg-white rounded-2xl p-5 border border-slate-200/80 shadow-2xs space-y-4">
            <h3 class="text-xs font-bold text-slate-800 tracking-tight">Ringkasan Preferensi</h3>
            <div class="space-y-3 text-xs text-slate-600">
              <div class="flex items-center gap-2.5">
                <span class="text-[#de5187]">📅</span>
                <span>Jangka panjang</span>
              </div>
              <div class="flex items-center gap-2.5">
                <span class="text-[#de5187]">⏱️</span>
                <span>Tidak ingin diingat setiap hari</span>
              </div>
              <div class="flex items-center gap-2.5">
                <span class="text-[#de5187]">💊</span>
                <span>Hormonal</span>
              </div>
              <div class="flex items-center gap-2.5">
                <span class="text-[#de5187]">🩺</span>
                <span>Tidak ada kondisi khusus</span>
              </div>
            </div>
          </div>
        </div>

        <div class="pt-2">
          <button onclick="app.navigateTo('informasi-kb')" class="w-full py-3 px-6 rounded-2xl bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold text-center block shadow-xs transition cursor-pointer">
            Lihat Semua Hasil
          </button>
        </div>
      </div>
    \`;
  }`;

// Replace renderTestWizard regex
code = code.replace(/renderTestWizard\(\)\s*\{[\s\S]*?renderTestResult\(container\)[\s\S]*?\n  \}\n\n  \/\/ ==========================================================\n  \/\/ VIEW 3: INFORMASI METODE KB/,
`${newTestWizard}

  // ==========================================================
  // VIEW 3: INFORMASI METODE KB`);

// 3. New renderQuizView & renderQuizFinished
const newQuizView = `  renderQuizView() {
    const container = document.getElementById('view-quiz');
    if (!container) return;

    if (!this.quizState.isPlaying) {
      container.innerHTML = \`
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
                <img src="/images/auth-woman-hero.jpg" alt="Ilustrasi Quiz" class="max-h-36 sm:max-h-40 object-contain drop-shadow-sm pointer-events-none">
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
      \`;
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

    container.innerHTML = \`
      <div class="max-w-3xl mx-auto space-y-4">
        <div class="flex items-center justify-between">
          <button onclick="app.restartQuiz()" class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 hover:text-[#de5187] transition cursor-pointer">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
            <span class="text-sm font-bold">Mitos atau Fakta? Seputar KB</span>
          </button>
          <span class="text-xs text-slate-400 font-semibold">Pertanyaan \${currentIdx + 1} dari \${totalQ} &bull; 5 menit</span>
        </div>

        <div class="w-full h-1 bg-slate-100 rounded-full overflow-hidden">
          <div class="h-full bg-[#de5187] transition-all duration-300 rounded-full" style="width: \${progressWidth}%;"></div>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-2xs space-y-5">
          <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
            <div class="md:col-span-9 space-y-2">
              <span class="inline-block text-[10px] font-extrabold text-[#de5187] uppercase tracking-wider bg-[#fceded] px-2.5 py-0.5 rounded-md">
                MITOS ATAU FAKTA?
              </span>
              <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-snug">
                \${currentItem.q}
              </h2>
              <p class="text-xs text-slate-400">
                Tentukan apakah pernyataan di atas merupakan mitos atau fakta.
              </p>
            </div>
            <div class="md:col-span-3 flex justify-end">
              <img src="/images/auth-woman-hero.jpg" alt="Ilustrasi" class="h-20 object-contain pointer-events-none drop-shadow-xs hidden sm:block">
            </div>
          </div>

          <div class="space-y-2.5">
            <label onclick="app.setQuizAnswer(\${currentIdx}, 'Mitos')" class="relative flex items-center justify-between p-3.5 rounded-2xl border \${selectedAns === 'Mitos' ? 'border-[#de5187] bg-[#fdedf3]/40' : 'border-slate-200/90'} hover:border-[#de5187]/60 cursor-pointer transition select-none">
              <div class="flex items-center gap-3">
                <input type="radio" \${selectedAns === 'Mitos' ? 'checked' : ''} class="w-4 h-4 text-[#de5187] accent-[#de5187]">
                <div>
                  <span class="text-xs font-bold text-slate-800">Mitos</span>
                  <span class="text-[11px] text-slate-400 block">Pernyataan tidak benar</span>
                </div>
              </div>
            </label>

            <label onclick="app.setQuizAnswer(\${currentIdx}, 'Fakta')" class="relative flex items-center justify-between p-3.5 rounded-2xl border \${selectedAns === 'Fakta' ? 'border-[#de5187] bg-[#fdedf3]/40' : 'border-slate-200/90'} hover:border-[#de5187]/60 cursor-pointer transition select-none">
              <div class="flex items-center gap-3">
                <input type="radio" \${selectedAns === 'Fakta' ? 'checked' : ''} class="w-4 h-4 text-[#de5187] accent-[#de5187]">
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
              Jawaban dipilih: \${selectedAns}. Pembahasan akan ditampilkan setelah kamu menyelesaikan 10 pertanyaan.
            </p>
          </div>

          <div class="flex items-center gap-3 pt-6 border-t border-slate-100">
            <button onclick="app.prevQuizQuestion()" \${currentIdx === 0 ? 'disabled class="opacity-50 cursor-not-allowed flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600"' : 'class="flex-1 py-2.5 px-4 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer"'}>
              Sebelumnya
            </button>
            <button onclick="app.nextQuizQuestion()" class="flex-1 py-2.5 px-4 rounded-xl bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold transition shadow-xs cursor-pointer">
              \${currentIdx === 9 ? 'Lihat Hasil Kuis' : 'Pertanyaan Berikutnya'}
            </button>
          </div>
        </div>
        <p class="text-center text-[10.5px] text-slate-400">Ragu-ragu? Progres yang belum selesai tidak masuk ke hasil kuis.</p>
      </div>
    \`;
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
    container.innerHTML = \`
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
    \`;
  }`;

// Replace renderQuizView regex
code = code.replace(/renderQuizView\(\)\s*\{[\s\S]*?renderQuizFinished\(container[\s\S]*?\n  \}\n\n  \/\/ ==========================================================\n  \/\/ VIEW 7: RIWAYAT KB & TIMELINE/,
`${newQuizView}

  // ==========================================================
  // VIEW 7: RIWAYAT KB & TIMELINE`);

fs.writeFileSync(filePath, code, 'utf8');
console.log('femcare.js updated successfully!');

