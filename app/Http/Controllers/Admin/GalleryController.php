<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        return view('admin.gallery.index', [
            'galleries' => Gallery::orderBy('sort_order')->paginate(12),
        ]);
    }

    public function create()
    {
        return view('admin.gallery.form', ['gallery' => new Gallery]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:160'],
            'category' => ['nullable', 'string', 'max:80'],
            'image' => ['required', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['image'] = $this->uploadImage($request, 'image');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        Gallery::create($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image uploaded.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.form', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:160'],
            'category' => ['nullable', 'string', 'max:80'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['image'] = $this->uploadImage($request, 'image', $gallery->image);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $gallery->update($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image updated.');
    }

    public function destroy(Gallery $gallery)
    {
        $this->deleteImage($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image deleted.');
    }
}
