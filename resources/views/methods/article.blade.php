@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', $article->title.' — FemCare')

@section('content')
<article class="mx-auto max-w-4xl space-y-6">
    <a href="{{ route('methods.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#b84365] hover:underline">
        <i data-lucide="arrow-left" class="h-4 w-4"></i>
        Kembali ke Informasi KB
    </a>

    <header class="space-y-4 rounded-3xl border border-rose-100 bg-gradient-to-br from-[#fff4f7] to-[#fce5ed] p-6 sm:p-9">
        <span class="inline-flex rounded-full bg-white px-3 py-1 text-xs font-bold text-[#b84365]">{{ $article->category }}</span>
        <h1 class="text-3xl font-extrabold tracking-tight text-[#583050] sm:text-4xl">{{ $article->title }}</h1>
        <p class="text-base leading-relaxed text-slate-600">{{ $article->summary }}</p>
        <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs font-semibold text-slate-500">
            <span>{{ $article->author_name }}</span>
            <time datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->format('d M Y') }}</time>
        </div>
    </header>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 text-sm leading-8 text-slate-700 shadow-sm sm:p-9">
        <div class="whitespace-pre-line">{{ $article->content }}</div>

        @if($article->source_reference)
            <div class="mt-8 border-t border-slate-100 pt-5">
                <h2 class="text-xs font-bold uppercase tracking-wide text-slate-500">Sumber / referensi</h2>
                <p class="mt-2 whitespace-pre-line text-xs leading-relaxed text-slate-600">{{ $article->source_reference }}</p>
            </div>
        @endif
    </div>
</article>
@endsection
