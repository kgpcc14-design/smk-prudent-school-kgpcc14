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

class LibraryController extends Controller
{
    public function home(): View
    {
        $settings = LibrarySetting::allKeyed();

        return view('library.home', [
            'settings' => $settings,
            'totalBooks' => LibraryBook::query()->count(),
            'availableBooks' => LibraryBook::query()->where('availability_status', 'Tersedia')->count(),
            'totalCategories' => LibraryCategory::query()->count(),
            'totalVisits' => LibraryVisit::query()->count(),
            'totalNews' => LibraryNews::query()->count(),
            'latestBooks' => LibraryBook::with('category')->latest()->take(4)->get(),
            'recommendedBooks' => LibraryBook::with('category')->where('is_recommended', true)->latest()->take(4)->get(),
            'latestNews' => LibraryNews::query()->orderByDesc('published_date')->take(3)->get(),
            'galleryPreview' => LibraryGallery::query()->latest()->take(4)->get(),
        ]);
    }

    public function about(): View
    {
        return view('library.about', [
            'settings' => LibrarySetting::allKeyed(),
        ]);
    }

    public function catalog(Request $request): View
    {
        $query = LibraryBook::with('category');

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('author', 'like', '%' . $search . '%')
                    ->orWhere('publisher', 'like', '%' . $search . '%')
                    ->orWhere('code', 'like', '%' . $search . '%');
            });
        }

        $categorySlug = (string) $request->query('kategori', '');
        if ($categorySlug !== '') {
            $query->whereHas('category', function ($q) use ($categorySlug): void {
                $q->where('slug', $categorySlug);
            });
        }

        $year = (string) $request->query('tahun', '');
        if ($year !== '' && is_numeric($year)) {
            $query->where('publication_year', (int) $year);
        }

        $sort = (string) $request->query('urut', 'terbaru');
        match ($sort) {
            'judul' => $query->orderBy('title'),
            'kode' => $query->orderBy('code'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),
        };

        $years = LibraryBook::query()
            ->select('publication_year')
            ->distinct()
            ->orderByDesc('publication_year')
            ->pluck('publication_year');

        return view('library.catalog', [
            'settings' => LibrarySetting::allKeyed(),
            'books' => $query->paginate(9)->withQueryString(),
            'categories' => LibraryCategory::withCount('books')->orderBy('name')->get(),
            'years' => $years,
            'filters' => [
                'q' => $search,
                'kategori' => $categorySlug,
                'tahun' => $year,
                'urut' => $sort,
            ],
        ]);
    }

    public function showBook(LibraryBook $book): View
    {
        $book->load('category');
        $relatedBooks = LibraryBook::with('category')
            ->where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->take(4)
            ->get();

        return view('library.book-detail', [
            'settings' => LibrarySetting::allKeyed(),
            'book' => $book,
            'relatedBooks' => $relatedBooks,
        ]);
    }

    public function rules(): View
    {
        return view('library.rules', [
            'settings' => LibrarySetting::allKeyed(),
        ]);
    }

    public function guide(): View
    {
        return view('library.guide', [
            'settings' => LibrarySetting::allKeyed(),
        ]);
    }

    public function services(): View
    {
        return view('library.services', [
            'settings' => LibrarySetting::allKeyed(),
        ]);
    }

    public function news(): View
    {
        return view('library.news', [
            'settings' => LibrarySetting::allKeyed(),
            'newsList' => LibraryNews::query()->orderByDesc('published_date')->paginate(6),
        ]);
    }

    public function showNews(LibraryNews $news): View
    {
        return view('library.news-detail', [
            'settings' => LibrarySetting::allKeyed(),
            'news' => $news,
            'otherNews' => LibraryNews::query()->where('id', '!=', $news->id)->orderByDesc('published_date')->take(3)->get(),
        ]);
    }

    public function gallery(): View
    {
        return view('library.gallery', [
            'settings' => LibrarySetting::allKeyed(),
            'galleries' => LibraryGallery::query()->latest()->get(),
        ]);
    }

    public function faq(): View
    {
        return view('library.faq', [
            'settings' => LibrarySetting::allKeyed(),
        ]);
    }

    public function contact(): View
    {
        return view('library.contact', [
            'settings' => LibrarySetting::allKeyed(),
        ]);
    }

    public function storeVisit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'visitor_name' => ['required', 'string', 'max:120'],
            'visitor_class_or_role' => ['required', 'string', 'max:100'],
            'purpose' => ['required', 'string', 'max:160'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        LibraryVisit::query()->create([
            ...$validated,
            'visited_at' => now(),
        ]);

        return back()->with('success', 'Terima kasih! Data kunjungan digital Anda telah berhasil dicatat.');
    }
}
