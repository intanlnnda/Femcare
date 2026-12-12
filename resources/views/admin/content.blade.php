@extends('layouts.admin')

@section('title', 'Konten Edukasi — FemCare')
@section('page_title', 'Konten Edukasi')

@section('content')
<div class="space-y-5">
    <section class="rounded-2xl border border-rose-100 bg-gradient-to-r from-[#fff0f5] to-[#fce5ed] p-5 sm:p-6">
        <p class="text-xs font-semibold uppercase tracking-wide text-[#b84365]">Editorial dan validasi medis</p>
        <h2 class="mt-1 text-xl font-extrabold text-[#583050]">Kelola Konten Edukasi</h2>
        <p class="mt-1 text-sm text-slate-600">Buat draf, lanjutkan peninjauan, dan publikasikan artikel setelah validasi medis.</p>
    </section>

    <section class="grid gap-5 xl:grid-cols-[minmax(0,1.1fr)_minmax(0,1.4fr)]">
        <form action="{{ $editingArticle ? route('admin.content.update', $editingArticle) : route('admin.content.store') }}" method="POST" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            @csrf
            @if($editingArticle)
                @method('PUT')
            @endif

            <div>
                <h3 class="font-bold text-slate-900">{{ $editingArticle ? 'Edit artikel' : 'Buat artikel baru' }}</h3>
                <p class="mt-1 text-xs text-slate-500">Artikel yang disimpan akan masuk ke tahap draf.</p>
            </div>

            <div>
                <label for="title" class="mb-1.5 block text-xs font-semibold text-slate-700">Judul artikel</label>
                <input id="title" name="title" value="{{ old('title', $editingArticle?->title) }}" required maxlength="200" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                @error('title')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="category" class="mb-1.5 block text-xs font-semibold text-slate-700">Kategori</label>
                    <input id="category" name="category" value="{{ old('category', $editingArticle?->category) }}" required maxlength="100" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                    @error('category')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="author_name" class="mb-1.5 block text-xs font-semibold text-slate-700">Penulis</label>
                    <input id="author_name" name="author_name" value="{{ old('author_name', $editingArticle?->author_name) }}" required maxlength="150" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">
                    @error('author_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="summary" class="mb-1.5 block text-xs font-semibold text-slate-700">Ringkasan</label>
                <textarea id="summary" name="summary" rows="3" required maxlength="2000" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">{{ old('summary', $editingArticle?->summary) }}</textarea>
                @error('summary')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="content" class="mb-1.5 block text-xs font-semibold text-slate-700">Konten artikel</label>
                <textarea id="content" name="content" rows="7" required maxlength="20000" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">{{ old('content', $editingArticle?->content) }}</textarea>
                @error('content')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="source_reference" class="mb-1.5 block text-xs font-semibold text-slate-700">Sumber / referensi</label>
                <textarea id="source_reference" name="source_reference" rows="2" maxlength="2000" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm focus:border-[#de5187] focus:outline-none focus:ring-2 focus:ring-[#de5187]/15">{{ old('source_reference', $editingArticle?->source_reference) }}</textarea>
                @error('source_reference')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-wrap justify-end gap-2">
                @if($editingArticle)
                    <a href="{{ route('admin.content') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-50">Artikel baru</a>
                @endif
                <button type="submit" class="rounded-xl bg-[#de5187] px-4 py-2.5 text-xs font-bold text-white transition hover:bg-[#c93f73]">Simpan draf</button>
            </div>
        </form>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 p-5">
                <div>
                    <h3 class="font-bold text-slate-900">Daftar artikel</h3>
                    <p class="mt-1 text-xs text-slate-500">Alur: draf → editorial → validasi medis → terbit.</p>
                </div>
                <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-[#b84365]">{{ $articles->total() }} artikel</span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($articles as $article)
                    <article class="space-y-3 p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400">{{ $article->category }}</p>
                                <h4 class="mt-1 font-bold text-slate-900">{{ $article->title }}</h4>
                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-500">{{ $article->summary }}</p>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold {{ $article->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ ['draft' => 'Draf', 'editorial_review' => 'Editorial', 'medical_review' => 'Validasi medis', 'published' => 'Terbit'][$article->status] ?? $article->status }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <p class="text-[10px] text-slate-400">
                                {{ $article->author_name }}
                                @if($article->reviewer)
                                    · Ditinjau {{ $article->reviewer->name }}
                                @endif
                            </p>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.content', ['article' => $article->id]) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-[10px] font-bold text-slate-600 hover:bg-slate-50">Edit</a>
                                @if($article->status !== 'published')
                                    <form action="{{ route('admin.content.advance', $article) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-[10px] font-bold text-[#b84365] hover:bg-rose-100">
                                            {{ ['draft' => 'Kirim editorial', 'editorial_review' => 'Validasi medis', 'medical_review' => 'Publikasikan'][$article->status] ?? 'Lanjutkan' }}
                                        </button>
                                    </form>
                                @endif
                                @if($article->status === 'published')
                                    <a href="{{ route('education.show', $article->slug) }}" class="rounded-lg bg-emerald-50 px-3 py-1.5 text-[10px] font-bold text-emerald-700 hover:bg-emerald-100">Lihat</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="p-8 text-center text-sm text-slate-500">Belum ada artikel edukasi.</p>
                @endforelse
            </div>

            @if($articles->hasPages())
                <div class="border-t border-slate-100 p-4">{{ $articles->links() }}</div>
            @endif
        </section>
    </section>
</div>
@endsection
