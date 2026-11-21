<?php

namespace App\Http\Controllers;

use App\Services\SupplierService;
use Illuminate\Http\RedirectResponse;

class SupplierSyncController extends Controller
{
    /** Menjalankan sinkronisasi harga dan mengirim ringkasannya ke halaman bahan. */
    public function store(
        SupplierService $supplierService
    ): RedirectResponse {
        $result = $supplierService->synchronizePrices();

        return redirect()
            ->route('ingredients.index')
            ->with('supplier_sync_result', $result);
    }
}
