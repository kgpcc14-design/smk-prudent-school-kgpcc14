<?php

namespace App\Http\Controllers;

use App\Models\LibraryBook;
use App\Models\LibraryCategory;
use App\Models\LibraryGallery;
use App\Models\LibraryNews;
use App\Models\LibrarySetting;
use App\Models\LibraryVisit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LibraryAdminController extends Controller
{
    public function dashboard(): View
    {
        return view('library.admin.dashboard', [
            'stats' => [
                'books' => LibraryBook::query()->count(),
                'available_books' => LibraryBook::query()->where('availability_status', 'Tersedia')->count(),
                'categories' => LibraryCategory::query()->count(),
                'news' => LibraryNews::query()->count(),
                'galleries' => LibraryGallery::query()->count(),
                'visits' => LibraryVisit::query()->count(),
            ],
            'recentVisits' => LibraryVisit::query()->latest('visited_at')->take(5)->get(),
            'recentBooks' => LibraryBook::with('category')->latest()->take(5)->get(),
        ]);
    }

    public function books(): View
    {
        return view('library.admin.books', [
            'books' => LibraryBook::with('category')->latest()->paginate(12),
            'categories' => LibraryCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function storeBook(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:library_categories,id'],
            'code' => ['required', 'string', 'max:50', 'unique:library_books,code'],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'publisher' => ['required', 'string', 'max:150'],
            'publication_year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'synopsis' => ['required', 'string', 'max:3000'],
            'availability_status' => ['required', Rule::in(['Tersedia', 'Dipinjam', 'Arsip'])],
            'cover_image' => ['nullable', 'image', 'max:2048'],
            'is_recommended' => ['nullable', 'boolean'],
            'is_demo' => ['nullable', 'boolean'],
        ]);

        $coverPath = 'images/library/cover-navy.svg';
        if ($request->hasFile('cover_image')) {
            $coverPath = $this->storeUpload($request->file('cover_image'), 'covers');
        }

        LibraryBook::query()->create([
            'category_id' => $validated['category_id'],
            'code' => $validated['code'],
            'title' => $validated['title'],
            'author' => $validated['author'],
            'publisher' => $validated['publisher'],
            'publication_year' => $validated['publication_year'],
            'synopsis' => $validated['synopsis'],
            'availability_status' => $validated['availability_status'],
            'cover_image' => $coverPath,
            'is_recommended' => $request->boolean('is_recommended'),
            'is_demo' => $request->boolean('is_demo'),
        ]);

        return back()->with('success', 'Buku berhasil ditambahkan ke katalog.');
    }

    public function updateBook(Request $request, LibraryBook $book): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:library_categories,id'],
            'code' => ['required', 'string', 'max:50', Rule::unique('library_books', 'code')->ignore($book->id)],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'publisher' => ['required', 'string', 'max:150'],
            'publication_year' => ['required', 'integer', 'min:1900', 'max:2100'],
            'synopsis' => ['required', 'string', 'max:3000'],
            'availability_status' => ['required', Rule::in(['Tersedia', 'Dipinjam', 'Arsip'])],
            'cover_image' => ['nullable', 'image', 'max:2048'],
            'is_recommended' => ['nullable', 'boolean'],
            'is_demo' => ['nullable', 'boolean'],
        ]);

        $coverPath = $book->cover_image;
        if ($request->hasFile('cover_image')) {
            $coverPath = $this->storeUpload($request->file('cover_image'), 'covers');
        }

        $book->update([
            'category_id' => $validated['category_id'],
            'code' => $validated['code'],
            'title' => $validated['title'],
            'author' => $validated['author'],
            'publisher' => $validated['publisher'],
            'publication_year' => $validated['publication_year'],
            'synopsis' => $validated['synopsis'],
            'availability_status' => $validated['availability_status'],
            'cover_image' => $coverPath,
            'is_recommended' => $request->boolean('is_recommended'),
            'is_demo' => $request->boolean('is_demo'),
        ]);

        return back()->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroyBook(LibraryBook $book): RedirectResponse
    {
        $book->delete();

        return back()->with('success', 'Buku berhasil dihapus dari katalog.');
    }

    public function categories(): View
    {
        return view('library.admin.categories', [
            'categories' => LibraryCategory::withCount('books')->orderBy('name')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:library_categories,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        LibraryCategory::query()->create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Kategori buku berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, LibraryCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('library_categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Kategori buku berhasil diperbarui.');
    }

    public function destroyCategory(LibraryCategory $category): RedirectResponse
    {
        if ($category->books()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki buku.');
        }

        $category->delete();

        return back()->with('success', 'Kategori buku berhasil dihapus.');
    }

    public function news(): View
    {
        return view('library.admin.news', [
            'newsList' => LibraryNews::query()->orderByDesc('published_date')->paginate(10),
        ]);
    }

    public function storeNews(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:80'],
            'published_date' => ['required', 'date'],
            'content' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_demo' => ['nullable', 'boolean'],
        ]);

        $imagePath = 'images/library/hero-library.svg';
        if ($request->hasFile('image')) {
            $imagePath = $this->storeUpload($request->file('image'), 'news');
        }

        LibraryNews::query()->create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'published_date' => $validated['published_date'],
            'content' => $validated['content'],
            'image' => $imagePath,
            'is_demo' => $request->boolean('is_demo'),
        ]);

        return back()->with('success', 'Berita/pengumuman berhasil diterbitkan.');
    }

    public function updateNews(Request $request, LibraryNews $news): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:80'],
            'published_date' => ['required', 'date'],
            'content' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_demo' => ['nullable', 'boolean'],
        ]);

        $imagePath = $news->image;
        if ($request->hasFile('image')) {
            $imagePath = $this->storeUpload($request->file('image'), 'news');
        }

        $news->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'published_date' => $validated['published_date'],
            'content' => $validated['content'],
            'image' => $imagePath,
            'is_demo' => $request->boolean('is_demo'),
        ]);

        return back()->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroyNews(LibraryNews $news): RedirectResponse
    {
        $news->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }

    public function gallery(): View
    {
        return view('library.admin.gallery', [
            'galleries' => LibraryGallery::query()->latest()->paginate(12),
        ]);
    }

    public function storeGallery(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'caption' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:2048'],
            'is_demo' => ['nullable', 'boolean'],
        ]);

        $imagePath = $this->storeUpload($request->file('image'), 'gallery');

        LibraryGallery::query()->create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'caption' => $validated['caption'] ?? null,
            'image' => $imagePath,
            'is_demo' => $request->boolean('is_demo'),
        ]);

        return back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function destroyGallery(LibraryGallery $gallery): RedirectResponse
    {
        $gallery->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    public function visits(): View
    {
        return view('library.admin.visits', [
            'visits' => LibraryVisit::query()->latest('visited_at')->paginate(20),
        ]);
    }

    public function destroyVisit(LibraryVisit $visit): RedirectResponse
    {
        $visit->delete();

        return back()->with('success', 'Catatan kunjungan dihapus.');
    }

    public function settings(): View
    {
        return view('library.admin.settings', [
            'settings' => LibrarySetting::allKeyed(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $keys = [
            'library_name',
            'institution_name',
            'tagline',
            'subtagline',
            'about_history',
            'about_profile',
            'about_vision',
            'about_mission',
            'about_goals',
            'about_org_structure',
            'about_facilities',
            'service_borrow_procedure',
            'service_return_procedure',
            'service_damaged_policy',
            'contact_address',
            'contact_location',
            'contact_hours',
            'contact_email',
            'contact_phone',
            'contact_maps_url',
        ];

        $rules = [];
        foreach ($keys as $key) {
            $rules[$key] = ['nullable', 'string', 'max:5000'];
        }

        $validated = $request->validate($rules);

        foreach ($keys as $key) {
            LibrarySetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $validated[$key] ?? '']
            );
        }

        return back()->with('success', 'Informasi perpustakaan berhasil diperbarui.');
    }

    private function storeUpload(UploadedFile $file, string $folder): string
    {
        $targetDir = public_path('uploads/library/' . $folder);
        if (! File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
        $file->move($targetDir, $filename);

        return 'uploads/library/' . $folder . '/' . $filename;
    }
}
