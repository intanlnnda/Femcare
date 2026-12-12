@extends('layouts.member')

@section('title', 'Profil Saya — FemCare')
@section('page_title', 'Pengaturan Profil')
@section('page_subtitle', 'Perbarui informasi akun dan preferensi kesehatan Anda')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <section class="rounded-3xl border border-[#f5d6e1] bg-gradient-to-br from-[#fff4f7] via-[#fceaf0] to-[#f8dce7] p-6 sm:p-8">
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#b84365]">Profil FemCare</p>
        <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">Data diri dan preferensi kesehatan</h2>
        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-600">Perubahan informasi ini membantu FemCare menampilkan pengingat dan pengalaman yang lebih sesuai untuk Anda.</p>
    </section>

    <form action="{{ route('profile.update') }}" method="POST" class="space-y-6 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7">
        @csrf
        @method('PATCH')

        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#de5187]">Informasi akun</p>
            <h3 class="mt-1 text-lg font-bold text-slate-800">Data Diri</h3>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="mb-1.5 block text-xs font-bold text-slate-700">Nama lengkap</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                @error('name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="mb-1.5 block text-xs font-bold text-slate-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                @error('email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="phone" class="mb-1.5 block text-xs font-bold text-slate-700">Nomor telepon</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="20" autocomplete="tel" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                @error('phone')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="age" class="mb-1.5 block text-xs font-bold text-slate-700">Usia</label>
                <input id="age" type="number" name="age" value="{{ old('age', $user->age) }}" min="15" max="100" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                @error('age')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="border-t border-slate-100 pt-5">
            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#de5187]">Preferensi kesehatan</p>
            <h3 class="mt-1 text-lg font-bold text-slate-800">Informasi KB</h3>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="current_kb" class="mb-1.5 block text-xs font-bold text-slate-700">Metode KB saat ini</label>
                <input id="current_kb" name="current_kb" value="{{ old('current_kb', $user->current_kb) }}" maxlength="255" placeholder="Contoh: Pil KB, IUD, atau belum menggunakan" class="w-full rounded-xl border border-slate-200 px-3.5 py-3 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                @error('current_kb')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>
            <label class="flex items-center gap-3 rounded-xl border border-slate-200 p-4 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="is_breastfeeding" value="1" @checked(old('is_breastfeeding', $user->is_breastfeeding)) class="h-4 w-4 rounded border-slate-300 text-[#de5187] focus:ring-[#de5187]">
                Saya sedang menyusui
            </label>
        </div>

        <div class="border-t border-slate-100 pt-5">
            <label class="flex items-start gap-3 rounded-xl border border-slate-200 p-4 text-sm text-slate-700">
                <input type="checkbox" name="education_notifications_enabled" value="1" @checked(old('education_notifications_enabled', $user->education_notifications_enabled)) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#de5187] focus:ring-[#de5187]">
                <span>
                    <span class="block font-semibold">Terima notifikasi edukasi KB</span>
                    <span class="mt-1 block text-xs leading-relaxed text-slate-500">FemCare dapat mengirimkan artikel dan informasi edukasi terbaru melalui notifikasi dalam aplikasi.</span>
                </span>
            </label>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-50">Kembali</a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#de5187] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#c93f73]">
                <i data-lucide="save" class="h-4 w-4"></i>
                Simpan Profil
            </button>
        </div>
    </form>
</div>
@endsection
