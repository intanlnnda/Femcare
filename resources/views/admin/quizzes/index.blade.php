@extends('layouts.admin')

@section('title', 'Kelola Quiz KB — Admin FemCare')
@section('page_title', 'Kuis Edukasi')

@section('content')
@php($createQuizErrors = $errors->getBag('createQuiz'))

<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold text-slate-700">Kelola materi kuis edukasi KB</p>
            <p class="mt-1 text-xs text-slate-500">Tambah, cari, sunting, atau nonaktifkan soal beserta kunci dan pembahasannya.</p>
        </div>
        <button type="button" onclick="document.getElementById('addQuizModal').classList.remove('hidden')" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#c93f73]">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Soal Baru</span>
        </button>
    </div>

    <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        @foreach([
            ['label' => 'Total Soal', 'value' => $stats['total'], 'icon' => 'list-checks', 'tone' => 'bg-rose-50 text-[#de5187]'],
            ['label' => 'Aktif', 'value' => $stats['active'], 'icon' => 'circle-check', 'tone' => 'bg-emerald-50 text-emerald-600'],
            ['label' => 'Nonaktif', 'value' => $stats['inactive'], 'icon' => 'circle-pause', 'tone' => 'bg-slate-100 text-slate-600'],
            ['label' => 'Kategori', 'value' => $stats['categories'], 'icon' => 'tags', 'tone' => 'bg-purple-50 text-purple-600'],
        ] as $stat)
            <article class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:p-5">
                <div>
                    <p class="text-[11px] font-semibold text-slate-500">{{ $stat['label'] }}</p>
                    <p class="mt-1 text-xl font-extrabold text-slate-900">{{ $stat['value'] }}</p>
                </div>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $stat['tone'] }}">
                    <i data-lucide="{{ $stat['icon'] }}" class="h-5 w-5"></i>
                </span>
            </article>
        @endforeach
    </section>

    <form method="GET" action="{{ route('admin.quizzes') }}" class="grid gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_220px_180px_auto_auto] xl:items-end">
        <label class="text-xs font-semibold text-slate-600">
            Cari soal
            <span class="relative mt-1.5 block">
                <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                <input type="search" name="search" value="{{ request('search') }}" maxlength="100" placeholder="Kata kunci pertanyaan atau kategori" class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
            </span>
        </label>
        <label class="text-xs font-semibold text-slate-600">
            Kategori
            <select name="category" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                <option value="">Semua kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-xs font-semibold text-slate-600">
            Status
            <select name="status" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                <option value="all" @selected(request('status', 'all') === 'all')>Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
        </label>
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">
            <i data-lucide="list-filter" class="h-4 w-4"></i>
            Terapkan
        </button>
        <a href="{{ route('admin.quizzes') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-bold text-slate-600 transition hover:bg-slate-50">Reset</a>
    </form>

    <div class="space-y-4">
        @forelse($quizzes as $q)
            @php($editQuizErrors = $errors->getBag('updateQuiz'.$q->id))
            <article class="space-y-4 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3 text-xs">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-lg bg-[#fceded] px-2.5 py-1 font-bold text-[#b84365]">
                        {{ $q->category }}
                        </span>
                        <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $q->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ $q->is_active ? 'Aktif di kuis' : 'Nonaktif' }}
                        </span>
                    </div>

                    <form action="{{ route('admin.quizzes.delete', $q->id) }}" method="POST" onsubmit="return confirm('Hapus soal ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 font-bold text-rose-600 transition hover:text-rose-800">
                            <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                            Hapus Soal
                        </button>
                    </form>
                </div>

                <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug">
                    {{ $q->question }}
                </h3>

                <details @if($editQuizErrors->any()) open @endif>
                    <summary class="cursor-pointer list-none text-xs font-bold text-[#de5187] hover:text-[#b84365]">Edit pertanyaan dan jawaban</summary>
                    <form action="{{ route('admin.quizzes.update', $q->id) }}" method="POST" class="mt-4 space-y-3 rounded-2xl bg-slate-50 p-4">
                        @csrf
                        @method('PUT')
                        @if($editQuizErrors->any())
                            <div class="rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700">
                                <ul class="list-inside list-disc">
                                    @foreach($editQuizErrors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="text-[11px] font-semibold text-slate-600 sm:col-span-2">Kategori
                                <input name="category" value="{{ $editQuizErrors->any() ? old('category', $q->category) : $q->category }}" required maxlength="100" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                            </label>
                            <label class="text-[11px] font-semibold text-slate-600 sm:col-span-2">Pertanyaan
                                <textarea name="question" rows="2" required maxlength="2000" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">{{ $editQuizErrors->any() ? old('question', $q->question) : $q->question }}</textarea>
                            </label>
                            @foreach(range(0, 3) as $optionIndex)
                                @php($optionText = $q->options[$optionIndex] ?? '')
                                <label class="text-[11px] font-semibold text-slate-600">Pilihan {{ chr(65 + $optionIndex) }}
                                    <input name="opt_{{ $optionIndex }}" value="{{ $editQuizErrors->any() ? old('opt_'.$optionIndex, $optionText) : $optionText }}" required maxlength="500" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                </label>
                            @endforeach
                            <label class="text-[11px] font-semibold text-slate-600">Kunci jawaban
                                <select name="correct_index" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                    @foreach(range(0, 3) as $optionIndex)
                                        <option value="{{ $optionIndex }}" @selected(($editQuizErrors->any() ? (int) old('correct_index', $q->correct_index) : $q->correct_index) === $optionIndex)>{{ chr(65 + $optionIndex) }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="inline-flex items-center gap-2 self-end pb-2 text-xs font-semibold text-slate-700">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" @checked($editQuizErrors->any() ? old('is_active', $q->is_active) : $q->is_active) class="rounded border-slate-300 text-[#de5187]">
                                Tampilkan di kuis
                            </label>
                            <label class="text-[11px] font-semibold text-slate-600 sm:col-span-2">Pembahasan
                                <textarea name="explanation" rows="3" required maxlength="5000" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">{{ $editQuizErrors->any() ? old('explanation', $q->explanation) : $q->explanation }}</textarea>
                            </label>
                        </div>
                        <button type="submit" class="rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">Simpan Perubahan</button>
                    </form>
                </details>

                <div class="grid grid-cols-1 gap-2 text-xs sm:grid-cols-2">
                    @foreach($q->options as $optIdx => $optText)
                        <div class="p-2.5 rounded-xl border flex items-center gap-2 {{ $q->correct_index === $optIdx ? 'bg-emerald-50 border-emerald-300 font-bold text-emerald-900' : 'bg-slate-50 border-slate-200 text-slate-700' }}">
                            <span class="w-5 h-5 rounded text-[10px] font-bold flex items-center justify-center {{ $q->correct_index === $optIdx ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }}">
                                {{ chr(65 + $optIdx) }}
                            </span>
                            <span>{{ $optText }}</span>
                            @if($q->correct_index === $optIdx)
                                <span class="ml-auto text-[10px] text-emerald-700 font-bold">(Kunci Benar)</span>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="rounded-xl border border-[#f5d6e1] bg-[#fff7fa] p-3 text-xs text-slate-700">
                    <strong class="mb-0.5 block font-bold text-[#b84365]">Pembahasan Medis:</strong>
                    {{ $q->explanation }}
                </div>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-[#f0cbd8] bg-white px-5 py-10 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-[#fceded] text-[#de5187]">
                    <i data-lucide="file-question" class="h-6 w-6"></i>
                </span>
                <h3 class="mt-3 text-sm font-bold text-slate-800">Soal kuis tidak ditemukan</h3>
                <p class="mt-1 text-xs text-slate-500">Ubah filter pencarian atau tambahkan soal baru ke bank soal.</p>
            </div>
        @endforelse
    </div>

    <div class="pt-4">
        {{ $quizzes->links() }}
    </div>
</div>

<!-- Modal: Tambah Soal Quiz Baru -->
<div id="addQuizModal" class="{{ $createQuizErrors->any() ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4 backdrop-blur-xs">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 border border-slate-200 shadow-2xl relative">
        <button type="button" onclick="document.getElementById('addQuizModal').classList.add('hidden')" class="absolute right-5 top-5 text-slate-400 hover:text-slate-700">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <div class="mb-5 space-y-1">
            <h3 class="text-xl font-extrabold text-slate-900">Tambah Soal Quiz Baru</h3>
            <p class="text-xs text-slate-500">Masukkan pertanyaan edukatif, 4 pilihan, dan penjelasan ilmiah.</p>
        </div>

        <form action="{{ route('admin.quizzes.store') }}" method="POST" class="space-y-4">
            @csrf

            @if($createQuizErrors->any())
                <div class="rounded-xl border border-rose-200 bg-rose-50 p-3 text-xs text-rose-700">
                    <ul class="list-inside list-disc">
                        @foreach($createQuizErrors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Topik</label>
                <input name="category" value="{{ old('category') }}" list="quiz-categories" required maxlength="100" placeholder="Pilih atau masukkan kategori baru" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs focus:ring-2 focus:ring-rose-500">
                <datalist id="quiz-categories">
                    @foreach($categories as $category)
                        <option value="{{ $category }}">
                    @endforeach
                </datalist>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pertanyaan</label>
                <textarea name="question" rows="2" maxlength="2000" required placeholder="Tuliskan pertanyaan di sini..."
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">{{ old('question') }}</textarea>
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-700">4 Pilihan Jawaban</label>
                <div class="flex items-center gap-2">
                    <span class="w-5 text-center text-xs font-bold text-slate-500">A</span>
                    <input type="text" name="opt_0" value="{{ old('opt_0') }}" maxlength="500" required placeholder="Pilihan A" class="w-full px-3 py-1.5 border border-slate-200 rounded-xl text-xs">
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-5 text-center text-xs font-bold text-slate-500">B</span>
                    <input type="text" name="opt_1" value="{{ old('opt_1') }}" maxlength="500" required placeholder="Pilihan B" class="w-full px-3 py-1.5 border border-slate-200 rounded-xl text-xs">
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-5 text-center text-xs font-bold text-slate-500">C</span>
                    <input type="text" name="opt_2" value="{{ old('opt_2') }}" maxlength="500" required placeholder="Pilihan C" class="w-full px-3 py-1.5 border border-slate-200 rounded-xl text-xs">
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-5 text-center text-xs font-bold text-slate-500">D</span>
                    <input type="text" name="opt_3" value="{{ old('opt_3') }}" maxlength="500" required placeholder="Pilihan D" class="w-full px-3 py-1.5 border border-slate-200 rounded-xl text-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kunci Jawaban yang Benar</label>
                <select name="correct_index" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500 font-bold">
                    @foreach(range(0, 3) as $optionIndex)
                        <option value="{{ $optionIndex }}" @selected((int) old('correct_index', 0) === $optionIndex)>{{ chr(65 + $optionIndex) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Penjelasan Medis Dokter / Bidan</label>
                <textarea name="explanation" rows="2" maxlength="5000" required placeholder="Penjelasan ilmiah mengapa jawaban tersebut benar..."
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">{{ old('explanation') }}</textarea>
            </div>

            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="rounded border-slate-300 text-[#de5187]">
                Langsung tampilkan di kuis pengguna
            </label>

            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('addQuizModal').classList.add('hidden')"
                    class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-xs cursor-pointer">
                    Simpan Soal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
