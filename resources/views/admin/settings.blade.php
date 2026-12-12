@extends('layouts.admin')

@section('title', 'Pengaturan Sistem — Admin FemCare')
@section('page_title', 'Pengaturan Sistem')

@section('content')
<div class="space-y-5">
    <section class="rounded-2xl border border-rose-100 bg-rose-50/70 p-5">
        <h2 class="font-bold text-[#583050]">Konfigurasi platform</h2>
        <p class="mt-1 text-xs text-slate-600">Informasi dasar aplikasi yang sedang digunakan. Pengaturan sensitif tetap dikelola melalui konfigurasi server.</p>
    </section>

    <section class="grid gap-4 md:grid-cols-2">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-[#de5187]"><i data-lucide="heart" class="h-5 w-5"></i></span>
                <div><h2 class="text-sm font-bold text-slate-900">Identitas aplikasi</h2><p class="text-xs text-slate-500">Nama platform aktif</p></div>
            </div>
            <p class="mt-5 rounded-xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">{{ $settings['name'] }}</p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-purple-50 text-purple-600"><i data-lucide="languages" class="h-5 w-5"></i></span>
                <div><h2 class="text-sm font-bold text-slate-900">Bahasa</h2><p class="text-xs text-slate-500">Bahasa antarmuka aplikasi</p></div>
            </div>
            <p class="mt-5 rounded-xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">{{ $settings['locale'] }}</p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="clock-3" class="h-5 w-5"></i></span>
                <div><h2 class="text-sm font-bold text-slate-900">Zona waktu</h2><p class="text-xs text-slate-500">Zona waktu untuk jadwal dan aktivitas</p></div>
            </div>
            <p class="mt-5 rounded-xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">{{ $settings['timezone'] }}</p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="shield-check" class="h-5 w-5"></i></span>
                <div><h2 class="text-sm font-bold text-slate-900">Akses admin</h2><p class="text-xs text-slate-500">Area khusus pengelola platform</p></div>
            </div>
            <p class="mt-5 rounded-xl bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">Dilindungi autentikasi dan peran admin</p>
        </article>
    </section>
</div>
@endsection
