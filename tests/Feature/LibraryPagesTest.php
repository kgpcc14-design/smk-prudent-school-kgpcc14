<?php

namespace Tests\Feature;

use App\Models\LibraryBook;
use App\Models\LibraryCategory;
use App\Models\LibraryNews;
use App\Models\User;
use Database\Seeders\LibrarySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(LibrarySeeder::class);
    }

    public function test_all_public_library_pages_load_successfully(): void
    {
        $this->get(route('library.home'))
            ->assertStatus(200)
            ->assertSee('BEYOND THE PAGES.')
            ->assertSee('Every Book Opens a New World.');

        $this->get(route('library.about'))
            ->assertStatus(200)
            ->assertSee('SMK Manajemen Perkantoran PRUDENT SCHOOL')
            ->assertSee('Sebuah kantor pembelajaran di taman kehidupan');
        $this->get(route('library.catalog'))
            ->assertStatus(200)
            ->assertSee('13 KATEGORI KOLEKSI')
            ->assertDontSee('DATA DEMO');
        $this->get(route('library.rules'))->assertStatus(200)->assertSee('Tata Tertib Perpustakaan');
        $this->get(route('library.guide'))->assertStatus(200)->assertSee('Panduan Pengunjung');
        $this->get(route('library.services'))->assertStatus(200)->assertSee('Layanan Perpustakaan');
        $this->get(route('library.news'))->assertStatus(200)->assertSee('Informasi');
        $this->get(route('library.gallery'))->assertStatus(200)->assertSee('EXPLORE OUR LIBRARY');
        $this->get(route('library.faq'))->assertStatus(200)->assertSee('FAQ');
        $this->get(route('library.contact'))->assertStatus(200)->assertSee('Kontak');

        $book = LibraryBook::query()->firstOrFail();
        $this->get(route('library.book', $book))->assertStatus(200)->assertSee($book->title);
    }

    public function test_catalog_search_and_category_filter_work(): void
    {
        $response = $this->get(route('library.catalog', ['q' => 'PL-EKB-01']));
        $response->assertStatus(200);
        $response->assertSee('Pengantar Ekonomi dan Bisnis');

        $catResponse = $this->get(route('library.catalog', ['kategori' => 'kewirausahaan']));
        $catResponse->assertStatus(200);
        $catResponse->assertSee('Prakarya dan Kewirausahaan');
    }

    public function test_visitor_can_submit_digital_visit_form(): void
    {
        $response = $this->post(route('library.visit.store'), [
            'visitor_name' => 'Budi Santoso',
            'visitor_class_or_role' => 'XI DKV',
            'purpose' => 'Membaca di Tempat',
            'notes' => 'Membaca buku desain',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('library_visits', [
            'visitor_name' => 'Budi Santoso',
            'visitor_class_or_role' => 'XI DKV',
        ]);
    }

    public function test_admin_routes_are_protected_from_guests_and_non_admins(): void
    {
        $this->get(route('library.admin.dashboard'))
            ->assertRedirect(route('library.admin.login'));

        $nonAdmin = User::factory()->create(['is_admin' => false]);
        $this->actingAs($nonAdmin)
            ->get(route('library.admin.dashboard'))
            ->assertRedirect(route('library.admin.login'));
    }

    public function test_admin_can_login_and_create_book(): void
    {
        $admin = User::query()->where('email', 'admin@prudentlibrary.local')->firstOrFail();
        $category = LibraryCategory::query()->firstOrFail();

        $this->actingAs($admin)
            ->get(route('library.admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Admin Prudent Library');

        $this->actingAs($admin)
            ->post(route('library.admin.books.store'), [
                'category_id' => $category->id,
                'code' => 'PL-999',
                'title' => 'Buku Uji Coba Admin',
                'author' => 'Penulis Uji',
                'publisher' => 'Penerbit Uji',
                'publication_year' => 2026,
                'synopsis' => 'Sinopsis buku uji coba.',
                'availability_status' => 'Tersedia',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('library_books', [
            'code' => 'PL-999',
            'title' => 'Buku Uji Coba Admin',
        ]);
    }
}
