<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Facility;
use App\Models\Zone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DirectoryController extends Controller
{
    public function index(Request $request): View
    {
        return $this->renderDirectory($request, $request->boolean('kiosk'));
    }

    public function kiosk(Request $request): View
    {
        return $this->renderDirectory($request, true);
    }

    private function renderDirectory(Request $request, bool $isKiosk): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $zones = Zone::orderBy('id')->get();

        $facilities = Facility::with(['category', 'zone'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $selectedSlug = $request->query('facility');

        $quickTapSlugs = [
            'kolam-busa' => 'Kolam Busa',
            'kamar-mandi' => 'Toilet / Bilas',
            'musholla' => 'Musholla',
            'kolam-renang-anak-anak' => 'Kolam Anak',
            'gazebo' => 'Gazebo',
            'warung' => 'Warung Makan',
            'zona-parkir' => 'Area Parkir',
        ];

        $quickFacilities = collect($quickTapSlugs)
            ->map(function (string $label, string $slug) use ($facilities) {
                $match = $facilities->firstWhere('slug', $slug);

                return $match ? [
                    'slug' => $slug,
                    'label' => $label,
                    'icon' => $match->icon ?? 'map-pin',
                    'color' => $match->category->color_hex ?? '#0284C7',
                ] : null;
            })
            ->filter()
            ->values();

        return view('directory.index', [
            'categories' => $categories,
            'zones' => $zones,
            'facilities' => $facilities,
            'selectedSlug' => $selectedSlug,
            'isKiosk' => $isKiosk,
            'quickFacilities' => $quickFacilities,
        ]);
    }

    public function apiFacilities(Request $request): JsonResponse
    {
        $query = Facility::with(['category', 'zone'])
            ->where('is_active', true);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('tags', 'like', "%{$search}%");
            });
        }

        if ($category = $request->query('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $category));
        }

        if ($zone = $request->query('zone')) {
            $query->whereHas('zone', fn ($q) => $q->where('slug', $zone));
        }

        $facilities = $query->orderBy('name')->get();

        return response()->json([
            'count' => $facilities->count(),
            'data' => $facilities,
        ]);
    }
}
