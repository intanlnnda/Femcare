@extends('layouts.admin')

@section('title', 'Laporan — Admin FemCare')
@section('page_title', 'Laporan')

@section('content')
<div class="space-y-5">
    <section class="rounded-2xl border border-rose-100 bg-rose-50/70 p-5">
        <h2 class="font-bold text-[#583050]">Laporan operasional FemCare</h2>
        <p class="mt-1 text-xs text-slate-600">Ringkasan pengguna, konsultasi, dan konten edukasi berdasarkan data platform.</p>
    </section>

    <section class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        @foreach([
            ['label' => 'Pengguna terdaftar', 'value' => $stats['total_users'], 'icon' => 'users-round'],
            ['label' => 'Total booking', 'value' => $stats['total_bookings'], 'icon' => 'calendar-check'],
            ['label' => 'Booking selesai', 'value' => $stats['completed_bookings'], 'icon' => 'circle-check'],
            ['label' => 'Konten aktif', 'value' => $stats['total_methods'], 'icon' => 'book-open-text'],
        ] as $stat)
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <i data-lucide="{{ $stat['icon'] }}" class="h-5 w-5 text-[#de5187]"></i>
                <p class="mt-3 text-[11px] font-semibold text-slate-500">{{ $stat['label'] }}</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($stat['value'], 0, ',', '.') }}</p>
            </article>
        @endforeach
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-5">
            <h2 class="font-bold text-slate-900">Riwayat konsultasi</h2>
            <p class="mt-1 text-xs text-slate-500">10 booking terakhir untuk kebutuhan pemantauan operasional.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-3">Pasien</th><th class="px-5 py-3">Bidan</th><th class="px-5 py-3">Tanggal</th><th class="px-5 py-3">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentBookings as $booking)
                        <tr>
                            <td class="px-5 py-4 font-semibold text-slate-800">{{ $booking->patient_name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $booking->expert?->name ?? 'Belum ditentukan' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $booking->booking_date->isoFormat('D MMM Y') }}</td>
                            <td class="px-5 py-4 capitalize text-slate-600">{{ $booking->status }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-slate-400">Belum ada data konsultasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
