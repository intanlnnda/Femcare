@extends('layouts.admin')

@section('title', 'Kelola Pakar Medis — Admin FemCare')
@section('page_title', 'Data Bidan')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-500">Kelola direktori dokter spesialis dan bidan yang terhubung di platform FemCare.</p>
        <button onclick="document.getElementById('addExpertModal').classList.remove('hidden')" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Pakar Medis</span>
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($experts as $exp)
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-start gap-4 mb-3">
                        <img src="{{ $exp->photo_url }}" alt="{{ $exp->name }}" onerror="this.onerror=null; this.src='{{ asset('images/experts/dr-anisa.jpg') }}';" class="w-16 h-16 rounded-2xl object-cover border border-rose-100 shadow-xs">
                        <div>
                            <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-md {{ str_contains($exp->role_type, 'Dokter') ? 'bg-purple-100 text-purple-800' : 'bg-pink-100 text-pink-800' }}">
                                {{ $exp->role_type }}
                            </span>
                            <h3 class="font-bold text-base text-slate-900 mt-1 leading-snug">{{ $exp->name }}</h3>
                            <div class="text-[11px] text-slate-500">{{ $exp->title }}</div>
                        </div>
                    </div>

                    <div class="space-y-1.5 text-xs text-slate-600 bg-slate-50 p-3 rounded-2xl">
                        <div><strong>SIP:</strong> {{ $exp->sip_number ?: '-' }}</div>
                        <div><strong>Klinik:</strong> {{ $exp->clinic_name }}</div>
                        <div><strong>Lokasi:</strong> {{ $exp->location }}</div>
                        <div><strong>Email Login:</strong> {{ $exp->user?->email ?? 'Akun belum terhubung' }}</div>
                        <div><strong>Tarif:</strong> Rp {{ number_format($exp->consultation_fee, 0, ',', '.') }}</div>
                        <div><strong>Jadwal:</strong> {{ $exp->schedule_days }} ({{ $exp->available_hours }})</div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs font-bold text-amber-500 flex items-center gap-1">
                        <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i> {{ $exp->rating }} ({{ $exp->reviews_count }} ulasan)
                    </span>

                    <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $exp->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ $exp->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <details class="border-t border-slate-100 pt-3">
                    <summary class="cursor-pointer list-none text-xs font-bold text-[#de5187] hover:text-[#b84365]">Edit profil dan akun</summary>
                    <form action="{{ route('admin.experts.update', $exp->id) }}" method="POST" class="mt-4 space-y-3 rounded-2xl bg-slate-50 p-4">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="text-[11px] font-semibold text-slate-600">Nama
                                <input name="name" value="{{ $exp->name }}" required maxlength="150" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                            </label>
                            <label class="text-[11px] font-semibold text-slate-600">Profesi
                                <select name="role_type" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                    @foreach(['Dokter Sp.OG', 'Bidan Delima', 'Konselor KB'] as $roleType)
                                        <option value="{{ $roleType }}" @selected($exp->role_type === $roleType)>{{ $roleType }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="text-[11px] font-semibold text-slate-600 sm:col-span-2">Gelar / spesialisasi
                                <input name="title" value="{{ $exp->title }}" required maxlength="150" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                            </label>
                            @if($exp->user)
                                <label class="text-[11px] font-semibold text-slate-600">Email login
                                    <input name="email" type="email" value="{{ $exp->user->email }}" required maxlength="255" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                </label>
                                <label class="text-[11px] font-semibold text-slate-600">Nomor telepon
                                    <input name="phone" type="tel" value="{{ $exp->user->phone }}" maxlength="20" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                </label>
                            @endif
                            <label class="text-[11px] font-semibold text-slate-600">Nomor SIP / STR
                                <input name="sip_number" value="{{ $exp->sip_number }}" maxlength="100" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                            </label>
                            <label class="text-[11px] font-semibold text-slate-600">Klinik / rumah sakit
                                <input name="clinic_name" value="{{ $exp->clinic_name }}" required maxlength="150" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                            </label>
                            <label class="text-[11px] font-semibold text-slate-600">Lokasi
                                <input name="location" value="{{ $exp->location }}" required maxlength="150" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                            </label>
                            <label class="text-[11px] font-semibold text-slate-600">Pengalaman (tahun)
                                <input name="experience_years" type="number" value="{{ $exp->experience_years }}" min="0" max="80" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                            </label>
                            <label class="text-[11px] font-semibold text-slate-600">Tarif konsultasi (Rp)
                                <input name="consultation_fee" type="number" value="{{ $exp->consultation_fee }}" min="0" required class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                            </label>
                            <label class="text-[11px] font-semibold text-slate-600">Hari praktik
                                <input name="schedule_days" value="{{ $exp->schedule_days }}" required maxlength="150" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                            </label>
                            <label class="text-[11px] font-semibold text-slate-600">Jam praktik
                                <input name="available_hours" value="{{ $exp->available_hours }}" required maxlength="100" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                            </label>
                            <label class="text-[11px] font-semibold text-slate-600 sm:col-span-2">Biografi
                                <textarea name="bio" rows="3" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">{{ $exp->bio }}</textarea>
                            </label>
                        </div>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                                <input type="checkbox" name="is_active" value="1" @checked($exp->is_active) class="rounded border-slate-300 text-[#de5187] focus:ring-[#de5187]">
                                Tampilkan di direktori konsultasi
                            </label>
                            <button type="submit" class="rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">Simpan Profil</button>
                        </div>
                    </form>
                </details>

                <form action="{{ route('admin.experts.delete', $exp->id) }}" method="POST" onsubmit="return confirm('Hapus profil ini? Riwayat yang masih memiliki konsultasi hanya dapat dinonaktifkan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-800">Hapus Profil</button>
                </form>
            </div>
        @endforeach
    </div>

    <div class="pt-4">
        {{ $experts->links() }}
    </div>
</div>

<!-- Modal: Tambah Pakar Baru -->
<div id="addExpertModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg max-h-[90vh] w-full overflow-y-auto p-6 sm:p-8 border border-slate-200 shadow-2xl relative">
        <button onclick="document.getElementById('addExpertModal').classList.add('hidden')" class="absolute top-5 right-5 text-slate-400 hover:text-slate-700 cursor-pointer">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <div class="mb-5 space-y-1">
            <h3 class="text-xl font-extrabold text-slate-900">Tambah Pakar Medis Baru</h3>
            <p class="text-xs text-slate-500">Daftarkan dokter atau bidan berlisensi.</p>
        </div>

        <form action="{{ route('admin.experts.store') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap & Gelar</label>
                    <input type="text" name="name" required placeholder="dr. Citra Melati, Sp.OG"
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Peran / Profesi</label>
                    <select name="role_type" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                        <option value="Dokter Sp.OG">Dokter Sp.OG</option>
                        <option value="Bidan Delima">Bidan Delima</option>
                        <option value="Konselor KB">Konselor KB</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Sub-Spesialis / Gelar Lengkap</label>
                <input type="text" name="title" required placeholder="Spesialis Obstetri & Ginekologi"
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
            </div>

            <div class="rounded-2xl border border-purple-100 bg-purple-50/60 p-4">
                <p class="mb-3 text-xs font-bold text-purple-900">Akun Login Dokter / Bidan</p>
                <div class="grid grid-cols-2 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Login</label>
                        <input type="email" name="email" required autocomplete="off" placeholder="nama@klinik.id"
                            class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Telepon</label>
                        <input type="tel" name="phone" autocomplete="off" placeholder="08xxxxxxxxxx"
                            class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Password Awal</label>
                        <input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter"
                            class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor SIP/STR</label>
                    <input type="text" name="sip_number" placeholder="SIP.503/442.1/..."
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Biaya Konsultasi (Rp)</label>
                    <input type="number" name="consultation_fee" value="75000" required
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Klinik / RS</label>
                    <input type="text" name="clinic_name" required placeholder="RSIA Bunda Sehat"
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi</label>
                    <input type="text" name="location" required placeholder="Jakarta Selatan / Online"
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pengalaman (Tahun)</label>
                    <input type="number" name="experience_years" value="5" required
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Hari Praktik</label>
                    <input type="text" name="schedule_days" value="Senin - Jumat" required
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jam Praktik</label>
                    <input type="text" name="available_hours" value="09:00 - 17:00 WIB" required
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Biografi Singkat</label>
                <textarea name="bio" rows="2" placeholder="Fokus pada kesehatan reproduksi, pemasangan IUD/Implan..."
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500"></textarea>
            </div>

            <div class="pt-3 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('addExpertModal').classList.add('hidden')"
                    class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-xs cursor-pointer">
                    Simpan Data Pakar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
