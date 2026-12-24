<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Article;
use App\Models\Facility;
use App\Models\LegalService;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Tampilkan halaman beranda publik.
     */
    public function home(): View
    {
        return view('public.home', [
            'studyPrograms' => StudyProgram::where('is_active', true)->orderBy('sort_order')->take(2)->get(),
            'facilities' => Facility::where('is_active', true)->orderBy('sort_order')->take(3)->get(),
            'latestNews' => News::where('is_published', true)->orderByDesc('published_at')->take(2)->get(),
            'latestAnnouncements' => Announcement::where('is_published', true)->orderByDesc('published_at')->take(4)->get(),
            'legalServices' => LegalService::where('is_active', true)->orderBy('sort_order')->take(3)->get(),
        ]);
    }

    /**
     * Tampilkan daftar berita publik.
     */
    public function newsIndex(): View
    {
        $newsList = News::where('is_published', true)
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('public.news.index', [
            'newsList' => $newsList,
        ]);
    }

    /**
     * Tampilkan detail berita berdasarkan slug.
     */
    public function newsShow(string $slug): View
    {
        $news = News::with('user')
            ->where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.news.show', [
            'news' => $news,
        ]);
    }

    /**
     * Tampilkan daftar pengumuman publik.
     */
    public function announcementsIndex(): View
    {
        $announcements = Announcement::where('is_published', true)
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('public.announcements.index', [
            'announcements' => $announcements,
        ]);
    }

    /**
     * Tampilkan detail pengumuman berdasarkan slug.
     */
    public function announcementsShow(string $slug): View
    {
        $announcement = Announcement::where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.announcements.show', [
            'announcement' => $announcement,
        ]);
    }

    /**
     * Tampilkan daftar program studi aktif.
     */
    public function studyPrograms(): View
    {
        $studyPrograms = StudyProgram::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.study-programs.index', [
            'studyPrograms' => $studyPrograms,
        ]);
    }

    /**
     * Tampilkan daftar fasilitas kampus aktif.
     */
    public function facilities(): View
    {
        $facilities = Facility::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.facilities.index', [
            'facilities' => $facilities,
        ]);
    }

    /**
     * Tampilkan daftar layanan bantuan hukum aktif.
     */
    public function legalServices(): View
    {
        $legalServices = LegalService::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('public.legal-services.index', [
            'legalServices' => $legalServices,
        ]);
    }

    /**
     * Tampilkan daftar dan pencarian artikel hukum (kompatibel MySQL & PostgreSQL).
     */
    public function articlesIndex(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));

        $query = Article::where('is_published', true)
            ->orderByDesc('published_at');

        if ($keyword !== '') {
            $pattern = '%' . Str::lower($keyword) . '%';
            $query->where(function ($subQuery) use ($pattern): void {
                $subQuery->whereRaw('LOWER(title) LIKE LOWER(?)', [$pattern])
                    ->orWhereRaw('LOWER(COALESCE(category, \'\')) LIKE LOWER(?)', [$pattern])
                    ->orWhereRaw('LOWER(COALESCE(excerpt, \'\')) LIKE LOWER(?)', [$pattern])
                    ->orWhereRaw('LOWER(content) LIKE LOWER(?)', [$pattern]);
            });
        }

        $articles = $query->paginate(9)->withQueryString();

        return view('public.articles.index', [
            'articles' => $articles,
            'keyword' => $keyword,
        ]);
    }

    /**
     * Tampilkan detail artikel hukum berdasarkan slug.
     */
    public function articlesShow(string $slug): View
    {
        $article = Article::where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedArticles = Article::where('is_published', true)
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->take(2)
            ->get();

        return view('public.articles.show', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
        ]);
    }
}
