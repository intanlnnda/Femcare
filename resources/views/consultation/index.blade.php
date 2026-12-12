@extends('layouts.member')

@section('title', 'Konsultasi — FemCare')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    <!-- Tabs Role Filter (Figma: Dokter / Bidan) -->
    <div class="flex items-center gap-2">
        <a href="{{ route('consultation.index', ['role_type' => 'Dokter Sp.OG']) }}" class="px-6 py-2 rounded-xl text-xs font-bold transition {{ request('role_type') === 'Bidan Delima' ? 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' : 'bg-[#de5187] text-white shadow-xs' }}">
            Dokter
        </a>
        <a href="{{ route('consultation.index', ['role_type' => 'Bidan Delima']) }}" class="px-6 py-2 rounded-xl text-xs font-bold transition {{ request('role_type') === 'Bidan Delima' ? 'bg-[#de5187] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
            Bidan
        </a>
    </div>

    <!-- Search & Filter Bar (Figma) -->
    <form action="{{ route('consultation.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
        <div class="sm:col-span-6 relative">
            <i data-lucide="search" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Cari nama dokter/bidan..." 
                class="w-full pl-9 pr-4 py-2 bg-white rounded-xl border border-slate-200 text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:border-[#de5187] shadow-2xs">
        </div>

        <div class="sm:col-span-3">
            <select name="specialization" onchange="this.form.submit()" class="w-full px-3 py-2 bg-white rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 focus:outline-none focus:border-[#de5187] shadow-2xs">
                <option value="">Spesialisasi</option>
                <option value="Sp.OG" {{ request('specialization') === 'Sp.OG' ? 'selected' : '' }}>Spesialis Kandungan</option>
                <option value="Bidan" {{ request('specialization') === 'Bidan' ? 'selected' : '' }}>Bidan Delima</option>
            </select>
        </div>

        <div class="sm:col-span-3">
            <select name="location" onchange="this.form.submit()" class="w-full px-3 py-2 bg-white rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 focus:outline-none focus:border-[#de5187] shadow-2xs">
                <option value="">Lokasi</option>
                <option value="Jakarta">Jakarta</option>
                <option value="Bandung">Bandung</option>
                <option value="Surabaya">Surabaya</option>
            </select>
        </div>
    </form>

    <!-- List Dokter & Bidan (Figma: Card list with Booking button) -->
    <div class="space-y-3">
        @forelse($experts as $expert)
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs flex items-center justify-between gap-4 hover:border-[#de5187]/40 transition">
                <div class="flex items-center gap-3.5 min-w-0">
                    <img 
                        src="{{ $expert->photo_url ?? asset('images/experts/dr-anisa.jpg') }}" 
                        alt="{{ $expert->name }}" 
                        onerror="this.onerror=null; this.src='{{ asset('images/experts/dr-anisa.jpg') }}';"
                        class="w-12 h-12 rounded-full object-cover border border-[#de5187]/20 shrink-0">
                    
                    <div class="min-w-0">
                        <h3 class="text-xs sm:text-sm font-bold text-slate-800 truncate">
                            {{ $expert->name }}
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5 truncate">
                            {{ $expert->title ?? $expert->role_type }} &bull; {{ $expert->clinic_name ?? 'RS Sehat Bersama' }}
                        </p>
                        <p class="text-[11px] font-semibold text-amber-500 flex items-center gap-1 mt-0.5">
                            <span>★</span>
                            <span>{{ number_format($expert->rating ?? 4.8, 1) }}</span>
                            <span class="text-slate-400 font-normal">({{ $expert->reviews_count ?? 120 }} ulasan)</span>
                        </p>
                    </div>
                </div>

                <a href="{{ route('consultation.show', $expert->id) }}" class="px-5 py-2 rounded-full bg-[#de5187] hover:bg-[#c93f73] text-white text-xs font-bold transition shadow-2xs shrink-0 cursor-pointer">
                    Booking
                </a>
            </div>
        @empty
            <!-- Fallback Static Items matching Figma -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&q=80&w=120" alt="Dr. Anisa Putri, Sp.OG" class="w-12 h-12 rounded-full object-cover border border-[#de5187]/20 shrink-0">
                    <div>
                        <h3 class="text-xs sm:text-sm font-bold text-slate-800">Dr. Anisa Putri, Sp.OG</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Spesialis Kandungan &bull; RS Sehat Bersama</p>
                        <p class="text-[11px] font-semibold text-amber-500 mt-0.5">★ 4.8 <span class="text-slate-400 font-normal">(120 ulasan)</span></p>
                    </div>
                </div>
                <a href="{{ route('consultation.show', 1) }}" class="px-5 py-2 rounded-full bg-[#de5187] text-white text-xs font-bold">Booking</a>
            </div>
        @endforelse
    </div>

</div>
@endsection
