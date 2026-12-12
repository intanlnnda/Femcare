@extends('layouts.admin')

@section('title', 'Kelola Metode KB — Admin FemCare')
@section('page_title', 'Konten Edukasi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-xs text-slate-500">Kelola master data metode kontrasepsi dan parameter aturan sistem pakar Smart KB.</p>
            <div class="mt-1 flex items-center gap-3 text-xs">
                <a href="{{ route('admin.smart-kb') }}" class="font-bold text-[#de5187] hover:underline flex items-center gap-1">
                    <i data-lucide="brain" class="w-3.5 h-3.5"></i> Riwayat Smart KB
                </a>
                <span class="text-slate-300">·</span>
                <a href="{{ route('admin.comparison') }}" class="font-bold text-slate-600 hover:text-[#b84365] flex items-center gap-1">
                    <i data-lucide="arrow-left-right" class="w-3.5 h-3.5"></i> Perbandingan Metode
                </a>
            </div>
        </div>
        <button onclick="document.getElementById('addMethodModal').classList.remove('hidden')" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Metode Baru</span>
        </button>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-6">Nama Metode</th>
                        <th class="py-3.5 px-6">Kategori</th>
                        <th class="py-3.5 px-6">Tipe Hormon</th>
                        <th class="py-3.5 px-6">Durasi</th>
                        <th class="py-3.5 px-6">Efektivitas</th>
                        <th class="py-3.5 px-6">Aman Menyusui?</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($methods as $method)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-4 px-6 font-bold text-slate-900">
                                {{ $method->name }}
                            </td>
                            <td class="py-4 px-6 text-slate-600">
                                {{ $method->category }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-0.5 rounded-full font-bold text-[10px] {{ $method->is_hormonal ? 'bg-purple-100 text-purple-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $method->is_hormonal ? 'Hormonal' : 'Non-Hormon' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-medium text-slate-800">
                                {{ $method->duration_label }}
                            </td>
                            <td class="py-4 px-6 font-extrabold text-rose-600">
                                {{ $method->effectiveness_rate }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold {{ $method->breastfeeding_safe ? 'text-emerald-600' : 'text-slate-400' }}">
                                    {{ $method->breastfeeding_safe ? 'Ya' : 'Tidak' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <details class="mb-3 text-left">
                                    <summary class="cursor-pointer list-none text-xs font-bold text-[#de5187] hover:text-[#b84365]">Edit</summary>
                                    <form action="{{ route('admin.methods.update', $method->id) }}" method="POST" class="mt-3 min-w-72 space-y-3 rounded-2xl bg-slate-50 p-4 text-left sm:min-w-[34rem]">
                                        @csrf
                                        @method('PUT')
                                        <div class="grid gap-3 sm:grid-cols-2">
                                            <label class="text-[11px] font-semibold text-slate-600 sm:col-span-2">Nama metode
                                                <input name="name" value="{{ $method->name }}" required maxlength="150" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                            </label>
                                            <label class="text-[11px] font-semibold text-slate-600">Kategori
                                                <input name="category" value="{{ $method->category }}" required maxlength="100" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                            </label>
                                            <label class="text-[11px] font-semibold text-slate-600">Durasi
                                                <input name="duration_label" value="{{ $method->duration_label }}" required maxlength="100" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                            </label>
                                            <label class="text-[11px] font-semibold text-slate-600">Efektivitas
                                                <input name="effectiveness_rate" value="{{ $method->effectiveness_rate }}" required maxlength="50" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                            </label>
                                            <div class="grid gap-2 sm:grid-cols-2">
                                                <label class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-600">
                                                    <input type="checkbox" name="is_hormonal" value="1" @checked($method->is_hormonal) class="rounded border-slate-300 text-[#de5187]"> Hormonal
                                                </label>
                                                <label class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-600">
                                                    <input type="checkbox" name="breastfeeding_safe" value="1" @checked($method->breastfeeding_safe) class="rounded border-slate-300 text-[#de5187]"> Aman menyusui
                                                </label>
                                                <label class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-600">
                                                    <input type="checkbox" name="is_popular" value="1" @checked($method->is_popular) class="rounded border-slate-300 text-[#de5187]"> Metode populer
                                                </label>
                                                <label class="inline-flex items-center gap-2 text-[11px] font-semibold text-slate-600">
                                                    <input type="checkbox" name="is_active" value="1" @checked($method->is_active) class="rounded border-slate-300 text-[#de5187]"> Tampilkan di katalog
                                                </label>
                                            </div>
                                            <label class="text-[11px] font-semibold text-slate-600 sm:col-span-2">Ringkasan
                                                <textarea name="short_summary" rows="2" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">{{ $method->short_summary }}</textarea>
                                            </label>
                                            <label class="text-[11px] font-semibold text-slate-600 sm:col-span-2">Cara kerja
                                                <textarea name="how_it_works" rows="3" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">{{ $method->how_it_works }}</textarea>
                                            </label>
                                        </div>
                                        <button type="submit" class="rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">Simpan Perubahan</button>
                                    </form>
                                </details>
                                <form action="{{ route('admin.methods.delete', $method->id) }}" method="POST" onsubmit="return confirm('Hapus metode ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold p-1 cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $methods->links() }}
        </div>
    </div>
</div>

<!-- Modal: Tambah Metode KB Baru -->
<div id="addMethodModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 border border-slate-200 shadow-2xl relative">
        <button onclick="document.getElementById('addMethodModal').classList.add('hidden')" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 cursor-pointer">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <div class="mb-5 space-y-1">
            <h3 class="text-xl font-extrabold text-slate-900">Tambah Metode KB Baru</h3>
            <p class="text-xs text-slate-500">Tambahkan opsi kontrasepsi ke ensiklopedia FemCare.</p>
        </div>

        <form action="{{ route('admin.methods.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Metode</label>
                <input type="text" name="name" required placeholder="Contoh: Diafragma Serviks"
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                    <select name="category" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                        <option value="IUD / AKDR">IUD / AKDR</option>
                        <option value="Implan / Susuk">Implan / Susuk</option>
                        <option value="Suntik KB">Suntik KB</option>
                        <option value="Pil KB">Pil KB</option>
                        <option value="Kondom">Kondom</option>
                        <option value="Kontrasepsi Mantap">Kontrasepsi Mantap</option>
                        <option value="Metode Alami">Metode Alami</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Durasi Efektif</label>
                    <input type="text" name="duration_label" required placeholder="Misal: 1 Tahun / Sekali Pakai"
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tingkat Efektivitas</label>
                    <input type="text" name="effectiveness_rate" value="98.5%" required
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                </div>
                <div class="flex items-center gap-4 pt-4">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                        <input type="checkbox" name="is_hormonal" value="1" class="rounded text-rose-600">
                        <span>Hormonal</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                        <input type="checkbox" name="breastfeeding_safe" value="1" checked class="rounded text-rose-600">
                        <span>Aman ASI</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Singkat</label>
                <textarea name="short_summary" rows="2" required placeholder="Deskripsi ringkas 1-2 kalimat..."
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Cara Kerja</label>
                <textarea name="how_it_works" rows="2" required placeholder="Mekanisme pencegahan sperma atau ovulasi..."
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500"></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('addMethodModal').classList.add('hidden')"
                    class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-xs cursor-pointer">
                    Simpan Metode
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
