<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $type = $request->string('type')->toString();
        $active = $request->string('active')->toString();

        $products = Product::query()
            ->with('type')
            ->when($q, fn($qr) => $qr->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('slug', 'like', "%{$q}%");
            }))
            ->when($type, fn($qr) => $qr->where('product_type_id', $type))
            ->when($active !== '', fn($qr) => $qr->where('is_active', (bool)$active))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $types = ProductType::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'types', 'q', 'type', 'active'));
    }

    public function create()
    {
        $types = ProductType::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $modes = $this->customModes();

        return view('admin.products.create', compact('types', 'modes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_type_id' => ['required', 'exists:product_types,id'],
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'base_price' => ['required','integer','min:0'],
            'custom_mode' => ['required', Rule::in(array_keys($this->customModes()))],
            'sort_order' => ['nullable','integer','min:0'],
            'is_active' => ['nullable'],
            'image' => ['nullable','image','max:2048'], // 2MB
        ]);

        $slugBase = Str::slug($data['name']);
        $slug = $this->uniqueSlug($slugBase);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'product_type_id' => (int)$data['product_type_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'base_price' => (int)$data['base_price'],
            'custom_mode' => $data['custom_mode'],
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'is_active' => (bool)($data['is_active'] ?? false),
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $types = ProductType::orderBy('sort_order')->orderBy('name')->get();
        $modes = $this->customModes();

        return view('admin.products.edit', compact('product', 'types', 'modes'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'product_type_id' => ['required', 'exists:product_types,id'],
            'name' => ['required','string','max:255'],
            'slug' => ['required','string','max:255', Rule::unique('products','slug')->ignore($product->id)],
            'description' => ['nullable','string'],
            'base_price' => ['required','integer','min:0'],
            'custom_mode' => ['required', Rule::in(array_keys($this->customModes()))],
            'sort_order' => ['nullable','integer','min:0'],
            'is_active' => ['nullable'],
            'image' => ['nullable','image','max:2048'],
            'remove_image' => ['nullable'],
        ]);

        $slug = Str::slug($data['slug']);

        // handle image
        $imagePath = $product->image_path;

        if ($request->boolean('remove_image') && $imagePath) {
            Storage::disk('public')->delete($imagePath);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if ($imagePath) Storage::disk('public')->delete($imagePath);
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'product_type_id' => (int)$data['product_type_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'base_price' => (int)$data['base_price'],
            'custom_mode' => $data['custom_mode'],
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'is_active' => (bool)($data['is_active'] ?? false),
            'image_path' => $imagePath,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diupdate.');
    }

    public function destroy(Product $product)
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    private function customModes(): array
    {
        return [
            'none' => 'Tanpa Custom',
            'optional' => 'Custom Opsional',
            'required' => 'Wajib Custom',
        ];
    }

    private function uniqueSlug(string $base): string
    {
        $slug = $base ?: 'product';
        $i = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
