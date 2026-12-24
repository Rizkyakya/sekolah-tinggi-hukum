<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\LegalService;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PortalAdminTest extends TestCase
{
    use DatabaseTransactions;

    public function test_health_endpoint_returns_json_ok(): void
    {
        $this->getJson('/health')
            ->assertOk()
            ->assertJson([
                'status' => 'ok',
            ]);
    }

    public function test_public_pages_return_ok_with_seeded_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('Sekolah Tinggi Hukum');
        $this->get('/berita')->assertOk();
        $this->get('/berita/seminar-nasional-kuhp-baru')->assertOk();
        $this->get('/pengumuman')->assertOk();
        $this->get('/pengumuman/jadwal-uas-ganjil-2026')->assertOk();
        $this->get('/program-studi')->assertOk();
        $this->get('/fasilitas')->assertOk();
        $this->get('/layanan-bantuan-hukum')->assertOk()->assertSee('Konsultasi Hukum Pidana');
        $this->get('/artikel-hukum')->assertOk()->assertSee('Keadilan Restoratif');
        $this->get('/artikel-hukum?q=restoratif')->assertOk()->assertSee('Keadilan Restoratif');
        $this->get('/artikel-hukum?q=tidakadakecocokanxyz')->assertOk()->assertSee('Artikel tidak ditemukan');
        $this->get('/artikel-hukum/penerapan-asas-keadilan-restoratif')->assertOk();
    }

    public function test_draft_article_returns_404_on_public_detail(): void
    {
        Article::create([
            'title' => 'Artikel Draft Rahasia',
            'slug' => 'artikel-draft-rahasia',
            'category' => 'Hukum Pidana',
            'author_name' => 'Penulis Uji',
            'content' => 'Isi draft.',
            'is_published' => false,
        ]);

        $this->get('/artikel-hukum/artikel-draft-rahasia')->assertNotFound();
    }

    public function test_unauthenticated_admin_routes_redirect_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/layanan-bantuan-hukum')->assertRedirect('/admin/login');
        $this->get('/admin/artikel-hukum')->assertRedirect('/admin/login');
    }

    public function test_non_admin_user_receives_403_on_admin_panel(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_login_and_logout(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/admin/login')->assertOk();

        $this->post('/admin/login', [
            'email' => 'admin@sth-nusantara.ac.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => 'admin@sth-nusantara.ac.id',
            'password' => 'AdminSth2026!',
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertOk()->assertSee('Ringkasan Modul Portal');

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_crud_for_legal_services_and_articles(): void
    {
        $admin = User::create([
            'name' => 'Admin Uji',
            'email' => 'admin-uji@sth-nusantara.ac.id',
            'password' => Hash::make('Secret123!'),
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        // Legal Services CRUD
        $this->post('/admin/layanan-bantuan-hukum', [
            'name' => 'Konsultasi Hukum Keluarga',
            'slug' => '',
            'description' => 'Layanan konsultasi hukum keluarga gratis.',
            'requirements' => 'Membawa KTP.',
            'schedule' => 'Jumat 09.00-12.00',
            'contact_info' => '021-5550199',
            'sort_order' => 4,
            'is_active' => '1',
        ])->assertRedirect('/admin/layanan-bantuan-hukum');

        $service = LegalService::where('slug', 'konsultasi-hukum-keluarga')->firstOrFail();
        $this->assertTrue($service->is_active);

        $this->put("/admin/layanan-bantuan-hukum/{$service->id}", [
            'name' => 'Konsultasi Hukum Keluarga Updated',
            'slug' => 'konsultasi-hukum-keluarga',
            'description' => 'Layanan diperbarui.',
            'sort_order' => 5,
            'is_active' => '0',
        ])->assertRedirect('/admin/layanan-bantuan-hukum');

        $this->assertFalse($service->fresh()->is_active);

        $this->delete("/admin/layanan-bantuan-hukum/{$service->id}")
            ->assertRedirect('/admin/layanan-bantuan-hukum');
        $this->assertDatabaseMissing('legal_services', ['id' => $service->id]);

        // Articles CRUD (Draft -> Published)
        $this->post('/admin/artikel-hukum', [
            'title' => 'Artikel Hukum Baru',
            'slug' => '',
            'category' => 'Hukum Perdata',
            'author_name' => 'Dr. Uji',
            'excerpt' => 'Ringkasan singkat.',
            'content' => 'Isi lengkap artikel hukum baru.',
            'is_published' => '0',
        ])->assertRedirect('/admin/artikel-hukum');

        $article = Article::where('slug', 'artikel-hukum-baru')->firstOrFail();
        $this->assertFalse($article->is_published);
        $this->get('/artikel-hukum/artikel-hukum-baru')->assertNotFound();

        $this->put("/admin/artikel-hukum/{$article->id}", [
            'title' => 'Artikel Hukum Baru',
            'slug' => 'artikel-hukum-baru',
            'category' => 'Hukum Perdata',
            'author_name' => 'Dr. Uji',
            'excerpt' => 'Ringkasan singkat.',
            'content' => 'Isi lengkap artikel hukum baru.',
            'is_published' => '1',
        ])->assertRedirect('/admin/artikel-hukum');

        $this->assertTrue($article->fresh()->is_published);
        $this->get('/artikel-hukum/artikel-hukum-baru')->assertOk();
    }
}
