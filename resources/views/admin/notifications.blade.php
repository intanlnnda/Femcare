@extends('layouts.admin')

@section('title', 'Notifikasi — FemCare')
@section('page_title', 'Notifikasi')

@section('content')
<div class="space-y-5">
    <section class="flex flex-col gap-4 rounded-2xl border border-rose-100 bg-gradient-to-r from-[#fff0f5] to-[#fce5ed] p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-[#b84365]">Siaran dalam aplikasi</p>
            <h2 class="mt-1 text-xl font-extrabold text-[#583050]">Kelola Notifikasi</h2>
            <p class="mt-1 text-sm text-slate-600">Simpan template atau jadwalkan informasi untuk pengguna yang memilih ikut serta.</p>
        </div>
        <div class="rounded-xl border border-white/80 bg-white/80 px-4 py-3">
            <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Penerima aktif</p>
            <p class="mt-1 text-xl font-extrabold text-[#b84365]">{{ number_format($subscriberCount, 0, ',', '.') }}</p>
        </div>
    </section>

    <section class="grid gap-5 xl:grid-cols-[minmax(0,0.9fr)_minmax(0,1.5fr)]">
        <form action="{{ route('admin.notifications.store') }}" method="POST" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            @csrf
            <div>
                <h3 class="font-bold text-slate-900">{{ $editingCampaign ? 'Gunakan template' : 'Buat siaran' }}</h3>
                <p class="mt-1 text-xs text-slate-500">Siaran akan dikirim sebagai notifikasi aplikasi pada waktu yang dijadwalkan.</p>
            </div>

            <div>
                <label for="campaign-title" class="mb-1.5 block text-xs font-semibold text-slate-700">Judul notifikasi</label>
                <input id="campaign-title" name="title" value="{{ old('title', $editingCampaign?->title) }}" required maxlength="160" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                @error('title')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="campaign-message" class="mb-1.5 block text-xs font-semibold text-slate-700">Pesan</label>
                <textarea id="campaign-message" name="message" rows="5" required maxlength="5000" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">{{ old('message', $editingCampaign?->message) }}</textarea>
                @error('message')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="scheduled-at" class="mb-1.5 block text-xs font-semibold text-slate-700">Jadwalkan pada</label>
                <input id="scheduled-at" type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $editingCampaign?->scheduled_at?->format('Y-m-d\TH:i')) }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                <p class="mt-1 text-[10px] text-slate-400">Kosongkan saat menyimpan sebagai template.</p>
                @error('scheduled_at')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-wrap justify-end gap-2">
                <button type="submit" name="action" value="draft" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50">Simpan template</button>
                <button type="submit" name="action" value="schedule" class="rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">Jadwalkan siaran</button>
            </div>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 p-5">
                <div>
                    <h3 class="font-bold text-slate-900">Riwayat dan template</h3>
                    <p class="mt-1 text-xs text-slate-500">Pengiriman hanya ke akun pengguna yang mengaktifkan notifikasi edukasi.</p>
                </div>
                <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-[#b84365]">{{ $campaigns->total() }} siaran</span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($campaigns as $campaign)
                    <article class="space-y-3 p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h4 class="font-bold text-slate-900">{{ $campaign->title }}</h4>
                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-500">{{ $campaign->message }}</p>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold {{ $campaign->status === 'sent' ? 'bg-emerald-50 text-emerald-700' : ($campaign->status === 'scheduled' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700') }}">
                                {{ ['draft' => 'Template', 'scheduled' => 'Terjadwal', 'sent' => 'Terkirim'][$campaign->status] ?? $campaign->status }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <p class="text-[10px] text-slate-400">
                                @if($campaign->status === 'sent')
                                    {{ number_format($campaign->recipients_count, 0, ',', '.') }} penerima · {{ $campaign->sent_at?->format('d M Y H:i') }}
                                @elseif($campaign->scheduled_at)
                                    Dikirim {{ $campaign->scheduled_at->format('d M Y H:i') }}
                                @else
                                    Belum dijadwalkan
                                @endif
                            </p>
                            @if($campaign->status !== 'sent')
                                <a href="{{ route('admin.notifications', ['campaign' => $campaign->id]) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-[10px] font-bold text-slate-600 hover:bg-slate-50">Gunakan template</a>
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="p-8 text-center text-sm text-slate-500">Belum ada kampanye notifikasi.</p>
                @endforelse
            </div>

            @if($campaigns->hasPages())
                <div class="border-t border-slate-100 p-4">{{ $campaigns->links() }}</div>
            @endif
        </section>
    </section>
</div>
@endsection
