@extends('layouts.admin')

@section('title', 'Smart KB — Admin FemCare')
@section('page_title', 'Smart KB')

@section('content')
<div class="space-y-5">
    <section class="flex flex-col gap-3 rounded-2xl border border-rose-100 bg-rose-50/70 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-bold text-[#583050]">Riwayat rekomendasi Smart KB</h2>
            <p class="mt-1 text-xs leading-relaxed text-slate-600">Pantau penggunaan tes kecocokan KB. Hasil rekomendasi merupakan informasi edukasi berbasis aturan sistem pakar.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.smart-kb.rules') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73] shadow-xs">
                <i data-lucide="sliders" class="h-4 w-4"></i>
                Kelola Pertanyaan &amp; Aturan Pakar
            </a>
            <a href="{{ route('admin.methods') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-rose-200 bg-white px-4 py-2.5 text-xs font-bold text-[#b84365] transition hover:bg-rose-50">
                <i data-lucide="sliders-horizontal" class="h-4 w-4"></i>
                Master Metode KB
            </a>
            <a href="{{ route('admin.comparison') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-rose-200 bg-white px-4 py-2.5 text-xs font-bold text-[#b84365] transition hover:bg-rose-50">
                <i data-lucide="arrow-left-right" class="h-4 w-4"></i>
                Katalog Perbandingan
            </a>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-3 sm:grid-cols-3">
        @foreach([
            ['label' => 'Total tes', 'value' => $stats['total']],
            ['label' => 'Tes bulan ini', 'value' => $stats['this_month']],
            ['label' => 'Pengguna terdaftar', 'value' => $stats['registered_users']],
        ] as $stat)
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold text-slate-500">{{ $stat['label'] }}</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($stat['value'], 0, ',', '.') }}</p>
            </article>
        @endforeach
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-5">
            <h2 class="font-bold text-slate-900">Hasil tes terbaru</h2>
            <p class="mt-1 text-xs text-slate-500">{{ number_format($results->total(), 0, ',', '.') }} hasil tercatat</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Peserta</th>
                        <th class="px-5 py-3">Rekomendasi teratas</th>
                        <th class="px-5 py-3">Kecocokan</th>
                        <th class="px-5 py-3">Tanggal tes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($results as $result)
                        @php($topRecommendation = $result->top_recommendations[0] ?? null)
                        <tr>
                            <td class="px-5 py-4">
                                <span class="block font-bold text-slate-800">{{ $result->participant_name ?: $result->user?->name ?: 'Peserta anonim' }}</span>
                                <span class="text-[10px] text-slate-400">{{ $result->user?->email ?? 'Tamu' }}</span>
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-700">{{ $topRecommendation['name'] ?? 'Tidak ada rekomendasi' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ isset($topRecommendation['match_percentage']) ? $topRecommendation['match_percentage'].'%' : '-' }}</td>
                            <td class="px-5 py-4 text-slate-500">{{ $result->created_at->isoFormat('D MMM Y, HH:mm') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada hasil tes Smart KB.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-4">{{ $results->links() }}</div>
    </section>
</div>
@endsection
