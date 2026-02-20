<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\Product;
use App\Models\ProductMaterial;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductMaterialController extends Controller
{
    public function index(Request $request, Product $product)
    {
        $product->load('type');

        $q = $request->string('q')->toString();
        $category = $request->string('category')->toString();

        $rules = ProductMaterial::query()
            ->with('material')
            ->where('product_id', $product->id)
            ->when($q, fn($qr) => $qr->whereHas('material', fn($m) => $m->where('name', 'like', "%{$q}%")->orWhere('sku', 'like', "%{$q}%")))
            ->when($category, fn($qr) => $qr->whereHas('material', fn($m) => $m->where('category', $category)))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        // Material yang bisa ditambahkan (exclude yang sudah dipakai)
        $usedIds = $rules->pluck('material_id')->all();

        $materials = Material::query()
            ->where('is_active', true)
            ->when($category, fn($qr) => $qr->where('category', $category))
            ->when($q, fn($qr) => $qr->where(function($w) use ($q){
                $w->where('name','like',"%{$q}%")->orWhere('sku','like',"%{$q}%");
            }))
            ->when(count($usedIds) > 0, fn($qr) => $qr->whereNotIn('id', $usedIds))
            ->orderBy('category')
            ->orderBy('name')
            ->limit(200)
            ->get();

        $categories = [
            'flower' => 'Bunga',
            'money'  => 'Uang',
            'snack'  => 'Snack / Makanan',
            'wrap'   => 'Wrapping / Kertas',
            'addon'  => 'Aksesoris / Add-on',
            'other'  => 'Lainnya',
        ];

        return view('admin.products.custom-rules.index', compact(
            'product','rules','materials','categories','q','category'
        ));
    }

    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'material_id' => ['required', 'exists:materials,id', Rule::unique('product_materials','material_id')->where(fn($q)=>$q->where('product_id',$product->id))],
            'min_qty' => ['required','integer','min:0'],
            'max_qty' => ['required','integer','min:0'],
            'default_qty' => ['required','integer','min:0'],
            'extra_price' => ['nullable','integer','min:0'],
            'sort_order' => ['nullable','integer','min:0'],
            'is_required' => ['nullable'],
            'is_active' => ['nullable'],
        ]);

        // guard logic qty
        if ((int)$data['max_qty'] < (int)$data['min_qty']) {
            return back()->withErrors(['max_qty' => 'max_qty tidak boleh lebih kecil dari min_qty.'])->withInput();
        }
        if ((int)$data['default_qty'] < (int)$data['min_qty'] || (int)$data['default_qty'] > (int)$data['max_qty']) {
            return back()->withErrors(['default_qty' => 'default_qty harus di antara min_qty dan max_qty.'])->withInput();
        }

        ProductMaterial::create([
            'product_id' => $product->id,
            'material_id' => (int)$data['material_id'],
            'min_qty' => (int)$data['min_qty'],
            'max_qty' => (int)$data['max_qty'],
            'default_qty' => (int)$data['default_qty'],
            'extra_price' => (int)($data['extra_price'] ?? 0),
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'is_required' => (bool)($data['is_required'] ?? false),
            'is_active' => (bool)($data['is_active'] ?? false),
        ]);

        return redirect()->route('admin.products.custom-rules.index', $product)
            ->with('success', 'Custom rule berhasil ditambahkan.');
    }

    public function edit(Product $product, ProductMaterial $rule)
    {
        abort_unless($rule->product_id === $product->id, 404);

        $rule->load('material');
        return view('admin.products.custom-rules.edit', compact('product', 'rule'));
    }

    public function update(Request $request, Product $product, ProductMaterial $rule)
    {
        abort_unless($rule->product_id === $product->id, 404);

        $data = $request->validate([
            'min_qty' => ['required','integer','min:0'],
            'max_qty' => ['required','integer','min:0'],
            'default_qty' => ['required','integer','min:0'],
            'extra_price' => ['nullable','integer','min:0'],
            'sort_order' => ['nullable','integer','min:0'],
            'is_required' => ['nullable'],
            'is_active' => ['nullable'],
        ]);

        if ((int)$data['max_qty'] < (int)$data['min_qty']) {
            return back()->withErrors(['max_qty' => 'max_qty tidak boleh lebih kecil dari min_qty.'])->withInput();
        }
        if ((int)$data['default_qty'] < (int)$data['min_qty'] || (int)$data['default_qty'] > (int)$data['max_qty']) {
            return back()->withErrors(['default_qty' => 'default_qty harus di antara min_qty dan max_qty.'])->withInput();
        }

        $rule->update([
            'min_qty' => (int)$data['min_qty'],
            'max_qty' => (int)$data['max_qty'],
            'default_qty' => (int)$data['default_qty'],
            'extra_price' => (int)($data['extra_price'] ?? 0),
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'is_required' => (bool)($data['is_required'] ?? false),
            'is_active' => (bool)($data['is_active'] ?? false),
        ]);

        return redirect()->route('admin.products.custom-rules.index', $product)
            ->with('success', 'Custom rule berhasil diupdate.');
    }

    public function destroy(Product $product, ProductMaterial $rule)
    {
        abort_unless($rule->product_id === $product->id, 404);

        $rule->delete();
        return back()->with('success', 'Custom rule berhasil dihapus.');
    }
}