@extends('layouts.admin')

@section('title', 'Beranda Admin — FemCare')
@section('page_title', 'Beranda Admin')

@section('content')
@php($maxTrendCount = max(1, (int) collect($consultationTrend)->max('count')))

<div class="space-y-5">
    <section class="flex flex-col gap-4 rounded-2xl bg-gradient-to-r from-[#fff0f5] to-[#fce5ed] p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-[#b84365]">Ringkasan operasional platform</p>
            <h2 class="mt-1 text-xl font-extrabold text-[#583050]">Selamat datang, {{ Auth::user()->name }}</h2>
            <p class="mt-1 text-sm text-slate-600">Pantau konsultasi, konten edukasi, dan aktivitas FemCare dari satu tempat.</p>
        </div>
        <a href="{{ route('admin.bookings') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">
            Tinjau konsultasi
            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
        </a>
    </section>

    <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        @foreach([
            ['label' => 'Pengguna aktif', 'value' => $stats['active_users'], 'note' => 'Pengguna terdaftar', 'icon' => 'users-round', 'tone' => 'bg-rose-50 text-[#de5187]', 'href' => route('admin.users')],
            ['label' => 'Booking bulan ini', 'value' => $stats['monthly_bookings'], 'note' => 'Konsultasi tercatat', 'icon' => 'calendar-check', 'tone' => 'bg-purple-50 text-purple-600', 'href' => route('admin.bookings')],
            ['label' => 'Artikel aktif', 'value' => $stats['active_articles'], 'note' => 'Konten edukasi tersedia', 'icon' => 'book-open-text', 'tone' => 'bg-amber-50 text-amber-600', 'href' => route('admin.content')],
            ['label' => 'Bidan terverifikasi', 'value' => $stats['verified_experts'], 'note' => 'Profil aktif', 'icon' => 'user-round-check', 'tone' => 'bg-emerald-50 text-emerald-600', 'href' => route('admin.experts')],
        ] as $metric)
            <a href="{{ $metric['href'] }}" class="flex min-w-0 items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-[#de5187]/40 hover:shadow-md sm:p-5">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-slate-500">{{ $metric['label'] }}</p>
                    <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($metric['value'], 0, ',', '.') }}</p>
                    <p class="mt-1 text-[10px] text-slate-400">{{ $metric['note'] }}</p>
                </div>
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $metric['tone'] }}">
                    <i data-lucide="{{ $metric['icon'] }}" class="h-5 w-5"></i>
                </span>
            </a>
        @endforeach
    </section>

    <section class="grid gap-4 xl:grid-cols-[minmax(0,1.7fr)_minmax(280px,0.9fr)]">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" x-data="{ chartMode: 'area' }">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-bold text-slate-900">Tren konsultasi</h3>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-100 bg-rose-50 px-2.5 py-0.5 text-[11px] font-bold text-[#b84365]">
                            <i data-lucide="calendar" class="h-3 w-3"></i>
                            Minggu ini: {{ $trendDateRange ?? '7 hari terakhir' }}
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">Booking konsultasi harian selama 7 hari terakhir ({{ $trendDateRange ?? 'Minggu ini' }})</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="inline-flex rounded-xl border border-rose-200/80 bg-rose-50/60 p-0.5">
                        <button type="button" @click="chartMode = 'area'" :class="chartMode === 'area' ? 'bg-[#de5187] text-white shadow-2xs' : 'text-slate-600 hover:text-[#b84365]'" class="cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-bold transition">
                            Kurva Pink
                        </button>
                        <button type="button" @click="chartMode = 'bar'" :class="chartMode === 'bar' ? 'bg-[#de5187] text-white shadow-2xs' : 'text-slate-600 hover:text-[#b84365]'" class="cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-bold transition">
                            Balok
                        </button>
                    </div>
                    <a href="{{ route('admin.statistics') }}" class="text-xs font-bold text-[#de5187] hover:underline">Lihat statistik</a>
                </div>
            </div>

            <!-- TAMPILAN 1: GRAFIK AREA KURVA PINK (DEFAULT) -->
            <div x-show="chartMode === 'area'" class="mt-5 space-y-3">
                <div class="relative w-full overflow-hidden rounded-2xl border border-rose-100/70 bg-gradient-to-b from-[#fff2f6]/70 via-[#fff8fa]/40 to-white p-3 sm:p-4">
                    <svg viewBox="0 0 700 160" class="h-44 w-full overflow-visible" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="pinkAreaGradientDash" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#de5187" stop-opacity="0.42" />
                                <stop offset="60%" stop-color="#f4c3d3" stop-opacity="0.16" />
                                <stop offset="100%" stop-color="#ffffff" stop-opacity="0.0" />
                            </linearGradient>
                            <filter id="pinkGlow" x="-20%" y="-20%" width="140%" height="140%">
                                <feDropShadow dx="0" dy="2" stdDeviation="3" flood-color="#de5187" flood-opacity="0.25" />
                            </filter>
                        </defs>

                        <!-- Garis grid horizontal referensi -->
                        <line x1="30" y1="30" x2="670" y2="30" stroke="#fce7ef" stroke-width="1" stroke-dasharray="4 4" />
                        <line x1="30" y1="78" x2="670" y2="78" stroke="#fce7ef" stroke-width="1" stroke-dasharray="4 4" />
                        <line x1="30" y1="125" x2="670" y2="125" stroke="#f3d5df" stroke-width="1.2" />

                        <!-- Area bergradasi pink -->
                        @if(!empty($trendPaths['area']))
                            <path d="{{ $trendPaths['area'] }}" fill="url(#pinkAreaGradientDash)" />
                        @endif

                        <!-- Garis kurva utama warna pink -->
                        @if(!empty($trendPaths['line']))
                            <path d="{{ $trendPaths['line'] }}" fill="none" stroke="#de5187" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" filter="url(#pinkGlow)" />
                        @endif

                        <!-- Titik data dan label angka pada kurva -->
                        @foreach($consultationTrend as $point)
                            <g class="cursor-pointer transition-transform hover:scale-110">
                                <!-- Lingkaran titik kurva -->
                                <circle cx="{{ $point['x'] ?? 50 }}" cy="{{ $point['y'] ?? 125 }}" r="{{ !empty($point['is_today']) ? 6.5 : 5 }}" fill="{{ !empty($point['is_today']) ? '#b84365' : '#de5187' }}" stroke="#ffffff" stroke-width="2.5" />

                                <!-- Badge angka di atas titik -->
                                <g transform="translate({{ $point['x'] ?? 50 }}, {{ max(16, ($point['y'] ?? 125) - 13) }})">
                                    <rect x="-13" y="-12" width="26" height="15" rx="7.5" fill="{{ !empty($point['is_today']) ? '#b84365' : '#ffffff' }}" stroke="{{ !empty($point['is_today']) ? '#b84365' : '#f4c3d3' }}" stroke-width="1.2" />
                                    <text x="0" y="-1" text-anchor="middle" font-size="9.5" font-weight="800" fill="{{ !empty($point['is_today']) ? '#ffffff' : '#b84365' }}">{{ $point['count'] }}</text>
                                </g>
                            </g>
                        @endforeach
                    </svg>

                    <!-- Tanggal dan Hari di bawah grafik kurva -->
                    <div class="mt-2 grid grid-cols-7 gap-1 border-t border-rose-100/80 pt-2.5 text-center">
                        @foreach($consultationTrend as $point)
                            <div class="flex flex-col items-center">
                                <span class="text-[11px] font-bold {{ !empty($point['is_today']) ? 'text-[#b84365]' : 'text-slate-700' }}">{{ $point['label'] }}</span>
                                <span class="text-[9px] font-medium {{ !empty($point['is_today']) ? 'font-semibold text-[#de5187]' : 'text-slate-400' }}">{{ $point['date'] }}</span>
                                @if(!empty($point['is_today']))
                                    <span class="mt-0.5 rounded bg-rose-100 px-1 py-0.5 text-[8px] font-extrabold text-[#b84365]">Hari ini</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- TAMPILAN 2: GRAFIK BALOK CAPSULE PINK -->
            <div x-show="chartMode === 'bar'" style="display: none;" class="mt-5 space-y-3">
                <div class="rounded-2xl border border-rose-100/70 bg-[#fffafd] p-4">
                    <div class="flex h-44 items-end justify-between gap-2 px-1 pb-2">
                        @foreach($consultationTrend as $point)
                            <div class="flex h-full flex-1 flex-col items-center justify-end gap-1.5">
                                <span class="text-[10px] font-bold {{ !empty($point['is_today']) ? 'text-[#b84365]' : 'text-slate-600' }}">{{ $point['count'] }}</span>
                                <div class="relative flex h-28 w-full max-w-10 items-end justify-center rounded-full bg-rose-50/90 p-0.5">
                                    <span title="{{ $point['full_date'] ?? $point['date'] }}: {{ $point['count'] }} booking" class="w-full rounded-full transition-all {{ $loop->last || !empty($point['is_today']) ? 'bg-gradient-to-t from-[#b84365] to-[#de5187]' : 'bg-gradient-to-t from-[#de5187] to-[#f4a0be] hover:from-[#c93f73] hover:to-[#e88aa9]' }}" style="height: {{ $point['count'] > 0 ? max(16, (int) round($point['count'] / $maxTrendCount * 100)) : 8 }}%"></span>
                                </div>
                                <div class="flex flex-col items-center text-center leading-tight">
                                    <span class="text-[11px] font-bold {{ !empty($point['is_today']) ? 'text-[#b84365]' : 'text-slate-700' }}">{{ $point['label'] }}</span>
                                    <span class="text-[9px] font-medium {{ !empty($point['is_today']) ? 'font-semibold text-[#de5187]' : 'text-slate-400' }}">{{ $point['date'] }}</span>
                                    @if(!empty($point['is_today']))
                                        <span class="mt-0.5 rounded bg-rose-100 px-1 py-0.5 text-[8px] font-extrabold text-[#b84365]">Hari ini</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-bold text-slate-900">Menunggu peninjauan</h3>
                    <p class="mt-1 text-xs text-slate-500">Booking yang perlu ditindaklanjuti</p>
                </div>
                <a href="{{ route('admin.bookings') }}" class="shrink-0 text-xs font-bold text-[#de5187] hover:underline">Lihat semua</a>
            </div>

            <div class="mt-4 divide-y divide-slate-100">
                @forelse($pendingReviews as $booking)
                    <a href="{{ route('admin.bookings') }}" class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-slate-800">{{ $booking->patient_name }}</p>
                            <p class="mt-1 truncate text-[10px] text-slate-500">{{ $booking->expert?->name ?? 'Bidan belum ditentukan' }} · {{ $booking->booking_date->isoFormat('D MMM') }}</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-amber-50 px-2 py-1 text-[9px] font-bold text-amber-700">Tinjau</span>
                    </a>
                @empty
                    <p class="py-6 text-center text-xs text-slate-400">Tidak ada booking yang menunggu peninjauan.</p>
                @endforelse
            </div>
        </article>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-slate-900">Aktivitas terbaru</h3>
                <p class="mt-1 text-xs text-slate-500">Pembaruan terbaru di platform</p>
            </div>
            <a href="{{ route('admin.bookings') }}" class="text-xs font-bold text-[#de5187] hover:underline">Lihat semua</a>
        </div>

        <div class="mt-4 divide-y divide-slate-100">
            @forelse($recentActivities as $activity)
                <div class="flex items-center justify-between gap-4 py-3 first:pt-0 last:pb-0">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-[#de5187]">
                            <i data-lucide="{{ $activity['icon'] }}" class="h-4 w-4"></i>
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-slate-800">{{ $activity['title'] }}</p>
                            <p class="mt-1 truncate text-[10px] text-slate-500">{{ $activity['description'] }}</p>
                        </div>
                    </div>
                    <time class="shrink-0 text-[10px] text-slate-400">{{ $activity['occurred_at']->isoFormat('D MMM, HH:mm') }}</time>
                </div>
            @empty
                <p class="py-6 text-center text-xs text-slate-400">Belum ada aktivitas booking.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
