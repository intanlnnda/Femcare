@extends('layouts.member')

@section('title', 'Notifikasi — FemCare')
@section('page_title', 'Notifikasi')
@section('page_subtitle', 'Informasi dan pengumuman edukasi KB')

@section('content')
<div class="mx-auto max-w-4xl space-y-5">
    <section class="rounded-3xl border border-[#f5d6e1] bg-gradient-to-br from-[#fff4f7] via-[#fceaf0] to-[#f8dce7] p-6 sm:p-8">
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#b84365]">Pusat notifikasi</p>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-800 sm:text-3xl">Notifikasi Anda</h1>
        <p class="mt-2 text-sm leading-relaxed text-slate-600">Pengingat dan informasi edukasi yang dikirimkan melalui FemCare.</p>
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="divide-y divide-slate-100">
            @forelse($notifications as $notification)
                <article class="flex flex-col gap-4 p-5 sm:flex-row sm:items-start sm:justify-between {{ $notification->read_at ? '' : 'bg-rose-50/40' }}">
                    <div class="flex gap-3">
                        <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $notification->read_at ? 'bg-slate-100 text-slate-500' : 'bg-rose-100 text-[#b84365]' }}">
                            <i data-lucide="bell" class="h-4 w-4"></i>
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">{{ $notification->data['title'] ?? 'Informasi FemCare' }}</h2>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $notification->data['message'] ?? '' }}</p>
                            <time class="mt-2 block text-[10px] text-slate-400">{{ $notification->created_at->format('d M Y H:i') }}</time>
                        </div>
                    </div>
                    @if(!$notification->read_at)
                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="shrink-0 sm:pl-12">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-xs font-bold text-[#b84365] hover:underline">Tandai dibaca</button>
                        </form>
                    @else
                        <span class="shrink-0 text-[10px] font-semibold text-slate-400 sm:pl-12">Sudah dibaca</span>
                    @endif
                </article>
            @empty
                <div class="p-10 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-[#de5187]">
                        <i data-lucide="bell-off" class="h-5 w-5"></i>
                    </span>
                    <h2 class="mt-3 text-sm font-bold text-slate-800">Belum ada notifikasi</h2>
                    <p class="mt-1 text-xs text-slate-500">Notifikasi baru akan muncul di sini.</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="border-t border-slate-100 p-4">{{ $notifications->links() }}</div>
        @endif
    </section>
</div>
@endsection
