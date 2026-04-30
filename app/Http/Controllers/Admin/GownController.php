<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\GownDetail;
use App\Models\SupplierDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GownController extends Controller
{
    public function index(): View
    {
        return view('admin.gowns.index', [
            'gowns' => GownDetail::with(['category', 'supplier'])->latest('gown_id')->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.gowns.create', [
            'categories' => Category::orderBy('category_name')->get(),
            'suppliers' => SupplierDetail::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'size' => ['required', 'string', 'max:20'],
            'color' => ['required', 'string', 'max:50'],
            'rental_price' => ['required', 'numeric', 'min:1'],
            'availability_status' => ['required', 'boolean'],
            'stock' => ['required', 'integer', 'min:0'],
            'image_url' => ['nullable', 'url'],
            'image' => ['nullable', 'image', 'max:5120'],
            'category_id' => ['required', 'exists:categories,category_id'],
            'supplier_id' => ['required', 'exists:supplier_details,supplier_id'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('gowns', 'public');
            $validated['image_url'] = Storage::url($path);
        }

        unset($validated['image']);

        GownDetail::create($validated);

        return redirect()->route('admin.gowns.index')->with('success', 'Gown created.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(GownDetail $gown): View
    {
        return view('admin.gowns.edit', [
            'gown' => $gown,
            'categories' => Category::orderBy('category_name')->get(),
            'suppliers' => SupplierDetail::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GownDetail $gown): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'size' => ['required', 'string', 'max:20'],
            'color' => ['required', 'string', 'max:50'],
            'rental_price' => ['required', 'numeric', 'min:1'],
            'availability_status' => ['required', 'boolean'],
            'stock' => ['required', 'integer', 'min:0'],
            'image_url' => ['nullable', 'url'],
            'image' => ['nullable', 'image', 'max:5120'],
            'category_id' => ['required', 'exists:categories,category_id'],
            'supplier_id' => ['required', 'exists:supplier_details,supplier_id'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('gowns', 'public');
            $this->deleteStoredImage($gown->image_url);
            $validated['image_url'] = Storage::url($path);
        }

        unset($validated['image']);

        $gown->update($validated);

        return redirect()->route('admin.gowns.index')->with('success', 'Gown updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GownDetail $gown): RedirectResponse
    {
        $this->deleteStoredImage($gown->image_url);
        $gown->delete();

        return redirect()->route('admin.gowns.index')->with('success', 'Gown deleted.');
    }

    private function deleteStoredImage(?string $imageUrl): void
    {
        if (! $imageUrl) {
            return;
        }

        $path = (string) parse_url($imageUrl, PHP_URL_PATH);

        if (! str_starts_with($path, '/storage/gowns/')) {
            return;
        }

        $relativePath = ltrim(str_replace('/storage/', '', $path), '/');

        if (Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
