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
        $html = str_replace('href="' . $prefix . '/"', 'href="' . $prefix . '/index.html"', $html);

        return $html;
    }
}
