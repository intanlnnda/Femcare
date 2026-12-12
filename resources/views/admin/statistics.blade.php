@extends('layouts.admin')

@section('title', 'Statistik — Admin FemCare')
@section('page_title', 'Statistik')

@section('content')
@php($maxTrendCount = max(1, (int) collect($consultationTrend)->max('count')))

<div class="space-y-5">
    <section class="rounded-2xl border border-rose-100 bg-rose-50/70 p-5">
        <h2 class="font-bold text-[#583050]">Statistik penggunaan platform</h2>
        <p class="mt-1 text-xs text-slate-600">Aktivitas konsultasi, tes Smart KB, dan kuis yang tercatat.</p>
    </section>

    <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        @foreach([
            ['label' => 'Kuis dikerjakan', 'value' => $stats['quiz_attempts']],
            ['label' => 'Tes Smart KB', 'value' => $stats['assessment_results']],
            ['label' => 'Total booking', 'value' => $stats['total_bookings']],
            ['label' => 'Bidan aktif', 'value' => $stats['active_experts']],
        ] as $stat)
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-slate-500">{{ $stat['label'] }}</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($stat['value'], 0, ',', '.') }}</p>
            </article>
        @endforeach
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" x-data="{ chartMode: 'area' }">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="font-bold text-slate-900">Tren konsultasi</h2>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-100 bg-rose-50 px-2.5 py-0.5 text-[11px] font-bold text-[#b84365]">
                        <i data-lucide="calendar" class="h-3 w-3"></i>
                        Minggu ini: {{ $trendDateRange ?? '7 hari terakhir' }}
                    </span>
                </div>
                <p class="mt-1 text-xs text-slate-500">Jumlah booking harian selama 7 hari terakhir ({{ $trendDateRange ?? 'Minggu ini' }})</p>
            </div>
            <div class="inline-flex rounded-xl border border-rose-200/80 bg-rose-50/60 p-0.5">
                <button type="button" @click="chartMode = 'area'" :class="chartMode === 'area' ? 'bg-[#de5187] text-white shadow-2xs' : 'text-slate-600 hover:text-[#b84365]'" class="cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-bold transition">
                    Kurva Pink
                </button>
                <button type="button" @click="chartMode = 'bar'" :class="chartMode === 'bar' ? 'bg-[#de5187] text-white shadow-2xs' : 'text-slate-600 hover:text-[#b84365]'" class="cursor-pointer rounded-lg px-2.5 py-1 text-[11px] font-bold transition">
                    Balok
                </button>
            </div>
        </div>

        <!-- TAMPILAN 1: GRAFIK AREA KURVA PINK -->
        <div x-show="chartMode === 'area'" class="mt-5 space-y-3">
            <div class="relative w-full overflow-hidden rounded-2xl border border-rose-100/70 bg-gradient-to-b from-[#fff2f6]/70 via-[#fff8fa]/40 to-white p-3 sm:p-4">
                <svg viewBox="0 0 700 160" class="h-48 w-full overflow-visible" preserveAspectRatio="none">
                    <defs>
                        <linearGradient id="pinkAreaGradientStat" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#de5187" stop-opacity="0.42" />
                            <stop offset="60%" stop-color="#f4c3d3" stop-opacity="0.16" />
                            <stop offset="100%" stop-color="#ffffff" stop-opacity="0.0" />
                        </linearGradient>
                        <filter id="pinkGlowStat" x="-20%" y="-20%" width="140%" height="140%">
                            <feDropShadow dx="0" dy="2" stdDeviation="3" flood-color="#de5187" flood-opacity="0.25" />
                        </filter>
                    </defs>

                    <!-- Garis grid referensi -->
                    <line x1="30" y1="30" x2="670" y2="30" stroke="#fce7ef" stroke-width="1" stroke-dasharray="4 4" />
                    <line x1="30" y1="78" x2="670" y2="78" stroke="#fce7ef" stroke-width="1" stroke-dasharray="4 4" />
                    <line x1="30" y1="125" x2="670" y2="125" stroke="#f3d5df" stroke-width="1.2" />

                    <!-- Area bergradasi pink -->
                    @if(!empty($trendPaths['area']))
                        <path d="{{ $trendPaths['area'] }}" fill="url(#pinkAreaGradientStat)" />
                    @endif

                    <!-- Garis kurva utama warna pink -->
                    @if(!empty($trendPaths['line']))
                        <path d="{{ $trendPaths['line'] }}" fill="none" stroke="#de5187" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" filter="url(#pinkGlowStat)" />
                    @endif

                    <!-- Titik data dan label angka pada kurva -->
                    @foreach($consultationTrend as $point)
                        <g class="cursor-pointer transition-transform hover:scale-110">
                            <circle cx="{{ $point['x'] ?? 50 }}" cy="{{ $point['y'] ?? 125 }}" r="{{ !empty($point['is_today']) ? 6.5 : 5 }}" fill="{{ !empty($point['is_today']) ? '#b84365' : '#de5187' }}" stroke="#ffffff" stroke-width="2.5" />

                            <g transform="translate({{ $point['x'] ?? 50 }}, {{ max(16, ($point['y'] ?? 125) - 13) }})">
                                <rect x="-13" y="-12" width="26" height="15" rx="7.5" fill="{{ !empty($point['is_today']) ? '#b84365' : '#ffffff' }}" stroke="{{ !empty($point['is_today']) ? '#b84365' : '#f4c3d3' }}" stroke-width="1.2" />
                                <text x="0" y="-1" text-anchor="middle" font-size="9.5" font-weight="800" fill="{{ !empty($point['is_today']) ? '#ffffff' : '#b84365' }}">{{ $point['count'] }}</text>
                            </g>
                        </g>
                    @endforeach
                </svg>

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
                <div class="flex h-48 items-end justify-between gap-2 px-1 pb-2">
                    @foreach($consultationTrend as $point)
                        <div class="flex h-full flex-1 flex-col items-center justify-end gap-1.5">
                            <span class="text-[10px] font-bold {{ !empty($point['is_today']) ? 'text-[#b84365]' : 'text-slate-600' }}">{{ $point['count'] }}</span>
                            <div class="relative flex h-32 w-full max-w-10 items-end justify-center rounded-full bg-rose-50/90 p-0.5">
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
    </section>
</div>
@endsection
