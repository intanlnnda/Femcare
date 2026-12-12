@extends('layouts.member')

@section('title', 'Beranda — FemCare')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">
    <section>
        <p class="text-xs font-semibold text-[#de5187]">Beranda FemCare</p>
        <h1 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">Halo, {{ $user->name }} 👋</h1>
        <p class="mt-1 text-sm text-slate-500">Karena setiap wanita berhak mendapatkan pilihan terbaik</p>
    </section>

    <section class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-r from-[#fff0f5] to-[#fbe6ee] px-5 py-5 sm:px-7 sm:py-6">
        <div class="grid items-center gap-4 sm:grid-cols-[minmax(0,1fr)_180px]">
            <div class="space-y-3">
                <h2 class="text-xl font-extrabold text-slate-800 sm:text-2xl">Mulai Tes Kecocokan KB</h2>
                <p class="max-w-lg text-sm leading-relaxed text-slate-600">Temukan metode KB yang paling sesuai dengan kebutuhan dan preferensimu.</p>
                <a href="{{ route('assessment.index') }}" class="inline-flex items-center gap-2 rounded-full bg-[#de5187] px-5 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">
                    Mulai Tes
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </a>
            </div>
            <div class="hidden items-center justify-center sm:flex">
                <img src="{{ asset('images/auth-woman-hero.png') }}" alt="" class="h-36 w-36 object-contain pointer-events-none select-none">
            </div>
        </div>
    </section>

    <section class="space-y-3">
        <h2 class="text-base font-bold text-slate-800">Fitur Utama</h2>
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach([
                ['title' => 'Smart KB', 'description' => 'Tes & Perbandingan', 'icon' => 'clipboard-check', 'route' => 'assessment.index'],
                ['title' => 'Informasi KB', 'description' => 'Pelajari lebih lanjut', 'icon' => 'book-open', 'route' => 'methods.index'],
                ['title' => 'Quiz KB', 'description' => 'Uji pengetahuanmu', 'icon' => 'help-circle', 'route' => 'quiz.index'],
                ['title' => 'Konsultasi', 'description' => 'Chat / Booking', 'icon' => 'messages-square', 'route' => 'consultation.index'],
            ] as $feature)
                <a href="{{ route($feature['route']) }}" class="group rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm transition hover:border-[#de5187]/40 hover:shadow-md sm:p-5">
                    <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-[#fcedf2] text-[#de5187]">
                        <i data-lucide="{{ $feature['icon'] }}" class="h-5 w-5"></i>
                    </span>
                    <h3 class="mt-3 text-sm font-bold text-slate-800 group-hover:text-[#b84365]">{{ $feature['title'] }}</h3>
                    <p class="mt-1 text-[11px] text-slate-500">{{ $feature['description'] }}</p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="mb-4 flex items-center justify-between gap-3">
            <h2 class="text-base font-bold text-slate-800">Jadwal Terdekat</h2>
            <a href="{{ $activeBooking ? route('consultation.my-bookings') : route('schedules.index') }}" class="inline-flex shrink-0 items-center gap-1 text-xs font-bold text-[#de5187] hover:text-[#b84365]">
                Lihat Semua
                <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
            </a>
        </div>

        @if($activeBooking)
            <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fcedf2] text-[#de5187]">
                        <i data-lucide="calendar-days" class="h-5 w-5"></i>
                    </span>
                    <div class="min-w-0">
                        <h3 class="truncate text-sm font-bold text-slate-800">Konsultasi KB</h3>
                        <p class="mt-1 text-xs text-slate-500">{{ $activeBooking->booking_date->isoFormat('D MMM Y') }} · {{ $activeBooking->booking_time }}</p>
                    </div>
                </div>
                @if($activeBooking->expert)
                    <div class="flex shrink-0 items-center gap-2">
                        @if($activeBooking->expert->photo_url)
                            <img src="{{ $activeBooking->expert->photo_url }}" alt="" class="h-8 w-8 rounded-full object-cover">
                        @endif
                        <span class="hidden text-xs font-semibold text-slate-700 sm:inline">{{ $activeBooking->expert->name }}</span>
                    </div>
                @endif
            </div>
        @elseif($upcomingSchedules->isNotEmpty())
            @php($schedule = $upcomingSchedules->first())
            <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#fcedf2] text-[#de5187]">
                        <i data-lucide="calendar-days" class="h-5 w-5"></i>
                    </span>
                    <div class="min-w-0">
                        <h3 class="truncate text-sm font-bold text-slate-800">{{ $schedule->title }}</h3>
                        <p class="mt-1 text-xs text-slate-500">{{ $schedule->schedule_date->isoFormat('D MMM Y') }}@if($schedule->schedule_time) · {{ \Illuminate\Support\Str::substr($schedule->schedule_time, 0, 5) }}@endif</p>
                    </div>
                </div>
                <span class="shrink-0 rounded-full bg-[#fcedf2] px-3 py-1.5 text-[10px] font-semibold text-[#b84365]">Pengingat KB</span>
            </div>
        @else
            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-5 py-7 text-center">
                <p class="text-sm font-bold text-slate-800">Belum ada jadwal terdekat</p>
                <a href="{{ route('schedules.index') }}" class="mt-2 inline-flex text-xs font-bold text-[#de5187] hover:underline">Atur jadwal pengingat</a>
            </div>
        @endif
    </section>
</div>
@endsection
