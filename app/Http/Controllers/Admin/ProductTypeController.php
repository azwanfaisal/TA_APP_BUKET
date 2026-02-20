<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductTypeController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        $types = ProductType::query()
            ->when($q, fn($qr) => $qr->where('name', 'like', "%{$q}%"))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.product-types.index', compact('types', 'q'));
    }

    public function create()
    {
        return view('admin.product-types.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'is_active' => ['nullable'],
            'sort_order' => ['nullable','integer','min:0'],
        ]);

        $slugBase = Str::slug($data['name']);
        $slug = $slugBase;
        $i = 1;
        while (ProductType::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . $i++;
        }

        ProductType::create([
            'name' => $data['name'],
            'slug' => $slug,
            'is_active' => (bool)($data['is_active'] ?? false),
            'sort_order' => (int)($data['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.product-types.index')
            ->with('success', 'Product Type berhasil ditambahkan.');
    }

    public function edit(ProductType $product_type)
    {
        return view('admin.product-types.edit', ['type' => $product_type]);
    }

    public function update(Request $request, ProductType $product_type)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'slug' => ['required','string','max:255', Rule::unique('product_types','slug')->ignore($product_type->id)],
            'is_active' => ['nullable'],
            'sort_order' => ['nullable','integer','min:0'],
        ]);

        $product_type->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['slug']),
            'is_active' => (bool)($data['is_active'] ?? false),
            'sort_order' => (int)($data['sort_order'] ?? 0),
        ]);

        return redirect()->route('admin.product-types.index')
            ->with('success', 'Product Type berhasil diupdate.');
    }

    public function destroy(ProductType $product_type)
    {
        $product_type->delete();

        return back()->with('success', 'Product Type berhasil dihapus.');
    }
}
