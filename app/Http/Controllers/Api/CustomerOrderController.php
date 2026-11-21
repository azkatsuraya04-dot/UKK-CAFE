<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Mengelola pesanan yang dibuat dan dilihat oleh Pelanggan melalui APK. */
class CustomerOrderController extends Controller
{
    /** Menampilkan riwayat pesanan milik Pelanggan yang sedang login. */
    public function index(Request $request): JsonResponse
    {
        $orders = $request->user()
            ->orders()
            ->with('orderDetails.menu')
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->paginate(15);

        return response()->json([
            'data' => $orders->getCollection()
                ->map(fn (Order $order): array => $this->orderData($order))
                ->values(),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
            ],
        ]);
    }

    /** Membuat pesanan dengan pemeriksaan resep dan stok seperti pesanan Kasir. */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'table_number' => ['required', 'integer', 'between:1,10'],
            'payment_method' => ['required', Rule::in(['tunai', 'qris'])],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('menus', 'id'),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'table_number.required' => 'Nomor meja wajib dipilih.',
            'table_number.integer' => 'Nomor meja harus berupa angka.',
            'table_number.between' => 'Nomor meja harus antara 1 sampai 10.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'items.required' => 'Keranjang pesanan masih kosong.',
            'items.array' => 'Format keranjang pesanan tidak valid.',
            'items.min' => 'Tambahkan minimal satu menu.',
            'items.*.menu_id.required' => 'Menu wajib dipilih.',
            'items.*.menu_id.distinct' => 'Menu yang sama tidak boleh dimasukkan dua kali.',
            'items.*.menu_id.exists' => 'Menu yang dipilih tidak ditemukan.',
            'items.*.quantity.required' => 'Jumlah porsi wajib diisi.',
            'items.*.quantity.integer' => 'Jumlah porsi harus bilangan bulat.',
            'items.*.quantity.min' => 'Jumlah porsi minimal satu.',
            'items.*.quantity.max' => 'Jumlah porsi terlalu banyak.',
        ]);

        $order = DB::transaction(function () use ($request, $validated): Order {
            // Kunci akun agar dua request bersamaan tidak membuat dua pesanan Baru.
            $customer = User::query()
                ->whereKey($request->user()->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $hasNewOrder = $customer->orders()
                ->where('status', 'baru')
                ->exists();

            if ($hasNewOrder) {
                throw ValidationException::withMessages([
                    'order' => 'Anda masih memiliki pesanan berstatus Baru.',
                ]);
            }

            $items = collect($validated['items']);
            $menuIds = $items->pluck('menu_id')->map(fn ($id) => (int) $id)->all();

            // Kunci menu dan ambil resep lengkap untuk menghindari perubahan saat transaksi.
            $menus = Menu::query()
                ->whereIn('id', $menuIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->with(['recipe.recipeDetails.ingredient'])
                ->get()
                ->keyBy('id');

            $requirements = [];

            // Gabungkan kebutuhan bahan dari seluruh menu dalam satu pesanan.
            foreach ($items as $item) {
                $menu = $menus->get((int) $item['menu_id']);

                if (! $menu || ! $menu->is_active) {
                    throw ValidationException::withMessages([
                        'items' => 'Pesanan ditolak karena ada menu yang tidak aktif.',
                    ]);
                }

                $recipe = $menu->recipe;

                if (
                    ! $recipe
                    || ! $recipe->is_complete
                    || $recipe->recipeDetails->isEmpty()
                ) {
                    throw ValidationException::withMessages([
                        'items' => "Menu {$menu->name} belum memiliki resep lengkap dan valid.",
                    ]);
                }

                foreach ($recipe->recipeDetails as $detail) {
                    $ingredientId = $detail->ingredient_id;
                    $needed = (float) $detail->quantity * (int) $item['quantity'];

                    $requirements[$ingredientId] = ($requirements[$ingredientId] ?? 0) + $needed;
                }
            }

            foreach ($requirements as $ingredientId => $needed) {
                $requirements[$ingredientId] = round($needed, 3);
            }

            // Kunci semua bahan sebelum memeriksa dan mengurangi stok.
            $lockedIngredients = Ingredient::query()
                ->whereIn('id', array_keys($requirements))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($lockedIngredients->count() !== count($requirements)) {
                throw ValidationException::withMessages([
                    'items' => 'Pesanan ditolak karena ada bahan yang tidak ditemukan.',
                ]);
            }

            $shortages = [];

            foreach ($requirements as $ingredientId => $needed) {
                $ingredient = $lockedIngredients->get($ingredientId);
                $available = (float) $ingredient->current_stock;

                if ($available < $needed) {
                    $shortages[] = $ingredient->name
                        . ': perlu ' . number_format($needed, 3, ',', '.')
                        . ' ' . $ingredient->base_unit
                        . ', tersedia ' . number_format($available, 3, ',', '.')
                        . ' ' . $ingredient->base_unit;
                }
            }

            if ($shortages !== []) {
                throw ValidationException::withMessages([
                    'items' => 'Pesanan ditolak karena stok tidak mencukupi: '
                        . implode('; ', $shortages),
                ]);
            }

            // Hitung subtotal, biaya layanan 5%, dan pajak 10% dari subtotal + layanan.
            $subtotal = 0;

            foreach ($items as $item) {
                $menu = $menus->get((int) $item['menu_id']);
                $subtotal += (float) $menu->selling_price * (int) $item['quantity'];
            }

            $subtotal = round($subtotal, 2);
            $serviceCharge = round($subtotal * 0.05, 2);
            $tax = round(($subtotal + $serviceCharge) * 0.10, 2);
            $total = round($subtotal + $serviceCharge + $tax, 2);

            // Simpan pesanan atas nama Pelanggan yang terautentikasi.
            $order = $customer->orders()->create([
                'order_date' => now(),
                'table_number' => $validated['table_number'],
                'payment_method' => $validated['payment_method'],
                'status' => 'baru',
                'subtotal' => $subtotal,
                'service_charge' => $serviceCharge,
                'tax' => $tax,
                'total' => $total,
            ]);

            // Simpan item, snapshot harga/HPP, dan catatan pemakaian bahan.
            foreach ($items as $item) {
                $menu = $menus->get((int) $item['menu_id']);
                $portion = (int) $item['quantity'];
                $details = $menu->recipe->recipeDetails;

                $hppPerUnit = 0;
                $hppComplete = true;

                foreach ($details as $recipeDetail) {
                    $ingredient = $lockedIngredients->get($recipeDetail->ingredient_id);

                    if ($ingredient->unit_price === null) {
                        $hppComplete = false;
                        break;
                    }

                    $hppPerUnit += (float) $recipeDetail->quantity * (float) $ingredient->unit_price;
                }

                $hppPerUnit = $hppComplete ? round($hppPerUnit, 2) : null;
                $unitPrice = round((float) $menu->selling_price, 2);
                $itemSubtotal = round($unitPrice * $portion, 2);

                $orderDetail = $order->orderDetails()->create([
                    'menu_id' => $menu->id,
                    'quantity' => $portion,
                    'unit_price_at_order' => $unitPrice,
                    'hpp_per_unit_at_order' => $hppPerUnit,
                    'subtotal_item' => $itemSubtotal,
                ]);

                foreach ($details as $recipeDetail) {
                    $quantityUsed = round((float) $recipeDetail->quantity * $portion, 3);

                    $orderDetail->ingredientUsages()->create([
                        'ingredient_id' => $recipeDetail->ingredient_id,
                        'quantity_used' => $quantityUsed,
                    ]);
                }
            }

            // Kurangi stok hanya setelah semua validasi dan penyimpanan berhasil.
            foreach ($requirements as $ingredientId => $needed) {
                $ingredient = $lockedIngredients->get($ingredientId);
                $ingredient->current_stock = round((float) $ingredient->current_stock - $needed, 3);
                $ingredient->save();
            }

            return $order;
        });

        $order->load('orderDetails.menu');

        return response()->json([
            'message' => 'Pesanan berhasil dibuat.',
            'data' => $this->orderData($order),
        ], 201);
    }

    /** Menampilkan struk dan status hanya jika pesanan milik Pelanggan ini. */
    public function show(Request $request, int $order): JsonResponse
    {
        $ownedOrder = $request->user()
            ->orders()
            ->with('orderDetails.menu')
            ->whereKey($order)
            ->firstOrFail();

        return response()->json([
            'data' => $this->orderData($ownedOrder),
        ]);
    }

    /** Menyiapkan data struk tanpa membuka resep, HPP, atau pemakaian bahan. */
    private function orderData(Order $order): array
    {
        return [
            'id' => $order->id,
            'order_number' => '#' . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT),
            'order_date' => $order->order_date?->toIso8601String(),
            'table_number' => $order->table_number,
            'payment_method' => $order->payment_method,
            'status' => $order->status,
            'subtotal' => (float) $order->subtotal,
            'service_charge' => (float) $order->service_charge,
            'tax' => (float) $order->tax,
            'total' => (float) $order->total,
            'items' => $order->orderDetails->map(fn ($detail): array => [
                'menu_id' => $detail->menu_id,
                'menu_code' => $detail->menu?->code,
                'menu_name' => $detail->menu?->name,
                'quantity' => (int) $detail->quantity,
                'unit_price' => (float) $detail->unit_price_at_order,
                'subtotal' => (float) $detail->subtotal_item,
            ])->values(),
        ];
    }
}
