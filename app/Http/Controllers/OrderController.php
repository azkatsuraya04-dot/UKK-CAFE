<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar transaksi dan penyaringan status.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $allowedStatuses = [
        'antrian',
        'riwayat',
        'baru',
        'diproses',
        'selesai',
        'dibatalkan',
    ];

        if (! in_array($status, $allowedStatuses, true)) {
            $status = null;
        }

        $query = Order::with('user')
            ->withCount('orderDetails');

        if ($status === 'antrian') {
            $query->whereIn('status', ['baru', 'diproses']);
        } elseif ($status === 'riwayat') {
            $query->whereIn('status', ['selesai', 'dibatalkan']);
        } elseif ($status !== null) {
            $query->where('status', $status);
        }

        $orders = $query
            ->orderByDesc('order_date')
            ->paginate(15)
            ->withQueryString();

        return view('orders.index', compact('orders', 'status'));
    }

    /**
     * Menampilkan formulir transaksi baru.
     * Informasi kebutuhan bahan dikirim ke halaman
     * untuk pemeriksaan stok gabungan.
     */
    public function create(): View
    {
        $menus = Menu::with([
            'recipe.recipeDetails.ingredient',
        ])
            ->orderBy('code')
            ->get();

        foreach ($menus as $menu) {
            // Semua menu tetap ditampilkan, termasuk yang belum dapat dipesan.
            $details = $menu->recipe?->recipeDetails ?? collect();
            $hasValidRecipe =
                $details->isNotEmpty()
                && (bool) ($menu->recipe?->is_complete ?? false);

            $requirements = $details->map(function ($detail) {
                return [
                    'ingredient_id' => (int) $detail->ingredient_id,
                    'name' => $detail->ingredient->name,
                    'unit' => $detail->ingredient->base_unit,
                    'quantity_per_portion' => (float) $detail->quantity,
                    'available_stock' => (float) $detail->ingredient->current_stock,
                ];
            })->values()->all();

            $menu->setAttribute('stock_requirements', $requirements);
            $menu->setAttribute('has_valid_recipe', $hasValidRecipe);

            // Menu Habis jika stok salah satu bahannya tidak cukup untuk 1 porsi.
            // Menu tanpa resep diberi status Tidak tersedia, bukan Habis.
            $isSoldOut = $hasValidRecipe
                && collect($requirements)->contains(function ($item) {
                    return $item['available_stock']
                        < $item['quantity_per_portion'];
                });

            $menu->setAttribute('is_sold_out', $isSoldOut);
            $menu->setAttribute(
                'is_orderable',
                $menu->is_active && $hasValidRecipe && ! $isSoldOut
            );
        }

        return view('orders.create', compact('menus'));
    }

    /**
     * Menyimpan transaksi dan mengurangi stok bahan.
     * Kebutuhan bahan dihitung secara gabungan.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'table_number' => [
                'required',
                'integer',
                'between:1,10',
            ],

            'payment_method' => [
                'required',
                Rule::in(['tunai', 'qris']),
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.menu_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('menus', 'id'),
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
                'max:999',
            ],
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

        $order = DB::transaction(function () use ($validated) {

            $items = collect($validated['items']);

            $menuIds = $items
                ->pluck('menu_id')
                ->map(fn ($id) => (int) $id)
                ->all();

            // Mengunci menu selama transaksi berlangsung.
            $menus = Menu::query()
                ->whereIn('id', $menuIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->with(['recipe.recipeDetails.ingredient'])
                ->get()
                ->keyBy('id');

            $requirements = [];

            // Menghitung kebutuhan semua bahan dari seluruh menu.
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

                $portion = (int) $item['quantity'];

                foreach ($recipe->recipeDetails as $detail) {
                    $ingredientId = $detail->ingredient_id;

                    $needed = (float) $detail->quantity * $portion;

                    $requirements[$ingredientId] =
                        ($requirements[$ingredientId] ?? 0) + $needed;
                }
            }

            foreach ($requirements as $ingredientId => $needed) {
                $requirements[$ingredientId] = round($needed, 3);
            }

            // Mengunci semua bahan agar pemeriksaan stok konsisten.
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

            // Memeriksa stok semua bahan sebelum ada pengurangan.
            $shortages = [];

            foreach ($requirements as $ingredientId => $needed) {
                $ingredient = $lockedIngredients->get($ingredientId);

                $available = (float) $ingredient->current_stock;

                if ($available < $needed) {
                    $shortages[] =
                        $ingredient->name .
                        ': perlu ' .
                        number_format($needed, 3, ',', '.') .
                        ' ' . $ingredient->base_unit .
                        ', tersedia ' .
                        number_format($available, 3, ',', '.') .
                        ' ' . $ingredient->base_unit;
                }
            }

            if (! empty($shortages)) {
                throw ValidationException::withMessages([
                    'items' => 'Pesanan ditolak karena stok tidak mencukupi: ' .
                        implode('; ', $shortages),
                ]);
            }

            // Menghitung subtotal.
            $subtotal = 0;

            foreach ($items as $item) {
                $menu = $menus->get((int) $item['menu_id']);

                $subtotal +=
                    (float) $menu->selling_price *
                    (int) $item['quantity'];
            }

            $subtotal = round($subtotal, 2);

            // Biaya layanan 5% dari subtotal.
            $serviceCharge = round($subtotal * 0.05, 2);

            // Pajak 10% dari subtotal ditambah biaya layanan.
            $tax = round(($subtotal + $serviceCharge) * 0.10, 2);

            $total = round(
                $subtotal + $serviceCharge + $tax,
                2
            );

            // Membuat transaksi utama.
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_date' => now(),
                'table_number' => $validated['table_number'] ?? null,
                'payment_method' => $validated['payment_method'],
                'status' => 'baru',
                'subtotal' => $subtotal,
                'service_charge' => $serviceCharge,
                'tax' => $tax,
                'total' => $total,
            ]);

            // Menyimpan rincian menu dan harga saat transaksi.
            foreach ($items as $item) {
                $menu = $menus->get((int) $item['menu_id']);

                $portion = (int) $item['quantity'];
                $details = $menu->recipe->recipeDetails;

                $hppPerUnit = 0;
                $hppComplete = true;

                foreach ($details as $recipeDetail) {
                    $ingredient = $lockedIngredients->get(
                        $recipeDetail->ingredient_id
                    );

                    if ($ingredient->unit_price === null) {
                        $hppComplete = false;
                        break;
                    }

                    $hppPerUnit +=
                        (float) $recipeDetail->quantity *
                        (float) $ingredient->unit_price;
                }

                $hppPerUnit = $hppComplete
                    ? round($hppPerUnit, 2)
                    : null;

                $unitPrice = round(
                    (float) $menu->selling_price,
                    2
                );

                $itemSubtotal = round(
                    $unitPrice * $portion,
                    2
                );

                $orderDetail = $order->orderDetails()->create([
                    'menu_id' => $menu->id,
                    'quantity' => $portion,
                    'unit_price_at_order' => $unitPrice,
                    'hpp_per_unit_at_order' => $hppPerUnit,
                    'subtotal_item' => $itemSubtotal,
                ]);

                // Menyimpan catatan pemakaian bahan.
                foreach ($details as $recipeDetail) {
                    $quantityUsed = round(
                        (float) $recipeDetail->quantity * $portion,
                        3
                    );

                    $orderDetail->ingredientUsages()->create([
                        'ingredient_id' => $recipeDetail->ingredient_id,
                        'quantity_used' => $quantityUsed,
                    ]);
                }
            }

            // Mengurangi stok setelah seluruh pemeriksaan berhasil.
            foreach ($requirements as $ingredientId => $needed) {
                $ingredient = $lockedIngredients->get($ingredientId);

                $ingredient->current_stock = round(
                    (float) $ingredient->current_stock - $needed,
                    3
                );

                $ingredient->save();
            }

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('status', 'Pesanan berhasil dibuat dan stok bahan telah diperbarui.');
    }

    /**
     * Menampilkan rincian dan struk pesanan.
     */
    public function show(Order $order): View
    {
        $order->load([
            'user',
            'orderDetails.menu',
            'orderDetails.ingredientUsages.ingredient',
        ]);

        return view('orders.show', compact('order'));
    }

    /**
     * Mengubah status pesanan secara berurutan.
     */
    public function updateStatus(
        Request $request,
        Order $order
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['diproses', 'selesai']),
            ],
            'return_to' => [
                'sometimes',
                'nullable',
                Rule::in(['queue']),
            ],
        ], [
            'status.required' => 'Status pesanan wajib diisi.',
            'status.in' => 'Status pesanan tidak valid.',
        ]);

        $message = DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $allowedTransitions = [
                'baru' => 'diproses',
                'diproses' => 'selesai',
            ];

            $nextStatus = $allowedTransitions[$lockedOrder->status] ?? null;

            if ($nextStatus !== $validated['status']) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status tidak diperbolehkan. Ikuti urutan Baru, Diproses, lalu Selesai.',
                ]);
            }

            $lockedOrder->status = $validated['status'];
            $lockedOrder->save();

            return $validated['status'] === 'diproses'
                ? 'Pesanan berhasil mulai diproses.'
                : 'Pesanan berhasil diselesaikan.';
        });

        if (($validated['return_to'] ?? null) === 'queue') {
            return redirect()
                ->route('orders.index', ['status' => 'antrian'])
                ->with('status', $message);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('status', $message);
    }

    /**
     * Membatalkan pesanan dan mengembalikan stok.
     */
    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'return_to' => [
                'sometimes',
                'nullable',
                Rule::in(['queue']),
            ],
        ]);

        DB::transaction(function () use ($order) {
            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->status !== 'baru') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan hanya dapat dibatalkan saat status masih Baru.',
                ]);
            }

            // Menggabungkan seluruh pemakaian bahan pesanan.
            $usages = DB::table('order_ingredient_usages')
                ->join(
                    'order_details',
                    'order_ingredient_usages.order_detail_id',
                    '=',
                    'order_details.id'
                )
                ->where('order_details.order_id', $lockedOrder->id)
                ->selectRaw(
                    'order_ingredient_usages.ingredient_id,
                    SUM(order_ingredient_usages.quantity_used) AS total_quantity'
                )
                ->groupBy('order_ingredient_usages.ingredient_id')
                ->orderBy('order_ingredient_usages.ingredient_id')
                ->get();

            if ($usages->isEmpty()) {
                throw ValidationException::withMessages([
                    'status' => 'Catatan pemakaian bahan tidak ditemukan. Stok tidak dapat dikembalikan.',
                ]);
            }

            $ingredientIds = $usages
                ->pluck('ingredient_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            // Mengunci bahan yang akan dikembalikan.
            $ingredients = Ingredient::query()
                ->whereIn('id', $ingredientIds->all())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($ingredients->count() !== $ingredientIds->count()) {
                throw ValidationException::withMessages([
                    'status' => 'Pengembalian stok gagal karena ada bahan yang tidak ditemukan.',
                ]);
            }

            foreach ($usages as $usage) {
                $ingredient = $ingredients->get(
                    (int) $usage->ingredient_id
                );

                $ingredient->current_stock = round(
                    (float) $ingredient->current_stock
                    + (float) $usage->total_quantity,
                    3
                );

                $ingredient->save();
            }

            // Status dibatalkan hanya setelah stok berhasil dikembalikan.
            $lockedOrder->status = 'dibatalkan';
            $lockedOrder->save();
        });

        $message = 'Pesanan berhasil dibatalkan dan seluruh stok bahan telah dikembalikan.';

        if (($validated['return_to'] ?? null) === 'queue') {
            // Kembali ke daftar semua pesanan agar pesanan yang baru dibatalkan tetap terlihat.
            return redirect()
                ->route('orders.index')
                ->with('status', $message);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('status', $message);
    }
}
