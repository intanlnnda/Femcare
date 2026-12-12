@extends('layouts.admin')

@section('title', 'Perbandingan Metode KB — Admin FemCare')
@section('page_title', 'Perbandingan Metode KB')

@section('content')
<div class="space-y-5">
    <section class="flex flex-col gap-3 rounded-2xl border border-rose-100 bg-rose-50/70 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-bold text-[#583050]">Katalog metode KB</h2>
            <p class="mt-1 text-xs text-slate-600">Bandingkan efektivitas, durasi, kandungan hormon, dan kesesuaian menyusui dari data metode yang tersedia.</p>
        </div>
        <a href="{{ route('admin.methods') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white hover:bg-[#c93f73]">
            Kelola konten
            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
        </a>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-5">
            <p class="text-xs text-slate-500">{{ number_format($methods->total(), 0, ',', '.') }} metode tercatat</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Metode / kategori</th>
                        <th class="px-5 py-3">Efektivitas</th>
                        <th class="px-5 py-3">Durasi</th>
                        <th class="px-5 py-3">Tipe</th>
                        <th class="px-5 py-3">Menyusui</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($methods as $method)
                        <tr>
                            <td class="px-5 py-4">
                                <span class="block font-bold text-slate-800">{{ $method->name }}</span>
                                <span class="text-[10px] text-slate-500">{{ $method->category }}</span>
                            </td>
                            <td class="px-5 py-4 font-bold text-[#b84365]">{{ $method->effectiveness_rate }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $method->duration_label }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $method->is_hormonal ? 'Hormonal' : 'Non-hormonal' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $method->breastfeeding_safe ? 'Aman' : 'Perlu konsultasi' }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-full px-2 py-1 text-[10px] font-bold {{ $method->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $method->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </td>
                            <td class="px-5 py-4"><a href="{{ route('admin.methods') }}" class="font-bold text-[#de5187] hover:underline">Edit</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-8 text-center text-slate-400">Belum ada metode KB.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 p-4">{{ $methods->links() }}</div>
    </section>
</div>
@endsection
