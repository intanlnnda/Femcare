@extends('layouts.admin')

@section('title', 'Aturan Sistem Pakar Smart KB — Admin FemCare')
@section('page_title', 'Smart KB / Aturan Sistem Pakar')

@section('content')
<div class="space-y-6">

    <!-- Header & Navigation Tabs -->
    <div class="rounded-3xl border border-rose-100 bg-white p-6 shadow-xs">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="inline-flex items-center gap-1.5 rounded-full bg-[#fcedf2] px-3 py-1 text-xs font-bold text-[#b84365]">
                    <i data-lucide="sliders" class="h-3.5 w-3.5"></i>
                    Mesin Sistem Pakar (Rule-Based Expert System)
                </div>
                <h1 class="mt-2 text-xl font-extrabold text-slate-900">Kelola Pertanyaan, Pilihan &amp; Aturan Smart KB</h1>
                <p class="mt-1 text-xs text-slate-500">Sesuaikan pertanyaan kuis, pilihan jawaban (e.g. durasi menunda KB, rutinitas, preferensi), serta pembobotan skor kecocokan metode KB.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.smart-kb') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-600 transition hover:bg-slate-50">
                    <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
                    Kembali ke Riwayat
                </a>
                <button type="button" onclick="document.getElementById('modalAddQuestion').classList.remove('hidden')" class="inline-flex items-center gap-1.5 rounded-xl bg-[#de5187] px-4 py-2 text-xs font-bold text-white shadow-xs transition hover:bg-[#c93f73] cursor-pointer">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    Tambah Pertanyaan Baru
                </button>
            </div>
        </div>

        <!-- Tab Links -->
        <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4 text-xs font-bold">
            <a href="{{ route('admin.smart-kb') }}" class="rounded-lg px-3 py-1.5 text-slate-500 hover:text-[#b84365] hover:bg-rose-50 transition">
                Riwayat &amp; Statistik Tes
            </a>
            <span class="rounded-lg bg-[#fcedf2] px-3 py-1.5 text-[#b84365]">
                Kelola Pertanyaan &amp; Rule-Based (Aktif)
            </span>
            <a href="{{ route('admin.methods') }}" class="rounded-lg px-3 py-1.5 text-slate-500 hover:text-[#b84365] hover:bg-rose-50 transition">
                Master Metode KB
            </a>
            <a href="{{ route('admin.comparison') }}" class="rounded-lg px-3 py-1.5 text-slate-500 hover:text-[#b84365] hover:bg-rose-50 transition">
                Katalog Perbandingan
            </a>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Total Pertanyaan (Langkah Wizard)</span>
            <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $questions->count() }} Pertanyaan</p>
            <p class="mt-1 text-[11px] text-slate-400">Diurutkan berdasarkan nomor langkah tes</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Total Pilihan Jawaban</span>
            <p class="mt-1 text-2xl font-extrabold text-[#de5187]">{{ $questions->sum(fn($q) => $q->options->count()) }} Opsi Pilihan</p>
            <p class="mt-1 text-[11px] text-slate-400">Pilihan yang dapat diklik oleh pengguna</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-2xs">
            <span class="text-xs font-semibold text-slate-500">Total Aturan Pembobotan Skor</span>
            <p class="mt-1 text-2xl font-extrabold text-emerald-600">
                {{ $questions->sum(fn($q) => $q->options->sum(fn($opt) => $opt->rules->count())) }} Aturan
            </p>
            <p class="mt-1 text-[11px] text-slate-400">Rule penambah / pengurang persentase kecocokan</p>
        </div>
    </div>

    <!-- Questions & Options List -->
    <div class="space-y-6">
        @forelse($questions as $question)
            <div class="rounded-3xl border border-slate-200 bg-white shadow-xs overflow-hidden">
                <!-- Question Card Header -->
                <div class="border-b border-slate-100 bg-slate-50/70 p-5 sm:flex sm:items-center sm:justify-between">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-[#de5187] px-2.5 py-0.5 text-[11px] font-bold text-white">
                                Langkah {{ $question->step_order }}
                            </span>
                            <span class="rounded-full bg-slate-200 px-2 py-0.5 text-[10px] font-mono font-bold text-slate-700">
                                key: {{ $question->code }}
                            </span>
                            <span class="rounded-full {{ $question->input_type === 'radio' ? 'bg-purple-100 text-purple-700' : 'bg-amber-100 text-amber-700' }} px-2 py-0.5 text-[10px] font-semibold">
                                {{ $question->input_type === 'radio' ? 'Pilihan Tunggal (Radio)' : 'Banyak Pilihan (Checkbox)' }}
                            </span>
                            <span class="rounded-full {{ $question->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} px-2 py-0.5 text-[10px] font-bold">
                                {{ $question->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <h2 class="text-base font-bold text-slate-800">{{ $question->question }}</h2>
                        @if($question->description)
                            <p class="text-xs text-slate-500">{{ $question->description }}</p>
                        @endif
                    </div>

                    <div class="mt-3 sm:mt-0 flex flex-wrap items-center gap-2">
                        <button type="button" onclick="document.getElementById('modalAddOption_{{ $question->id }}').classList.remove('hidden')" class="inline-flex items-center gap-1 rounded-xl bg-rose-50 px-3 py-1.5 text-xs font-bold text-[#b84365] hover:bg-rose-100 transition cursor-pointer">
                            <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                            Tambah Pilihan
                        </button>
                        <button type="button" onclick="document.getElementById('modalEditQuestion_{{ $question->id }}').classList.remove('hidden')" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                            <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                            Edit Pertanyaan
                        </button>
                        <form action="{{ route('admin.smart-kb.questions.delete', $question->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pertanyaan ini berserta semua pilihan dan aturannya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1 rounded-xl border border-rose-200 bg-white px-3 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Options & Rules List -->
                <div class="p-5 space-y-4">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Pilihan Jawaban &amp; Dampak Skor Pakar</h3>
                    
                    @if($question->options->isEmpty())
                        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 p-6 text-center text-xs text-slate-400">
                            Belum ada pilihan jawaban untuk pertanyaan ini. Klik tombol <span class="font-bold text-[#de5187]">"Tambah Pilihan"</span> di atas.
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($question->options as $option)
                                <div class="rounded-2xl border border-slate-200/90 bg-white p-4 shadow-2xs hover:border-[#de5187]/40 transition">
                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                        <!-- Option Details -->
                                        <div class="space-y-1">
                                            <div class="flex items-center gap-2">
                                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-slate-100 text-[10px] font-bold text-slate-600">
                                                    {{ $option->sort_order }}
                                                </span>
                                                <h4 class="text-sm font-bold text-slate-800">{{ $option->label }}</h4>
                                                @if(!$option->is_active)
                                                    <span class="rounded bg-rose-100 px-1.5 py-0.5 text-[10px] font-bold text-rose-700">Nonaktif</span>
                                                @endif
                                            </div>
                                            <p class="text-[11px] font-mono text-slate-400">value: "{{ $option->value }}"</p>
                                            @if($option->hint)
                                                <p class="text-xs text-slate-500">{{ $option->hint }}</p>
                                            @endif
                                        </div>

                                        <!-- Option Actions -->
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <button type="button" onclick="document.getElementById('modalAddRule_{{ $option->id }}').classList.remove('hidden')" class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700 hover:bg-emerald-100 transition cursor-pointer">
                                                <i data-lucide="plus-circle" class="h-3.5 w-3.5"></i>
                                                Aturan Skor
                                            </button>
                                            <button type="button" onclick="document.getElementById('modalEditOption_{{ $option->id }}').classList.remove('hidden')" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer">
                                                <i data-lucide="edit-3" class="h-3 w-3"></i>
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.smart-kb.options.delete', $option->id) }}" method="POST" onsubmit="return confirm('Hapus pilihan jawaban ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg p-1.5 text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition cursor-pointer" title="Hapus Pilihan">
                                                    <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Rules / Scoring Section -->
                                    <div class="mt-3 border-t border-slate-100 pt-3">
                                        <div class="text-[11px] font-semibold text-slate-500 mb-2 flex items-center gap-1.5">
                                            <i data-lucide="sparkles" class="h-3.5 w-3.5 text-amber-500"></i>
                                            <span>Aturan Rekomendasi (Rule-Based Impacts):</span>
                                        </div>

                                        @if($option->rules->isEmpty())
                                            <p class="text-[11px] text-slate-400 italic">Belum ada aturan skor untuk opsi ini (opsi netral).</p>
                                        @else
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                                @foreach($option->rules as $rule)
                                                    <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-2.5 text-xs flex items-start justify-between gap-2">
                                                        <div class="space-y-1">
                                                            <div class="flex items-center gap-1.5">
                                                                <span class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-bold {{ $rule->score_impact >= 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                                                    {{ $rule->score_impact >= 0 ? '+'.$rule->score_impact : $rule->score_impact }} Poin
                                                                </span>
                                                                <span class="font-bold text-slate-700">
                                                                    @if($rule->target_type === 'category')
                                                                        Kategori: {{ $rule->target_value }}
                                                                    @elseif($rule->target_type === 'method')
                                                                        Metode: {{ $rule->method?->name ?? $rule->target_value }}
                                                                    @elseif($rule->target_type === 'hormonal')
                                                                        Semua Metode Hormonal
                                                                    @elseif($rule->target_type === 'non_hormonal')
                                                                        Semua Metode Non-Hormon
                                                                    @elseif($rule->target_type === 'breastfeeding_safe')
                                                                        {{ $rule->target_value == '1' ? 'Metode Aman Menyusui' : 'Metode Kurang Aman Menyusui' }}
                                                                    @else
                                                                        Semua Metode
                                                                    @endif
                                                                </span>
                                                            </div>
                                                            @if($rule->explanation)
                                                                <p class="text-[11px] text-slate-500 leading-snug">"{{ $rule->explanation }}"</p>
                                                            @endif
                                                        </div>

                                                        <div class="flex items-center gap-1 shrink-0">
                                                            <button type="button" onclick="document.getElementById('modalEditRule_{{ $rule->id }}').classList.remove('hidden')" class="p-1 text-slate-400 hover:text-slate-600 transition" title="Edit Rule">
                                                                <i data-lucide="pencil" class="h-3 w-3"></i>
                                                            </button>
                                                            <form action="{{ route('admin.smart-kb.rules.delete', $rule->id) }}" method="POST" onsubmit="return confirm('Hapus aturan skor ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="p-1 text-slate-400 hover:text-rose-600 transition" title="Hapus Rule">
                                                                    <i data-lucide="x" class="h-3.5 w-3.5"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>

                                                    <!-- Modal Edit Rule -->
                                                    <div id="modalEditRule_{{ $rule->id }}" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
                                                        <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-xl border border-slate-200">
                                                            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                                                                <h4 class="text-sm font-bold text-slate-800">Edit Aturan Dampak Skor</h4>
                                                                <button type="button" onclick="document.getElementById('modalEditRule_{{ $rule->id }}').classList.add('hidden')" class="p-1 text-slate-400 hover:text-slate-600">
                                                                    <i data-lucide="x" class="h-4 w-4"></i>
                                                                </button>
                                                            </div>
                                                            <form action="{{ route('admin.smart-kb.rules.update', $rule->id) }}" method="POST" class="mt-4 space-y-3.5 text-left text-xs">
                                                                @csrf
                                                                @method('PUT')
                                                                <div>
                                                                    <label class="block font-semibold text-slate-700">Tipe Target Evaluasi</label>
                                                                    <select name="target_type" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs" required>
                                                                        <option value="category" @selected($rule->target_type === 'category')>Kategori Metode KB</option>
                                                                        <option value="method" @selected($rule->target_type === 'method')>Metode Spesifik</option>
                                                                        <option value="hormonal" @selected($rule->target_type === 'hormonal')>Karakteristik: Hormonal</option>
                                                                        <option value="non_hormonal" @selected($rule->target_type === 'non_hormonal')>Karakteristik: Non-Hormon</option>
                                                                        <option value="breastfeeding_safe" @selected($rule->target_type === 'breastfeeding_safe')>Karakteristik: Aman Menyusui</option>
                                                                        <option value="all" @selected($rule->target_type === 'all')>Semua Metode</option>
                                                                    </select>
                                                                </div>
                                                                <div>
                                                                    <label class="block font-semibold text-slate-700">Nilai Target (Kategori / Metode / Nilai)</label>
                                                                    <input type="text" name="target_value" value="{{ $rule->target_value }}" placeholder="Misal: IUD / AKDR, Implan, Pil KB, 1, 0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                                                                </div>
                                                                <div>
                                                                    <label class="block font-semibold text-slate-700">Metode Spesifik (Bila tipe target = Metode)</label>
                                                                    <select name="kb_method_id" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                                                                        <option value="">-- Pilih jika spesifik satu metode --</option>
                                                                        @foreach($methods as $method)
                                                                            <option value="{{ $method->id }}" @selected($rule->kb_method_id == $method->id)>{{ $method->name }} ({{ $method->category }})</option>
                                                                        @endforeach
                                                                    </select>
                                                                </div>
                                                                <div>
                                                                    <label class="block font-semibold text-slate-700">Dampak Nilai Skor (+ atau -)</label>
                                                                    <input type="number" name="score_impact" value="{{ $rule->score_impact }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs" placeholder="Misal: 20 atau -25">
                                                                </div>
                                                                <div>
                                                                    <label class="block font-semibold text-slate-700">Alasan Medis untuk Pasien</label>
                                                                    <textarea name="explanation" rows="2" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">{{ $rule->explanation }}</textarea>
                                                                </div>
                                                                <div class="flex justify-end gap-2 pt-2">
                                                                    <button type="button" onclick="document.getElementById('modalEditRule_{{ $rule->id }}').classList.add('hidden')" class="rounded-xl border border-slate-200 px-4 py-2 font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                                                                    <button type="submit" class="rounded-xl bg-[#de5187] px-4 py-2 font-bold text-white hover:bg-[#c93f73]">Simpan Perubahan</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Modal Edit Option -->
                                <div id="modalEditOption_{{ $option->id }}" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
                                    <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-xl border border-slate-200">
                                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                                            <h4 class="text-sm font-bold text-slate-800">Edit Pilihan Jawaban</h4>
                                            <button type="button" onclick="document.getElementById('modalEditOption_{{ $option->id }}').classList.add('hidden')" class="p-1 text-slate-400 hover:text-slate-600">
                                                <i data-lucide="x" class="h-4 w-4"></i>
                                            </button>
                                        </div>
                                        <form action="{{ route('admin.smart-kb.options.update', $option->id) }}" method="POST" class="mt-4 space-y-3.5 text-left text-xs">
                                            @csrf
                                            @method('PUT')
                                            <div>
                                                <label class="block font-semibold text-slate-700">Teks Label Pilihan Jawaban</label>
                                                <input type="text" name="label" value="{{ $option->label }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                                            </div>
                                            <div>
                                                <label class="block font-semibold text-slate-700">Nilai / Value</label>
                                                <input type="text" name="value" value="{{ $option->value }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                                            </div>
                                            <div>
                                                <label class="block font-semibold text-slate-700">Petunjuk Tambahan (Hint / Subtext)</label>
                                                <input type="text" name="hint" value="{{ $option->hint }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                                            </div>
                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block font-semibold text-slate-700">Nomor Urut</label>
                                                    <input type="number" name="sort_order" value="{{ $option->sort_order }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                                                </div>
                                                <div class="flex items-center pt-5">
                                                    <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                                                        <input type="checkbox" name="is_active" value="1" @checked($option->is_active) class="rounded border-slate-300 text-[#de5187]">
                                                        <span>Pilihan Aktif</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="flex justify-end gap-2 pt-2">
                                                <button type="button" onclick="document.getElementById('modalEditOption_{{ $option->id }}').classList.add('hidden')" class="rounded-xl border border-slate-200 px-4 py-2 font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                                                <button type="submit" class="rounded-xl bg-[#de5187] px-4 py-2 font-bold text-white hover:bg-[#c93f73]">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Add Rule to Option -->
                                <div id="modalAddRule_{{ $option->id }}" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
                                    <div class="w-full max-w-md rounded-3xl bg-white p-6 shadow-xl border border-slate-200">
                                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                                            <div>
                                                <h4 class="text-sm font-bold text-slate-800">Tambah Aturan Dampak Skor</h4>
                                                <p class="text-[11px] text-slate-400">Untuk pilihan: "{{ $option->label }}"</p>
                                            </div>
                                            <button type="button" onclick="document.getElementById('modalAddRule_{{ $option->id }}').classList.add('hidden')" class="p-1 text-slate-400 hover:text-slate-600">
                                                <i data-lucide="x" class="h-4 w-4"></i>
                                            </button>
                                        </div>
                                        <form action="{{ route('admin.smart-kb.rules.store') }}" method="POST" class="mt-4 space-y-3.5 text-left text-xs">
                                            @csrf
                                            <input type="hidden" name="option_id" value="{{ $option->id }}">
                                            <div>
                                                <label class="block font-semibold text-slate-700">Tipe Target Evaluasi</label>
                                                <select name="target_type" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs" required>
                                                    <option value="category">Kategori Metode KB (e.g. IUD / AKDR, Implan, Pil KB, Suntik KB, Kondom)</option>
                                                    <option value="method">Metode KB Tertentu (Spesifik)</option>
                                                    <option value="hormonal">Karakteristik: Semua Metode Hormonal</option>
                                                    <option value="non_hormonal">Karakteristik: Semua Metode Non-Hormon</option>
                                                    <option value="breastfeeding_safe">Karakteristik: Aman untuk Ibu Menyusui</option>
                                                    <option value="all">Semua Metode</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block font-semibold text-slate-700">Nilai Target (Nama Kategori / Nilai)</label>
                                                <input type="text" name="target_value" placeholder="Misal: IUD / AKDR, Implan / Susuk, Pil KB, 1, 0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                                                <p class="mt-1 text-[10px] text-slate-400">Pilihan kategori tersedia: {{ $categories->join(', ') }}</p>
                                            </div>
                                            <div>
                                                <label class="block font-semibold text-slate-700">Metode Spesifik (Bila memilih tipe target = Metode)</label>
                                                <select name="kb_method_id" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                                                    <option value="">-- Pilih jika spesifik satu metode --</option>
                                                    @foreach($methods as $method)
                                                        <option value="{{ $method->id }}">{{ $method->name }} ({{ $method->category }})</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block font-semibold text-slate-700">Dampak Nilai Skor (+ atau -)</label>
                                                <input type="number" name="score_impact" value="20" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs" placeholder="Contoh: 20 (menambah kecocokan) atau -25 (mengurangi)">
                                            </div>
                                            <div>
                                                <label class="block font-semibold text-slate-700">Alasan Medis untuk Pasien</label>
                                                <textarea name="explanation" rows="2" placeholder="Contoh: Tingkat efektivitas > 99% dan melindungi selama 3 - 8 tahun." class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs"></textarea>
                                            </div>
                                            <div class="flex justify-end gap-2 pt-2">
                                                <button type="button" onclick="document.getElementById('modalAddRule_{{ $option->id }}').classList.add('hidden')" class="rounded-xl border border-slate-200 px-4 py-2 font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                                                <button type="submit" class="rounded-xl bg-[#de5187] px-4 py-2 font-bold text-white hover:bg-[#c93f73]">Simpan Rule</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Modal Edit Question -->
            <div id="modalEditQuestion_{{ $question->id }}" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
                <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-xl border border-slate-200">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <h4 class="text-sm font-bold text-slate-800">Edit Pertanyaan Langkah {{ $question->step_order }}</h4>
                        <button type="button" onclick="document.getElementById('modalEditQuestion_{{ $question->id }}').classList.add('hidden')" class="p-1 text-slate-400 hover:text-slate-600">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>
                    <form action="{{ route('admin.smart-kb.questions.update', $question->id) }}" method="POST" class="mt-4 space-y-3.5 text-left text-xs">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700">Nomor Langkah (Step)</label>
                                <input type="number" name="step_order" value="{{ $question->step_order }}" min="1" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700">Kode Unik (Key)</label>
                                <input type="text" name="code" value="{{ $question->code }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                            </div>
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700">Kalimat Pertanyaan</label>
                            <input type="text" name="question" value="{{ $question->question }}" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700">Deskripsi / Petunjuk Pengisian</label>
                            <textarea name="description" rows="2" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">{{ $question->description }}</textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-slate-700">Tipe Input</label>
                                <select name="input_type" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs" required>
                                    <option value="radio" @selected($question->input_type === 'radio')>Pilihan Tunggal (Radio)</option>
                                    <option value="checkbox" @selected($question->input_type === 'checkbox')>Pilihan Banyak (Checkbox)</option>
                                </select>
                            </div>
                            <div class="space-y-1 pt-4">
                                <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="is_required" value="1" @checked($question->is_required) class="rounded border-slate-300 text-[#de5187]">
                                    <span>Wajib Diisi</span>
                                </label>
                                <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" @checked($question->is_active) class="rounded border-slate-300 text-[#de5187]">
                                    <span>Pertanyaan Aktif</span>
                                </label>
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" onclick="document.getElementById('modalEditQuestion_{{ $question->id }}').classList.add('hidden')" class="rounded-xl border border-slate-200 px-4 py-2 font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                            <button type="submit" class="rounded-xl bg-[#de5187] px-4 py-2 font-bold text-white hover:bg-[#c93f73]">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Add Option to Question -->
            <div id="modalAddOption_{{ $question->id }}" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
                <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-xl border border-slate-200">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">Tambah Pilihan Jawaban Baru</h4>
                            <p class="text-[11px] text-slate-400">Pertanyaan: {{ $question->question }}</p>
                        </div>
                        <button type="button" onclick="document.getElementById('modalAddOption_{{ $question->id }}').classList.add('hidden')" class="p-1 text-slate-400 hover:text-slate-600">
                            <i data-lucide="x" class="h-4 w-4"></i>
                        </button>
                    </div>
                    <form action="{{ route('admin.smart-kb.options.store') }}" method="POST" class="mt-4 space-y-3.5 text-left text-xs">
                        @csrf
                        <input type="hidden" name="question_id" value="{{ $question->id }}">
                        <div>
                            <label class="block font-semibold text-slate-700">Teks Pilihan Jawaban</label>
                            <input type="text" name="label" placeholder="Contoh: Jangka panjang (3 tahun atau lebih)" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700">Nilai / Value</label>
                            <input type="text" name="value" placeholder="Kosongkan untuk menyamakan dengan teks label" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700">Keterangan Tambahan (Hint / Subtext)</label>
                            <input type="text" name="hint" placeholder="Opsional" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700">Nomor Urut Pilihan</label>
                            <input type="number" name="sort_order" value="{{ $question->options->count() + 1 }}" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                        </div>

                        <!-- Optional Initial Scoring Rule -->
                        <div class="rounded-2xl border border-rose-100 bg-rose-50/50 p-4 space-y-3">
                            <p class="font-bold text-[#b84365] flex items-center gap-1.5">
                                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                                Tambah Aturan Dampak Skor Awal (Opsional)
                            </p>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600">Target Evaluasi</label>
                                    <select name="target_type" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs">
                                        <option value="">-- Tanpa aturan awal --</option>
                                        <option value="category">Kategori KB</option>
                                        <option value="method">Metode Spesifik</option>
                                        <option value="hormonal">Hormonal</option>
                                        <option value="non_hormonal">Non-Hormon</option>
                                        <option value="breastfeeding_safe">Aman Menyusui</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600">Dampak Skor (+ / -)</label>
                                    <input type="number" name="score_impact" placeholder="Contoh: 20 atau -25" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600">Target Kategori / Nilai</label>
                                <input type="text" name="target_value" placeholder="Contoh: IUD / AKDR, Implan / Susuk" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600">Alasan Medis untuk Pasien</label>
                                <input type="text" name="explanation" placeholder="Penjelasan yang tampil pada hasil tes" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs">
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" onclick="document.getElementById('modalAddOption_{{ $question->id }}').classList.add('hidden')" class="rounded-xl border border-slate-200 px-4 py-2 font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                            <button type="submit" class="rounded-xl bg-[#de5187] px-4 py-2 font-bold text-white hover:bg-[#c93f73]">Simpan Pilihan</button>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-3xl border border-slate-200 bg-white p-12 text-center">
                <i data-lucide="help-circle" class="mx-auto h-12 w-12 text-slate-300"></i>
                <h3 class="mt-3 text-base font-bold text-slate-800">Belum ada pertanyaan Smart KB</h3>
                <p class="mt-1 text-xs text-slate-500">Mulai dengan menambahkan langkah pertanyaan kuis kecocokan KB pertama.</p>
                <button type="button" onclick="document.getElementById('modalAddQuestion').classList.remove('hidden')" class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-[#de5187] px-4 py-2 text-xs font-bold text-white hover:bg-[#c93f73] transition">
                    <i data-lucide="plus" class="h-4 w-4"></i>
                    Tambah Pertanyaan Pertama
                </button>
            </div>
        @endforelse
    </div>

    <!-- Modal Add Question -->
    <div id="modalAddQuestion" class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h4 class="text-sm font-bold text-slate-800">Tambah Pertanyaan Smart KB Baru</h4>
                <button type="button" onclick="document.getElementById('modalAddQuestion').classList.add('hidden')" class="p-1 text-slate-400 hover:text-slate-600">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
            <form action="{{ route('admin.smart-kb.questions.store') }}" method="POST" class="mt-4 space-y-3.5 text-left text-xs">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700">Nomor Langkah (Step)</label>
                        <input type="number" name="step_order" value="{{ $questions->count() + 1 }}" min="1" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700">Kode Unik (Key)</label>
                        <input type="text" name="code" placeholder="Misal: duration, lifestyle, preference" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700">Kalimat Pertanyaan</label>
                    <input type="text" name="question" placeholder="Misal: Berapa lama kamu ingin menunda kehamilan?" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700">Deskripsi / Petunjuk Pengisian</label>
                    <textarea name="description" rows="2" placeholder="Petunjuk singkat yang muncul di bawah judul pertanyaan" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700">Tipe Input Pilihan</label>
                        <select name="input_type" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-xs" required>
                            <option value="radio">Pilihan Tunggal (Radio)</option>
                            <option value="checkbox">Banyak Pilihan (Checkbox)</option>
                        </select>
                    </div>
                    <div class="space-y-1 pt-4">
                        <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_required" value="1" checked class="rounded border-slate-300 text-[#de5187]">
                            <span>Wajib Diisi</span>
                        </label>
                        <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-[#de5187]">
                            <span>Pertanyaan Aktif</span>
                        </label>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modalAddQuestion').classList.add('hidden')" class="rounded-xl border border-slate-200 px-4 py-2 font-semibold text-slate-600 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="rounded-xl bg-[#de5187] px-4 py-2 font-bold text-white hover:bg-[#c93f73]">Simpan Pertanyaan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
