<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemMaterial;
use App\Models\Product;
use App\Models\Material;
use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderController extends Controller
{
    /* =====================================
       1️⃣ LIST ORDER
    ====================================== */
    public function index()
    {
        $orders = Order::with('customer')
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    /* =====================================
       2️⃣ FORM CREATE OFFLINE ORDER
    ====================================== */
    public function createOffline()
    {
        $products = Product::where('is_active', true)->get();
        $customers = Customer::orderBy('name')->get();

        return view('admin.orders.create', compact('products','customers'));
    }

    /* =====================================
       3️⃣ SIMPAN ORDER OFFLINE
    ====================================== */
    public function storeOffline(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['nullable','exists:customers,id'],
            'product_id' => ['required','exists:products,id'],
            'qty' => ['required','integer','min:1'],
            'materials' => ['array'],
            'materials.*' => ['integer','min:0'],
            'notes' => ['nullable','string'],
        ]);

        $product = Product::with(['type','customMaterials.material'])
            ->findOrFail($data['product_id']);

        $rules = $product->customMaterials()
            ->where('is_active', true)
            ->with('material')
            ->get();

        $customTotal = 0;
        $customLines = [];

        foreach ($rules as $rule) {

            $qty = (int)($data['materials'][$rule->material_id] ?? 0);

            if ($qty == 0 && !$rule->is_required) continue;

            if ($qty < $rule->min_qty || $qty > $rule->max_qty) {
                return back()->withErrors([
                    "materials.{$rule->material_id}" =>
                    "Qty {$rule->material->name} harus {$rule->min_qty}-{$rule->max_qty}"
                ])->withInput();
            }

            if ($qty > $rule->material->stock_qty) {
                return back()->withErrors([
                    "materials.{$rule->material_id}" =>
                    "Stok {$rule->material->name} tidak cukup."
                ])->withInput();
            }

            $line = $qty * $rule->extra_price;
            $customTotal += $line;

            $customLines[] = [
                'material_id' => $rule->material_id,
                'material_name' => $rule->material->name,
                'material_category' => $rule->material->category,
                'unit' => $rule->material->unit,
                'qty' => $qty,
                'unit_extra_price' => $rule->extra_price,
                'line_total' => $line,
            ];
        }

        $base = $product->base_price;
        $qtyProduct = $data['qty'];

        $lineTotal = ($base * $qtyProduct) + ($customTotal * $qtyProduct);

        return DB::transaction(function () use (
            $data, $product, $customLines,
            $customTotal, $qtyProduct, $base, $lineTotal
        ) {

            $date = Carbon::now()->format('Ymd');
            $count = Order::where('order_no','like',"INV-{$date}-%")->count() + 1;
            $orderNo = "INV-{$date}-" . str_pad($count,4,'0',STR_PAD_LEFT);

            $order = Order::create([
                'order_no' => $orderNo,
                'customer_id' => $data['customer_id'],
                'channel' => 'offline',
                'status' => 'unpaid',
                'subtotal' => $lineTotal,
                'total' => $lineTotal,
                'paid_amount' => 0,
                'payment_status' => 'unpaid',
                'notes' => $data['notes'] ?? null,
            ]);

            $item = OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_type_name' => $product->type?->name,
                'custom_mode' => $product->custom_mode,
                'qty' => $qtyProduct,
                'unit_price' => $base,
                'custom_total' => $customTotal,
                'line_total' => $lineTotal,
            ]);

            foreach ($customLines as $cl) {

                OrderItemMaterial::create([
                    'order_item_id' => $item->id,
                    ...$cl
                ]);

                Material::where('id', $cl['material_id'])
                    ->decrement('stock_qty', $cl['qty'] * $qtyProduct);
            }

            return redirect()
                ->route('admin.orders.show', $order)
                ->with('success','Order berhasil dibuat.');
        });
    }

    /* =====================================
       4️⃣ DETAIL ORDER
    ====================================== */
    public function show(Order $order)
    {
        $order->load('customer','items.materials','payments');

        return view('admin.orders.show', compact('order'));
    }

    /* =====================================
       5️⃣ TAMBAH PEMBAYARAN
    ====================================== */
    public function addPayment(Request $request, Order $order)
    {
        $data = $request->validate([
            'amount' => ['required','integer','min:1'],
            'method' => ['required'],
        ]);

        Payment::create([
            'order_id' => $order->id,
            'amount' => $data['amount'],
            'method' => $data['method'],
            'paid_at' => now(),
        ]);

        $order->increment('paid_amount', $data['amount']);
        $order->updatePaymentStatus();

        return back()->with('success','Pembayaran berhasil ditambahkan.');
    }
}