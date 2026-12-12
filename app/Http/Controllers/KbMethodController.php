<?php

namespace App\Http\Controllers;

use App\Models\EducationArticle;
use App\Models\Expert;
use App\Models\KbMethod;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KbMethodController extends Controller
{
    public function index(Request $request)
    {
        $query = KbMethod::where('is_active', true);

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('hormonal')) {
            if ($request->hormonal === 'yes') {
                $query->where('is_hormonal', true);
            } elseif ($request->hormonal === 'no') {
                $query->where('is_hormonal', false);
            }
        }

        if ($request->filled('breastfeeding') && $request->breastfeeding === 'yes') {
            $query->where('breastfeeding_safe', true);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('short_summary', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $methods = $query->orderBy('is_popular', 'desc')->get();
        $categories = [
            'all' => 'Semua Metode',
            'IUD / AKDR' => 'IUD / AKDR',
            'Implan / Susuk' => 'Implan / Susuk',
            'Suntik KB' => 'Suntik KB',
            'Pil KB' => 'Pil KB',
            'Kondom' => 'Kondom',
            'Kontrasepsi Mantap' => 'Kontrasepsi Mantap',
            'Metode Alami' => 'Metode Alami',
        ];

        $articles = EducationArticle::query()
            ->where('status', 'published')
            ->latest('published_at')
            ->take(6)
            ->get();

        return view('methods.index', compact('methods', 'categories', 'articles'));
    }

    public function article(EducationArticle $article): View
    {
        abort_unless($article->status === 'published', 404);

        return view('methods.article', compact('article'));
    }

    public function show(string $slug)
    {
        $method = KbMethod::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $relatedMethods = KbMethod::where('id', '!=', $method->id)
            ->where('is_active', true)
            ->where('category', $method->category)
            ->take(3)
            ->get();

        if ($relatedMethods->isEmpty()) {
            $relatedMethods = KbMethod::where('id', '!=', $method->id)
                ->where('is_active', true)
                ->take(3)
                ->get();
        }

        $experts = Expert::where('is_active', true)->take(2)->get();

        return view('methods.show', compact('method', 'relatedMethods', 'experts'));
    }
}
