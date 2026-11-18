<?php

namespace App\Http\Controllers;

use App\Services\SupplierService;
use Illuminate\Http\RedirectResponse;

class SupplierSyncController extends Controller
{
    public function store(
        SupplierService $supplierService
    ): RedirectResponse {
        $result = $supplierService->synchronizePrices();

        return redirect()
            ->route('ingredients.index')
            ->with('supplier_sync_result', $result);
    }
}
