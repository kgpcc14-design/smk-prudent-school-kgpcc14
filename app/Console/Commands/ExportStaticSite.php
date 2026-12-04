<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ExportStaticSite extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'site:export-static {--output=docs : Output directory relative to project root}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export the Laravel website into a static HTML site for GitHub Pages';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $outputDir = base_path((string) $this->option('output'));

        if (File::isDirectory($outputDir)) {
            File::deleteDirectory($outputDir);
        }

        File::makeDirectory($outputDir, 0755, true);
        File::makeDirectory($outputDir . DIRECTORY_SEPARATOR . 'tanaman', 0755, true);
        File::makeDirectory($outputDir . DIRECTORY_SEPARATOR . 'perpustakaan', 0755, true);
        File::makeDirectory($outputDir . DIRECTORY_SEPARATOR . 'perpustakaan' . DIRECTORY_SEPARATOR . 'katalog', 0755, true);

        foreach (['css', 'js', 'images', 'videos', 'docs'] as $assetDir) {
            $source = public_path($assetDir);
            if (File::isDirectory($source)) {
                File::copyDirectory($source, $outputDir . DIRECTORY_SEPARATOR . $assetDir);
            }
        }

        $plants = config('plants', []);
        $baseUrl = rtrim((string) config('app.url'), '/');

        // Export home page (/)
        $homeHtml = view('home', ['plants' => $plants])->render();
        $homeHtml = $this->rewriteUrlsForStatic($homeHtml, $baseUrl, $plants, '.');
        File::put($outputDir . DIRECTORY_SEPARATOR . 'index.html', $homeHtml);

        // Export catalog page (/tanaman)
        $catalogHtml = view('plants.index', ['plants' => $plants])->render();
        $catalogHtml = $this->rewriteUrlsForStatic($catalogHtml, $baseUrl, $plants, '..');
        File::put($outputDir . DIRECTORY_SEPARATOR . 'tanaman' . DIRECTORY_SEPARATOR . 'index.html', $catalogHtml);

        // Export each plant detail page (/tanaman/{slug})
        foreach ($plants as $plant) {
            $otherPlants = array_values(array_filter(
                $plants,
                fn (array $item): bool => $item['slug'] !== $plant['slug']
            ));

            $detailHtml = view('plants.show', [
                'plant' => $plant,
                'otherPlants' => $otherPlants,
            ])->render();
            $detailHtml = $this->rewriteUrlsForStatic($detailHtml, $baseUrl, $plants, '..');
            File::put(
                $outputDir . DIRECTORY_SEPARATOR . 'tanaman' . DIRECTORY_SEPARATOR . $plant['slug'] . '.html',
                $detailHtml
            );
        }

        // Export Prudent Library static pages (/perpustakaan/*)
        $this->exportLibraryPages($outputDir, $baseUrl);

        // Prevent GitHub Pages from ignoring files with Jekyll
        File::put($outputDir . DIRECTORY_SEPARATOR . '.nojekyll', '');

        $this->info('Static site exported to: ' . $outputDir);

        return self::SUCCESS;
    }

    /**
     * Rewrite Laravel absolute URLs into relative static paths.
     *
     * @param  array<int, array<string, mixed>>  $plants
     */
    private function rewriteUrlsForStatic(string $html, string $baseUrl, array $plants, string $prefix): string
    {
        if ($baseUrl !== '') {
            $html = str_replace($baseUrl . '/', $prefix . '/', $html);
            $html = str_replace($baseUrl, $prefix . '/index.html', $html);
        }

        foreach ($plants as $plant) {
            $slug = $plant['slug'];
            $html = str_replace(
                'href="' . $prefix . '/tanaman/' . $slug . '"',
                'href="' . $prefix . '/tanaman/' . $slug . '.html"',
                $html
            );
        }

        $html = str_replace('href="' . $prefix . '/tanaman"', 'href="' . $prefix . '/tanaman/index.html"', $html);
        $html = str_replace('href="' . $prefix . '/perpustakaan"', 'href="' . $prefix . '/perpustakaan/index.html"', $html);
        $html = str_replace('href="' . $prefix . '/"', 'href="' . $prefix . '/index.html"', $html);

        return $html;
    }

    private function exportLibraryPages(string $outputDir, string $baseUrl): void
    {
        $settings = \App\Models\LibrarySetting::allKeyed();
        $books = \App\Models\LibraryBook::with('category')->latest()->get();
        $categories = \App\Models\LibraryCategory::withCount('books')->orderBy('name')->get();
        $newsList = \App\Models\LibraryNews::query()->orderByDesc('published_date')->paginate(6);
        $galleries = \App\Models\LibraryGallery::query()->latest()->get();
        $years = \App\Models\LibraryBook::query()->select('publication_year')->distinct()->orderByDesc('publication_year')->pluck('publication_year');

        $pages = [
            'index.html' => view('library.home', [
                'settings' => $settings,
                'totalBooks' => $books->count(),
                'availableBooks' => $books->where('availability_status', 'Tersedia')->count(),
                'totalCategories' => $categories->count(),
                'totalVisits' => \App\Models\LibraryVisit::query()->count(),
                'totalNews' => $newsList->total(),
                'latestBooks' => $books->take(4),
                'recommendedBooks' => $books->where('is_recommended', true)->take(4),
                'latestNews' => \App\Models\LibraryNews::query()->orderByDesc('published_date')->take(3)->get(),
                'galleryPreview' => $galleries->take(4),
            ])->render(),
            'tentang-kami.html' => view('library.about', ['settings' => $settings])->render(),
            'katalog.html' => view('library.catalog', [
                'settings' => $settings,
                'books' => \App\Models\LibraryBook::with('category')->latest()->paginate(9),
                'categories' => $categories,
                'years' => $years,
                'filters' => ['q' => '', 'kategori' => '', 'tahun' => '', 'urut' => 'terbaru'],
            ])->render(),
            'tata-tertib.html' => view('library.rules', ['settings' => $settings])->render(),
            'panduan.html' => view('library.guide', ['settings' => $settings])->render(),
            'layanan.html' => view('library.services', ['settings' => $settings])->render(),
            'berita.html' => view('library.news', ['settings' => $settings, 'newsList' => $newsList])->render(),
            'galeri.html' => view('library.gallery', ['settings' => $settings, 'galleries' => $galleries])->render(),
            'faq.html' => view('library.faq', ['settings' => $settings])->render(),
            'kontak.html' => view('library.contact', ['settings' => $settings])->render(),
        ];

        $libDir = $outputDir . DIRECTORY_SEPARATOR . 'perpustakaan';
        foreach ($pages as $filename => $html) {
            File::put($libDir . DIRECTORY_SEPARATOR . $filename, $this->rewriteLibraryUrls($html, $baseUrl, '..'));
        }

        foreach ($books as $book) {
            $related = $books->where('category_id', $book->category_id)->where('id', '!=', $book->id)->take(4);
            $html = view('library.book-detail', ['settings' => $settings, 'book' => $book, 'relatedBooks' => $related])->render();
            File::put($libDir . DIRECTORY_SEPARATOR . 'katalog' . DIRECTORY_SEPARATOR . $book->id . '.html', $this->rewriteLibraryUrls($html, $baseUrl, '../..'));
        }
    }

    private function rewriteLibraryUrls(string $html, string $baseUrl, string $rootPrefix): string
    {
        if ($baseUrl !== '') {
            $html = str_replace($baseUrl . '/', $rootPrefix . '/', $html);
        }

        $map = [
            'href="' . $rootPrefix . '/perpustakaan"' => 'href="' . $rootPrefix . '/perpustakaan/index.html"',
            'href="' . $rootPrefix . '/perpustakaan/tentang-kami"' => 'href="' . $rootPrefix . '/perpustakaan/tentang-kami.html"',
            'href="' . $rootPrefix . '/perpustakaan/katalog"' => 'href="' . $rootPrefix . '/perpustakaan/katalog.html"',
            'href="' . $rootPrefix . '/perpustakaan/tata-tertib"' => 'href="' . $rootPrefix . '/perpustakaan/tata-tertib.html"',
            'href="' . $rootPrefix . '/perpustakaan/panduan"' => 'href="' . $rootPrefix . '/perpustakaan/panduan.html"',
            'href="' . $rootPrefix . '/perpustakaan/layanan"' => 'href="' . $rootPrefix . '/perpustakaan/layanan.html"',
            'href="' . $rootPrefix . '/perpustakaan/berita"' => 'href="' . $rootPrefix . '/perpustakaan/berita.html"',
            'href="' . $rootPrefix . '/perpustakaan/galeri"' => 'href="' . $rootPrefix . '/perpustakaan/galeri.html"',
            'href="' . $rootPrefix . '/perpustakaan/faq"' => 'href="' . $rootPrefix . '/perpustakaan/faq.html"',
            'href="' . $rootPrefix . '/perpustakaan/kontak"' => 'href="' . $rootPrefix . '/perpustakaan/kontak.html"',
            'href="' . $rootPrefix . '/"' => 'href="' . $rootPrefix . '/index.html"',
        ];

        $html = str_replace(array_keys($map), array_values($map), $html);
        $html = preg_replace('/href="' . preg_quote($rootPrefix, '/') . '\/perpustakaan\/katalog\/(\d+)"/', 'href="' . $rootPrefix . '/perpustakaan/katalog/$1.html"', $html) ?? $html;

        return $html;
    }
}
