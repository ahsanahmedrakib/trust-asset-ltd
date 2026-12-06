<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        return view('admin.properties.index', [
            'properties' => Property::with('categories')->orderBy('sort_order')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.properties.form', [
            'property' => new Property(['is_published' => true]),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $categoryIds = $data['categories'] ?? [];
        unset($data['categories']);

        $data['image'] = $this->uploadImage($request, 'image');
        $property = Property::create($data);
        $property->categories()->sync($categoryIds);

        return redirect()->route('admin.properties.index')->with('success', 'Property created successfully.');
    }

    public function edit(Property $property)
    {
        return view('admin.properties.form', [
            'property' => $property->load('categories'),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Property $property)
    {
        $data = $this->validated($request);
        $categoryIds = $data['categories'] ?? [];
        unset($data['categories']);

        $data['image'] = $this->uploadImage($request, 'image', $property->image);
        $property->update($data);
        $property->categories()->sync($categoryIds);

        return redirect()->route('admin.properties.index')->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        $this->deleteImage($property->image);
        $property->delete();

        return redirect()->route('admin.properties.index')->with('success', 'Property deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
            'location' => ['nullable', 'string', 'max:180'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'details_text' => ['nullable', 'string'],
            'total_area' => ['nullable', 'string', 'max:60'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:100'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:100'],
            'garage' => ['nullable', 'integer', 'min:0', 'max:100'],
            'price' => ['nullable', 'string', 'max:80'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['details'] = collect(preg_split('/\r?\n/', (string) $request->input('details_text')))
            ->filter(fn ($line) => str_contains($line, '|'))
            ->map(function ($line) {
                [$label, $value] = explode('|', $line, 2);

                return ['label' => trim($label), 'value' => trim($value)];
            })
            ->values()
            ->all() ?: null;

        unset($data['details_text']);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
