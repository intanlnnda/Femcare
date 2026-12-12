@extends('layouts.admin')

@section('title', 'Kelola Pengguna — Admin FemCare')
@section('page_title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <form action="{{ route('admin.users') }}" method="GET" class="flex-1 w-full sm:w-auto flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email pengguna..."
                class="w-full sm:max-w-md px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-rose-500">
            <button type="submit" class="px-4 py-2.5 bg-slate-900 text-white font-bold text-xs rounded-xl shadow-xs">Cari</button>
        </form>
        <span class="text-xs text-slate-500 font-semibold">{{ $users->total() }} Pengguna Terdaftar</span>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-6">ID & Nama</th>
                        <th class="py-3.5 px-6">Email & Telepon</th>
                        <th class="py-3.5 px-6">Peran</th>
                        <th class="py-3.5 px-6">Menyusui?</th>
                        <th class="py-3.5 px-6">Metode Aktif</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $user)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-4 px-6">
                                <span class="font-mono text-slate-400 block text-[11px]">#{{ $user->id }}</span>
                                <span class="font-bold text-slate-900 text-sm">{{ $user->name }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-slate-700 block">{{ $user->email }}</span>
                                <span class="text-slate-400 text-[11px]">{{ $user->phone ?: '-' }}</span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $user->role === 'admin' ? 'bg-slate-900 text-white' : ($user->role === 'expert' ? 'bg-purple-100 text-purple-800' : 'bg-emerald-100 text-emerald-800') }}">
                                    {{ $user->role === 'expert' ? 'Dokter / Bidan' : ($user->role === 'admin' ? 'Admin' : 'Pengguna') }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-semibold {{ $user->is_breastfeeding ? 'text-emerald-600' : 'text-slate-400' }}">
                                    {{ $user->is_breastfeeding ? 'Ya, Menyusui' : 'Tidak' }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <span class="text-slate-700 font-medium">{{ $user->current_kb ?: 'Belum diatur' }}</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                @if($user->role === 'user' && $user->id !== Auth::id())
                                    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold p-1 cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-400 italic">{{ $user->id === Auth::id() ? 'Akun Anda' : 'Kelola dari menu pakar' }}</span>
                                @endif
                            </td>
                        </tr>
                        @if($user->role === 'user')
                            <tr class="border-b border-slate-100">
                                <td colspan="6" class="px-6 pb-3">
                                    <details>
                                        <summary class="w-fit cursor-pointer list-none text-[11px] font-bold text-[#de5187] hover:text-[#b84365]">Ubah data pasien</summary>
                                        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="mt-4 grid gap-3 rounded-2xl bg-slate-50 p-4 sm:grid-cols-2 xl:grid-cols-3">
                                            @csrf
                                            @method('PUT')
                                            <label class="text-[11px] font-semibold text-slate-600">Nama
                                                <input name="name" value="{{ $user->name }}" required maxlength="255" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                            </label>
                                            <label class="text-[11px] font-semibold text-slate-600">Email
                                                <input name="email" type="email" value="{{ $user->email }}" required maxlength="255" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                            </label>
                                            <label class="text-[11px] font-semibold text-slate-600">Nomor telepon
                                                <input name="phone" type="tel" value="{{ $user->phone }}" maxlength="20" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                            </label>
                                            <label class="text-[11px] font-semibold text-slate-600">Usia
                                                <input name="age" type="number" value="{{ $user->age }}" min="15" max="100" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                            </label>
                                            <label class="text-[11px] font-semibold text-slate-600">Metode KB saat ini
                                                <input name="current_kb" value="{{ $user->current_kb }}" maxlength="255" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs">
                                            </label>
                                            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end xl:col-span-3">
                                                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                                                    <input type="checkbox" name="is_breastfeeding" value="1" @checked($user->is_breastfeeding) class="rounded border-slate-300 text-[#de5187] focus:ring-[#de5187]">
                                                    Sedang menyusui
                                                </label>
                                                <button type="submit" class="rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </details>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
