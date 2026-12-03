<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PlantController extends Controller
{
    /**
     * Display the Tanaman catalog page.
     */
    public function index(): View
    {
        $plants = $this->getPlants();

        return view('plants.index', [
            'plants' => $plants,
        ]);
    }

    /**
     * Display the detail page for a specific plant.
     */
    public function show(string $slug): View
    {
        $plants = $this->getPlants();
        $plant = null;
        $otherPlants = [];

        foreach ($plants as $item) {
            if ($item['slug'] === $slug) {
                $plant = $item;
            } else {
                $otherPlants[] = $item;
            }
        }

        if ($plant === null) {
            abort(404);
        }

        return view('plants.show', [
            'plant' => $plant,
            'otherPlants' => $otherPlants,
        ]);
    }

    /**
     * Retrieve all configured plants.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getPlants(): array
    {
        return config('plants', []);
    }
}
