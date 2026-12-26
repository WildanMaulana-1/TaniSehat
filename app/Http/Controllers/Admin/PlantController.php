<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlantController extends Controller
{
    private function cropCodeRules(): array
    {
        return [
            'nullable',
            'string',
            Rule::in(['tomato', 'potato', 'maize']),
        ];
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $plants = Plant::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('scientific_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPlants = Plant::count();
        $activePlants = Plant::where('is_active', true)->count();
        $inactivePlants = Plant::where('is_active', false)->count();

        return view('admin.plants.index', compact(
            'plants',
            'totalPlants',
            'activePlants',
            'inactivePlants',
            'search'
        ));
    }

    public function create(): View
    {
        return view('admin.plants.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:plants,name',
            ],
            'scientific_name' => ['nullable', 'string', 'max:150'],
            'crop_code' => $this->cropCodeRules(),
            'description' => ['nullable', 'string'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('plants', 'public');
        }

        Plant::create($validated);

        return redirect()
            ->route('admin.plants.index')
            ->with('success', 'Data tanaman berhasil ditambahkan.');
    }

    public function edit(Plant $plant): View
    {
        return view('admin.plants.edit', compact('plant'));
    }

    public function update(
        Request $request,
        Plant $plant
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                'unique:plants,name,' . $plant->id,
            ],
            'scientific_name' => ['nullable', 'string', 'max:150'],
            'crop_code' => $this->cropCodeRules(),
            'description' => ['nullable', 'string'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            if ($plant->image) {
                Storage::disk('public')->delete($plant->image);
            }

            $validated['image'] = $request->file('image')
                ->store('plants', 'public');
        }

        $plant->update($validated);

        return redirect()
            ->route('admin.plants.index')
            ->with('success', 'Data tanaman berhasil diperbarui.');
    }

    public function destroy(Plant $plant): RedirectResponse
    {
        if ($plant->image) {
            Storage::disk('public')->delete($plant->image);
        }

        $plant->delete();

        return redirect()
            ->route('admin.plants.index')
            ->with('success', 'Data tanaman berhasil dihapus.');
    }
}
