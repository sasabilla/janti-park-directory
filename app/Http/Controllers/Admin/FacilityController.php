<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Facility;
use App\Models\Zone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $query = Facility::with(['category', 'zone'])->orderBy('name');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where('name', 'like', "%{$search}%");
        }

        $facilities = $query->paginate(15)->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $zones = Zone::orderBy('id')->get();
        $icons = Facility::availableIcons();
        $facility = new Facility([
            'icon' => 'map-pin',
            'coord_x' => 50.00,
            'coord_y' => 50.00,
            'is_accessible' => true,
            'is_active' => true,
        ]);

        return view('admin.facilities.form', compact('facility', 'categories', 'zones', 'icons'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        Facility::create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil ditambahkan ke denah.');
    }

    public function edit(Facility $facility): View
    {
        $categories = Category::orderBy('sort_order')->get();
        $zones = Zone::orderBy('id')->get();
        $icons = Facility::availableIcons();

        return view('admin.facilities.form', compact('facility', 'categories', 'zones', 'icons'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $data = $this->validatedData($request);

        if ($facility->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $facility->id);
        }

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Data fasilitas dan koordinat berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'icon' => ['required', 'string', Rule::in(array_keys(Facility::availableIcons()))],
            'category_id' => ['required', 'exists:categories,id'],
            'zone_id' => ['required', 'exists:zones,id'],
            'description' => ['required', 'string', 'max:1000'],
            'coord_x' => ['required', 'numeric', 'min:0', 'max:100'],
            'coord_y' => ['required', 'numeric', 'min:0', 'max:100'],
            'open_hours' => ['nullable', 'string', 'max:100'],
            'tags' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['is_accessible'] = $request->boolean('is_accessible');
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 2;

        while (
            Facility::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
