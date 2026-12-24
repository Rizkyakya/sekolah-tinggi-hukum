<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\Facility;
use App\Models\LegalService;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan ringkasan statistik 6 modul pada dashboard admin.
     */
    public function index(): View
    {
        $modules = [
            [
                'key' => 'berita',
                'title' => 'Berita Kampus',
                'icon' => 'newspaper',
                'total' => News::count(),
                'activeCount' => News::where('is_published', true)->count(),
                'inactiveCount' => News::where('is_published', false)->count(),
                'activeLabel' => 'Published',
                'inactiveLabel' => 'Draft',
            ],
            [
                'key' => 'pengumuman',
                'title' => 'Pengumuman',
                'icon' => 'campaign',
                'total' => Announcement::count(),
                'activeCount' => Announcement::where('is_published', true)->count(),
                'inactiveCount' => Announcement::where('is_published', false)->count(),
                'activeLabel' => 'Published',
                'inactiveLabel' => 'Draft',
            ],
            [
                'key' => 'program-studi',
                'title' => 'Program Studi',
                'icon' => 'school',
                'total' => StudyProgram::count(),
                'activeCount' => StudyProgram::where('is_active', true)->count(),
                'inactiveCount' => StudyProgram::where('is_active', false)->count(),
                'activeLabel' => 'Aktif',
                'inactiveLabel' => 'Nonaktif',
            ],
            [
                'key' => 'fasilitas',
                'title' => 'Fasilitas',
                'icon' => 'apartment',
                'total' => Facility::count(),
                'activeCount' => Facility::where('is_active', true)->count(),
                'inactiveCount' => Facility::where('is_active', false)->count(),
                'activeLabel' => 'Aktif',
                'inactiveLabel' => 'Nonaktif',
            ],
            [
                'key' => 'layanan-bantuan-hukum',
                'title' => 'Layanan Bantuan Hukum',
                'icon' => 'gavel',
                'total' => LegalService::count(),
                'activeCount' => LegalService::where('is_active', true)->count(),
                'inactiveCount' => LegalService::where('is_active', false)->count(),
                'activeLabel' => 'Aktif',
                'inactiveLabel' => 'Nonaktif',
            ],
            [
                'key' => 'artikel-hukum',
                'title' => 'Artikel Hukum',
                'icon' => 'menu_book',
                'total' => Article::count(),
                'activeCount' => Article::where('is_published', true)->count(),
                'inactiveCount' => Article::where('is_published', false)->count(),
                'activeLabel' => 'Published',
                'inactiveLabel' => 'Draft',
            ],
        ];

        return view('admin.dashboard', [
            'modules' => $modules,
        ]);
    }
}
