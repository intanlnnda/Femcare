@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', 'Ensiklopedia Informasi KB — FemCare')

@section('content')
<div class="bg-gradient-to-b from-rose-50/60 to-transparent py-10 border-b border-rose-100/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl space-y-3">
            <span class="text-xs font-extrabold uppercase tracking-widest text-rose-600 bg-rose-100/80 px-3 py-1 rounded-full">Ensiklopedia Kontrasepsi</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Katalog Informasi Metode KB</h1>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                Pelajari setiap metode kontrasepsi dengan informasi ilmiah, transparan mengenai cara kerja, efektivitas, kelebihan, efek samping, dan klarifikasi mitos.
            </p>
        </div>

        <!-- Filter & Search Bar Form -->
        <form action="{{ route('methods.index') }}" method="GET" class="mt-8 space-y-4">
            <!-- Search & Quick Toggles -->
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama metode (contoh: IUD, Implan, Suntik 3 Bulan)..."
                        class="w-full pl-10 pr-4 py-3 bg-white rounded-2xl border border-rose-200/80 text-sm focus:outline-none focus:ring-2 focus:ring-rose-500 shadow-xs">
                </div>

                <div class="flex items-center gap-2">
                    <select name="hormonal" onchange="this.form.submit()" class="bg-white border border-rose-200/80 rounded-2xl px-3 py-3 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-rose-500 shadow-xs">
                        <option value="">Semua Tipe Hormon</option>
                        <option value="yes" {{ request('hormonal') === 'yes' ? 'selected' : '' }}>Hormonal</option>
                        <option value="no" {{ request('hormonal') === 'no' ? 'selected' : '' }}>Non-Hormonal</option>
                    </select>

                    <select name="breastfeeding" onchange="this.form.submit()" class="bg-white border border-rose-200/80 rounded-2xl px-3 py-3 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-rose-500 shadow-xs">
                        <option value="">Semua Fase Laktasi</option>
                        <option value="yes" {{ request('breastfeeding') === 'yes' ? 'selected' : '' }}>Aman Ibu Menyusui</option>
                    </select>

                    <button type="submit" class="px-5 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-2xl text-xs font-bold transition shadow-xs">
                        Terapkan
                    </button>
                    @if(request()->anyFilled(['search', 'category', 'hormonal', 'breastfeeding']))
                        <a href="{{ route('methods.index') }}" class="px-4 py-3 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-2xl text-xs font-bold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </div>

            <!-- Category Pills Filter -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-2 pt-1 scrollbar-none">
                @foreach($categories as $catKey => $catLabel)
                    <button type="submit" name="category" value="{{ $catKey }}"
                        class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition cursor-pointer {{ (request('category', 'all') === $catKey) ? 'bg-slate-900 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-rose-50 hover:text-rose-600 border border-slate-200/70' }}">
                        {{ $catLabel }}
                    </button>
                @endforeach
            </div>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($methods->isEmpty())
        <div class="text-center py-16 bg-white rounded-3xl border border-dashed border-rose-200 p-8">
            <div class="w-16 h-16 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="search-x" class="w-8 h-8"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Tidak ada metode yang cocok</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                Coba sesuaikan kata kunci pencarian atau ubah filter hormonal / menyusui Anda.
            </p>
            <a href="{{ route('methods.index') }}" class="mt-4 inline-block text-xs font-bold text-rose-600 hover:underline">
                Tampilkan Semua Metode KB
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($methods as $method)
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-rose-100 shadow-sm hover:shadow-xl hover:border-rose-300 femcare-card-hover flex flex-col justify-between">
                    <div>
                        <!-- Header Badges -->
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="text-xs font-extrabold px-3 py-1 rounded-full {{ $method->is_hormonal ? 'bg-purple-100 text-purple-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $method->is_hormonal ? 'Hormonal' : 'Non-Hormonal' }}
                            </span>
                            <span class="text-xs font-extrabold text-rose-600 bg-rose-50 px-2.5 py-1 rounded-xl">
                                Efektivitas {{ $method->effectiveness_rate }}
                            </span>
                        </div>

                        <!-- Title and Category -->
                        <div class="mb-3">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">{{ $method->category }}</span>
                            <h2 class="text-xl font-extrabold text-slate-900 leading-snug mt-0.5">{{ $method->name }}</h2>
                        </div>

                        <!-- Key Specifications -->
                        <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 p-3 rounded-2xl mb-4 border border-slate-100">
                            <div>
                                <span class="block text-[10px] text-slate-400 font-semibold uppercase">Jangka Waktu</span>
                                <span class="font-bold text-slate-800 flex items-center gap-1 mt-0.5">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-rose-500"></i>
                                    {{ $method->duration_label }}
                                </span>
                            </div>
                            <div>
                                <span class="block text-[10px] text-slate-400 font-semibold uppercase">Ibu Menyusui</span>
                                <span class="font-bold {{ $method->breastfeeding_safe ? 'text-emerald-700' : 'text-amber-700' }} flex items-center gap-1 mt-0.5">
                                    <i data-lucide="{{ $method->breastfeeding_safe ? 'check' : 'alert-circle' }}" class="w-3.5 h-3.5"></i>
                                    {{ $method->breastfeeding_safe ? 'Aman (Laktasi)' : 'Tidak Disarankan' }}
                                </span>
                            </div>
                        </div>

                        <!-- Summary -->
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3 mb-4">
                            {{ $method->short_summary }}
                        </p>

                        <!-- Pros Highlights -->
                        @if(!empty($method->pros) && is_array($method->pros))
                            <div class="space-y-1.5 mb-5">
                                @foreach(array_slice($method->pros, 0, 2) as $pro)
                                    <div class="flex items-start gap-2 text-xs text-slate-700">
                                        <i data-lucide="check-circle" class="w-3.5 h-3.5 text-emerald-500 shrink-0 mt-0.5"></i>
                                        <span class="line-clamp-1">{{ $pro }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Footer Action -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <a href="{{ route('methods.show', $method->slug) }}" class="flex-1 py-2.5 px-4 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl text-center transition">
                            Lihat Panduan Lengkap
                        </a>

                        <a href="{{ route('consultation.index') }}" title="Konsultasikan metode ini" class="p-2.5 bg-slate-100 hover:bg-purple-50 text-slate-700 hover:text-purple-700 rounded-xl transition">
                            <i data-lucide="stethoscope" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if($articles->isNotEmpty())
        <section class="mt-12 space-y-5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-[#b84365]">Artikel edukasi</p>
                    <h2 class="mt-1 text-2xl font-extrabold text-slate-900">Informasi KB terbaru</h2>
                </div>
            </div>
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach($articles as $article)
                    <article class="flex flex-col rounded-2xl border border-rose-100 bg-white p-5 shadow-sm">
                        <span class="text-[10px] font-bold uppercase tracking-wide text-[#b84365]">{{ $article->category }}</span>
                        <h3 class="mt-2 text-lg font-bold leading-snug text-slate-900">{{ $article->title }}</h3>
                        <p class="mt-2 flex-1 text-xs leading-relaxed text-slate-600">{{ $article->summary }}</p>
                        <a href="{{ route('education.show', $article->slug) }}" class="mt-4 inline-flex items-center gap-2 text-xs font-bold text-[#b84365] hover:underline">
                            Baca artikel
                            <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                        </a>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
