<?php

namespace App\Console\Commands;

use App\Services\SupplierService;
use Illuminate\Console\Command;

class SyncSupplierPrices extends Command
{
    /**
     * Nama perintah Artisan.
     */
    protected $signature = 'supplier:sync-prices';

    /**
     * Keterangan perintah.
     */
    protected $description = 'Mengambil harga bahan terbaru dari Supplier UKK';

    /**
     * Menjalankan sinkronisasi harga.
     */
    public function handle(SupplierService $supplierService): int
    {
        $result = $supplierService->synchronizePrices();

        // Jika layanan gagal, gunakan harga terakhir.
        if ($result['using_fallback']) {
            $this->warn($result['message']);

            $this->info(
                'Harga terakhir yang tersimpan tetap digunakan.'
            );

            return self::SUCCESS;
        }

        $this->info($result['message']);

        $this->line(
            'Tanggal data Supplier: ' . $result['price_date']
        );

        $this->line(
            'Harga berhasil diperbarui: ' . $result['updated']
        );

        $this->line(
            'Data dilewati: ' . $result['skipped']
        );

        foreach ($result['skipped_details'] as $detail) {
            $this->warn('- ' . $detail);
        }

        if ($result['skipped'] > 20) {
            $this->warn(
                'Detail lainnya tidak ditampilkan. Total data yang dilewati: '
                . $result['skipped']
            );
        }

        return self::SUCCESS;
    }
}
