<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\Facility;
use App\Models\LegalService;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResourceCrudController extends Controller
{
    /**
     * Tampilkan daftar data modul admin beserta filter status.
     */
    public function index(Request $request, string $module): View
    {
        $config = $this->moduleConfig($module);
        $modelClass = $config['model'];
        $statusField = $config['statusField'];
        $statusFilter = (string) $request->query('status', 'all');

        $query = $modelClass::query();

        if ($statusFilter === 'active') {
            $query->where($statusField, true);
        } elseif ($statusFilter === 'inactive') {
            $query->where($statusField, false);
        }

        $items = $query
            ->orderBy($config['orderBy'][0], $config['orderBy'][1])
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => $modelClass::count(),
            'active' => $modelClass::where($statusField, true)->count(),
            'inactive' => $modelClass::where($statusField, false)->count(),
        ];

        return view('admin.crud.index', [
            'module' => $module,
            'config' => $config,
            'items' => $items,
            'counts' => $counts,
            'statusFilter' => $statusFilter,
        ]);
    }

    /**
     * Tampilkan form tambah data modul.
     */
    public function create(string $module): View
    {
        $config = $this->moduleConfig($module);

        return view('admin.crud.form', [
            'module' => $module,
            'config' => $config,
            'item' => null,
        ]);
    }

    /**
     * Simpan data baru modul setelah validasi server-side.
     */
    public function store(Request $request, string $module): RedirectResponse
    {
        $config = $this->moduleConfig($module);
        $validated = $this->validatePayload($request, $config);

        if ($config['hasUser']) {
            $validated['user_id'] = Auth::id();
        }

        $modelClass = $config['model'];
        $modelClass::create($validated);

        return redirect()
            ->route('admin.crud.index', ['module' => $module])
            ->with('success', "{$config['singular']} berhasil ditambahkan.");
    }

    /**
     * Tampilkan form ubah data modul.
     */
    public function edit(string $module, int $id): View
    {
        $config = $this->moduleConfig($module);
        $item = $this->findOrFail($config['model'], $id);

        return view('admin.crud.form', [
            'module' => $module,
            'config' => $config,
            'item' => $item,
        ]);
    }

    /**
     * Perbarui data modul yang ada.
     */
    public function update(Request $request, string $module, int $id): RedirectResponse
    {
        $config = $this->moduleConfig($module);
        $item = $this->findOrFail($config['model'], $id);
        $validated = $this->validatePayload($request, $config, $item->id);

        $item->update($validated);

        return redirect()
            ->route('admin.crud.index', ['module' => $module])
            ->with('success', "{$config['singular']} berhasil diperbarui.");
    }

    /**
     * Hapus data modul.
     */
    public function destroy(string $module, int $id): RedirectResponse
    {
        $config = $this->moduleConfig($module);
        $item = $this->findOrFail($config['model'], $id);
        $item->delete();

        return redirect()
            ->route('admin.crud.index', ['module' => $module])
            ->with('success', "{$config['singular']} berhasil dihapus.");
    }

    private function findOrFail(string $modelClass, int $id): Model
    {
        return $modelClass::findOrFail($id);
    }

    /**
     * Validasi input berdasarkan konfigurasi modul dan normalisasi slug/boolean.
     */
    private function validatePayload(Request $request, array $config, ?int $ignoreId = null): array
    {
        $titleField = $config['titleField'];
        $rawSlug = trim((string) $request->input('slug', ''));
        $baseForSlug = $rawSlug !== '' ? $rawSlug : (string) $request->input($titleField, '');
        $request->merge(['slug' => Str::slug($baseForSlug)]);

        $rules = [
            'slug' => ['required', 'string', 'max:255', Rule::unique($config['table'], 'slug')->ignore($ignoreId)],
            $config['statusField'] => ['required', 'boolean'],
        ];

        foreach ($config['fields'] as $field) {
            $rules[$field['name']] = $field['rules'];
        }

        $validated = $request->validate($rules);
        $validated[$config['statusField']] = $request->boolean($config['statusField']);

        if (array_key_exists('published_at', $validated) && empty($validated['published_at']) && $validated[$config['statusField']]) {
            $validated['published_at'] = now();
        }

        return $validated;
    }

    /**
     * Definisi konfigurasi terpusat untuk 6 modul CRUD admin.
     */
    private function moduleConfig(string $module): array
    {
        $modules = [
            'berita' => [
                'model' => News::class,
                'table' => 'news',
                'label' => 'Berita',
                'singular' => 'Berita',
                'subtitle' => 'Kelola publikasi berita, seminar, dan kegiatan kemahasiswaan.',
                'icon' => 'newspaper',
                'titleField' => 'title',
                'statusField' => 'is_published',
                'statusLabels' => ['Published', 'Draft'],
                'hasUser' => true,
                'orderBy' => ['published_at', 'desc'],
                'fields' => [
                    ['name' => 'title', 'label' => 'Judul Berita', 'type' => 'text', 'rules' => ['required', 'string', 'max:255'], 'full' => true],
                    ['name' => 'published_at', 'label' => 'Tanggal Publikasi', 'type' => 'datetime-local', 'rules' => ['nullable', 'date'], 'full' => false],
                    ['name' => 'image_path', 'label' => 'URL / Path Gambar (Opsional)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:500'], 'full' => false],
                    ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'string'], 'full' => true],
                    ['name' => 'content', 'label' => 'Isi Berita', 'type' => 'textarea', 'rows' => 8, 'rules' => ['required', 'string'], 'full' => true],
                ],
            ],
            'pengumuman' => [
                'model' => Announcement::class,
                'table' => 'announcements',
                'label' => 'Pengumuman',
                'singular' => 'Pengumuman',
                'subtitle' => 'Kelola pengumuman akademik, jadwal ujian, dan pemberitahuan resmi.',
                'icon' => 'campaign',
                'titleField' => 'title',
                'statusField' => 'is_published',
                'statusLabels' => ['Published', 'Draft'],
                'hasUser' => true,
                'orderBy' => ['published_at', 'desc'],
                'fields' => [
                    ['name' => 'title', 'label' => 'Judul Pengumuman', 'type' => 'text', 'rules' => ['required', 'string', 'max:255'], 'full' => true],
                    ['name' => 'published_at', 'label' => 'Tanggal Terbit', 'type' => 'datetime-local', 'rules' => ['nullable', 'date'], 'full' => false],
                    ['name' => 'expired_at', 'label' => 'Berlaku Hingga (Opsional)', 'type' => 'datetime-local', 'rules' => ['nullable', 'date'], 'full' => false],
                    ['name' => 'content', 'label' => 'Isi Pengumuman', 'type' => 'textarea', 'rows' => 8, 'rules' => ['required', 'string'], 'full' => true],
                ],
            ],
            'program-studi' => [
                'model' => StudyProgram::class,
                'table' => 'study_programs',
                'label' => 'Program Studi',
                'singular' => 'Program Studi',
                'subtitle' => 'Kelola daftar program studi, jenjang, dan status akreditasi.',
                'icon' => 'school',
                'titleField' => 'name',
                'statusField' => 'is_active',
                'statusLabels' => ['Aktif', 'Nonaktif'],
                'hasUser' => false,
                'orderBy' => ['sort_order', 'asc'],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama Program Studi', 'type' => 'text', 'rules' => ['required', 'string', 'max:255'], 'full' => true],
                    ['name' => 'degree', 'label' => 'Jenjang (mis. S1, S2)', 'type' => 'text', 'rules' => ['required', 'string', 'max:50'], 'full' => false],
                    ['name' => 'accreditation', 'label' => 'Akreditasi (mis. Unggul, B)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:50'], 'full' => false],
                    ['name' => 'sort_order', 'label' => 'Urutan Tampil', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0'], 'full' => false, 'default' => 0],
                    ['name' => 'description', 'label' => 'Deskripsi Program Studi', 'type' => 'textarea', 'rows' => 6, 'rules' => ['required', 'string'], 'full' => true],
                ],
            ],
            'fasilitas' => [
                'model' => Facility::class,
                'table' => 'facilities',
                'label' => 'Fasilitas',
                'singular' => 'Fasilitas',
                'subtitle' => 'Kelola informasi fasilitas kampus seperti ruang peradilan semu dan perpustakaan.',
                'icon' => 'apartment',
                'titleField' => 'name',
                'statusField' => 'is_active',
                'statusLabels' => ['Aktif', 'Nonaktif'],
                'hasUser' => false,
                'orderBy' => ['sort_order', 'asc'],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama Fasilitas', 'type' => 'text', 'rules' => ['required', 'string', 'max:255'], 'full' => true],
                    ['name' => 'image_path', 'label' => 'URL / Path Gambar (Opsional)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:500'], 'full' => false],
                    ['name' => 'sort_order', 'label' => 'Urutan Tampil', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0'], 'full' => false, 'default' => 0],
                    ['name' => 'description', 'label' => 'Deskripsi Fasilitas', 'type' => 'textarea', 'rows' => 6, 'rules' => ['required', 'string'], 'full' => true],
                ],
            ],
            'layanan-bantuan-hukum' => [
                'model' => LegalService::class,
                'table' => 'legal_services',
                'label' => 'Layanan Bantuan Hukum',
                'singular' => 'Layanan Bantuan Hukum',
                'subtitle' => 'Kelola daftar layanan Klinik Bantuan Hukum beserta persyaratan, jadwal, dan kontak.',
                'icon' => 'gavel',
                'titleField' => 'name',
                'statusField' => 'is_active',
                'statusLabels' => ['Aktif', 'Nonaktif'],
                'hasUser' => false,
                'orderBy' => ['sort_order', 'asc'],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama Layanan', 'type' => 'text', 'rules' => ['required', 'string', 'max:255'], 'full' => true],
                    ['name' => 'schedule', 'label' => 'Jadwal Layanan', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255'], 'full' => false],
                    ['name' => 'contact_info', 'label' => 'Kontak / Narahubung', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255'], 'full' => false],
                    ['name' => 'sort_order', 'label' => 'Urutan Tampil', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0'], 'full' => false, 'default' => 0],
                    ['name' => 'requirements', 'label' => 'Persyaratan / Sasaran Penerima', 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'string'], 'full' => true],
                    ['name' => 'description', 'label' => 'Deskripsi Layanan', 'type' => 'textarea', 'rows' => 5, 'rules' => ['required', 'string'], 'full' => true],
                ],
            ],
            'artikel-hukum' => [
                'model' => Article::class,
                'table' => 'articles',
                'label' => 'Artikel Hukum',
                'singular' => 'Artikel Hukum',
                'subtitle' => 'Kelola publikasi artikel hukum, kajian ilmiah, dan opini akademisi.',
                'icon' => 'menu_book',
                'titleField' => 'title',
                'statusField' => 'is_published',
                'statusLabels' => ['Published', 'Draft'],
                'hasUser' => true,
                'orderBy' => ['published_at', 'desc'],
                'fields' => [
                    ['name' => 'title', 'label' => 'Judul Artikel', 'type' => 'text', 'rules' => ['required', 'string', 'max:255'], 'full' => true],
                    ['name' => 'category', 'label' => 'Kategori / Bidang Hukum', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:100'], 'full' => false],
                    ['name' => 'author_name', 'label' => 'Nama Penulis', 'type' => 'text', 'rules' => ['required', 'string', 'max:255'], 'full' => false],
                    ['name' => 'published_at', 'label' => 'Tanggal Publikasi', 'type' => 'datetime-local', 'rules' => ['nullable', 'date'], 'full' => false],
                    ['name' => 'image_path', 'label' => 'URL / Path Gambar Sampul (Opsional)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:500'], 'full' => false],
                    ['name' => 'excerpt', 'label' => 'Ringkasan Artikel', 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'string'], 'full' => true],
                    ['name' => 'content', 'label' => 'Isi Artikel Hukum', 'type' => 'textarea', 'rows' => 10, 'rules' => ['required', 'string'], 'full' => true],
                ],
            ],
        ];

        abort_unless(isset($modules[$module]), 404);

        return $modules[$module];
    }
}
