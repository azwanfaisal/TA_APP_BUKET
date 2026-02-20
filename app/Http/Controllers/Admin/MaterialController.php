<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $category = $request->string('category')->toString();
        $stock = $request->string('stock')->toString(); // low / out / all

        $materials = Material::query()
            ->when($q, fn($qr) => $qr->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('sku', 'like', "%{$q}%");
            }))
            ->when($category, fn($qr) => $qr->where('category', $category))
            ->when($stock === 'low', fn($qr) => $qr->whereColumn('stock_qty', '<=', 'low_stock_threshold'))
            ->when($stock === 'out', fn($qr) => $qr->where('stock_qty', 0))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.materials.index', compact('materials', 'q', 'category', 'stock'));
    }

    public function create()
    {
        $categories = $this->categories();
        return view('admin.materials.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'sku' => ['nullable','string','max:255','unique:materials,sku'],
            'category' => ['required', Rule::in(array_keys($this->categories()))],
            'unit' => ['required','string','max:30'],
            'stock_qty' => ['required','integer','min:0'],
            'low_stock_threshold' => ['required','integer','min:0'],
            'cost_price' => ['nullable','integer','min:0'],
            'sort_order' => ['nullable','integer','min:0'],
            'is_active' => ['nullable'],
        ]);

        // ✅ AUTO SKU jika kosong
        $sku = $data['sku'] ?? null;
        if (!$sku) {
            $sku = $this->generateSku($data['category']);
        }

        Material::create([
            'name' => $data['name'],
            'sku' => $sku,
            'category' => $data['category'],
            'unit' => $data['unit'],
            'stock_qty' => (int)$data['stock_qty'],
            'low_stock_threshold' => (int)$data['low_stock_threshold'],
            'cost_price' => isset($data['cost_price']) ? (int)$data['cost_price'] : null,
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'is_active' => (bool)($data['is_active'] ?? false),
        ]);

        return redirect()->route('admin.materials.index')->with('success', 'Material berhasil ditambahkan.');
    }

    public function edit(Material $material)
    {
        $categories = $this->categories();
        return view('admin.materials.edit', compact('material', 'categories'));
    }

    public function update(Request $request, Material $material)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'sku' => ['nullable','string','max:255', Rule::unique('materials','sku')->ignore($material->id)],
            'category' => ['required', Rule::in(array_keys($this->categories()))],
            'unit' => ['required','string','max:30'],
            'stock_qty' => ['required','integer','min:0'],
            'low_stock_threshold' => ['required','integer','min:0'],
            'cost_price' => ['nullable','integer','min:0'],
            'sort_order' => ['nullable','integer','min:0'],
            'is_active' => ['nullable'],
        ]);

        // ✅ Kalau SKU dikosongkan saat edit, biarkan tetap (jangan auto-ubah)
        $sku = array_key_exists('sku', $data) ? ($data['sku'] ?: $material->sku) : $material->sku;

        $material->update([
            'name' => $data['name'],
            'sku' => $sku,
            'category' => $data['category'],
            'unit' => $data['unit'],
            'stock_qty' => (int)$data['stock_qty'],
            'low_stock_threshold' => (int)$data['low_stock_threshold'],
            'cost_price' => isset($data['cost_price']) ? (int)$data['cost_price'] : null,
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'is_active' => (bool)($data['is_active'] ?? false),
        ]);

        return redirect()->route('admin.materials.index')->with('success', 'Material berhasil diupdate.');
    }

    public function destroy(Material $material)
    {
        $material->delete();
        return back()->with('success', 'Material berhasil dihapus.');
    }

    private function categories(): array
    {
        return [
            'flower' => 'Bunga',
            'money'  => 'Uang',
            'snack'  => 'Snack / Makanan',
            'wrap'   => 'Wrapping / Kertas',
            'addon'  => 'Aksesoris / Add-on',
            'other'  => 'Lainnya',
        ];
    }

    private function categoryCode(string $category): string
    {
        return match ($category) {
            'flower' => 'FLW',
            'money'  => 'MNY',
            'snack'  => 'SNK',
            'wrap'   => 'WRP',
            'addon'  => 'ADD',
            default  => 'OTH',
        };
    }

    private function generateSku(string $category): string
    {
        $code = $this->categoryCode($category);

        // Cari SKU terakhir dengan pola MAT-CODE-XXXX
        $lastSku = Material::where('sku', 'like', "MAT-{$code}-%")
            ->orderByDesc('id')
            ->value('sku');

        $next = 1;
        if ($lastSku && preg_match('/MAT\-' . $code . '\-(\d{4})$/', $lastSku, $m)) {
            $next = ((int)$m[1]) + 1;
        }

        return 'MAT-' . $code . '-' . str_pad((string)$next, 4, '0', STR_PAD_LEFT);
    }
}
