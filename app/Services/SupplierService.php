<?php

namespace App\Services;

use App\Models\Ingredient;
use DateTimeImmutable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SupplierService
{
    /**
     * Mengambil harga bahan terbaru dari Supplier
     * dan memperbarui harga bahan yang sudah ada.
     */
    public function synchronizePrices(): array
    {
        $baseUrl = config('services.supplier.base_url');
        $apiKey = config('services.supplier.api_key');
        $timeout = (int) config('services.supplier.timeout', 10);

        // Memeriksa konfigurasi sebelum mengirim request.
        if (
            !is_string($baseUrl) ||
            trim($baseUrl) === '' ||
            !is_string($apiKey) ||
            trim($apiKey) === ''
        ) {
            return $this->fallbackResult(
                'Konfigurasi Supplier belum lengkap.'
            );
        }

        // Mengirim GET request ke layanan Supplier.
        try {
            $response = Http::acceptJson()
                ->withHeaders([
                    'X-API-Key' => $apiKey,
                ])
                ->connectTimeout(5)
                ->timeout($timeout)
                ->get(
                    rtrim($baseUrl, '/') . '/harga-bahan'
                );
        } catch (ConnectionException $exception) {
            Log::warning(
                'Layanan Supplier tidak dapat dihubungi.',
                ['message' => $exception->getMessage()]
            );

            return $this->fallbackResult(
                'Supplier tidak dapat dihubungi. Harga terakhir tetap digunakan.'
            );
        }

        // API Key salah atau tidak valid.
        if ($response->unauthorized()) {
            Log::warning(
                'Supplier menolak request karena API Key tidak valid.'
            );

            return $this->fallbackResult(
                'API Key Supplier tidak valid. Harga terakhir tetap digunakan.'
            );
        }

        // Menangani status HTTP selain sukses.
        if (!$response->successful()) {
            Log::warning(
                'Supplier mengembalikan respons gagal.',
                ['status' => $response->status()]
            );

            return $this->fallbackResult(
                'Layanan Supplier sedang bermasalah. Harga terakhir tetap digunakan.'
            );
        }

        // Mengambil isi respons JSON.
        $payload = $response->json();

        // Memeriksa struktur respons.
        if (
            !is_array($payload) ||
            !isset($payload['diperbarui']) ||
            !isset($payload['data']) ||
            !is_array($payload['data'])
        ) {
            return $this->fallbackResult(
                'Format respons Supplier tidak sesuai.'
            );
        }

        // Memeriksa format tanggal dari Supplier.
        $sourceDate = $payload['diperbarui'];

        if (!is_string($sourceDate)) {
            return $this->fallbackResult(
                'Tanggal pembaruan Supplier tidak valid.'
            );
        }

        $updatedDate = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $sourceDate
        );

        $dateErrors = DateTimeImmutable::getLastErrors();

        if (
            $updatedDate === false ||
            (
                $dateErrors !== false &&
                (
                    $dateErrors['warning_count'] > 0 ||
                    $dateErrors['error_count'] > 0
                )
            ) ||
            $updatedDate->format('Y-m-d') !== $sourceDate
        ) {
            return $this->fallbackResult(
                'Tanggal pembaruan Supplier tidak valid.'
            );
        }

        $updatedCount = 0;
        $skippedCount = 0;
        $skippedDetails = [];
        $seenCodes = [];

        // Memperbarui data dalam satu transaksi database.
        DB::transaction(function () use (
            $payload,
            $sourceDate,
            &$updatedCount,
            &$skippedCount,
            &$skippedDetails,
            &$seenCodes
        ) {
            foreach ($payload['data'] as $index => $item) {

                // Memeriksa bentuk setiap data bahan.
                if (!is_array($item)) {
                    $this->recordSkipped(
                        $skippedCount,
                        $skippedDetails,
                        'Baris ' . ($index + 1) . ': format data tidak valid.'
                    );

                    continue;
                }

                $code = $item['kode'] ?? null;
                $unit = $item['satuan_dasar'] ?? null;
                $price = $item['harga_per_satuan'] ?? null;

                if (
                    !is_string($code) ||
                    trim($code) === '' ||
                    !is_string($unit) ||
                    !in_array($unit, ['g', 'ml', 'pcs'], true) ||
                    !is_numeric($price) ||
                    !is_finite((float) $price) ||
                    (float) $price < 0
                ) {
                    $this->recordSkipped(
                        $skippedCount,
                        $skippedDetails,
                        'Baris ' . ($index + 1) . ': kode, satuan, atau harga tidak valid.'
                    );

                    continue;
                }

                $code = trim($code);

                // Menghindari kode Supplier ganda dalam satu respons.
                if (isset($seenCodes[$code])) {
                    $this->recordSkipped(
                        $skippedCount,
                        $skippedDetails,
                        'Kode ' . $code . ': muncul lebih dari sekali.'
                    );

                    continue;
                }

                $seenCodes[$code] = true;

                // Mencocokkan kode Supplier dengan bahan lokal.
                $ingredient = Ingredient::where(
                    'supplier_code',
                    $code
                )->first();

                if (!$ingredient) {
                    $this->recordSkipped(
                        $skippedCount,
                        $skippedDetails,
                        'Kode ' . $code . ': bahan tidak ditemukan di database lokal.'
                    );

                    continue;
                }

                // Memastikan satuan Supplier dan bahan lokal sama.
                if ($ingredient->base_unit !== $unit) {
                    $this->recordSkipped(
                        $skippedCount,
                        $skippedDetails,
                        'Kode ' . $code . ': satuan tidak sesuai.'
                    );

                    continue;
                }

                // Hanya harga dan tanggal harga yang diperbarui.
                $ingredient->update([
                    'unit_price' => (string) $price,
                    'price_updated_at' => $sourceDate,
                ]);

                $updatedCount++;
            }
        });

        Log::info('Sinkronisasi harga Supplier selesai.', [
            'updated' => $updatedCount,
            'skipped' => $skippedCount,
            'price_date' => $sourceDate,
        ]);

        return [
            'success' => true,
            'using_fallback' => false,
            'message' => 'Sinkronisasi harga Supplier selesai.',
            'updated' => $updatedCount,
            'skipped' => $skippedCount,
            'price_date' => $sourceDate,
            'skipped_details' => $skippedDetails,
        ];
    }

    /**
     * Menambahkan catatan data yang dilewati.
     */
    private function recordSkipped(
        int &$count,
        array &$details,
        string $reason
    ): void {
        $count++;

        // Membatasi detail agar hasil tidak terlalu panjang.
        if (count($details) < 20) {
            $details[] = $reason;
        }
    }

    /**
     * Mengembalikan hasil fallback tanpa mengubah harga lokal.
     */
    private function fallbackResult(string $message): array
    {
        return [
            'success' => false,
            'using_fallback' => true,
            'message' => $message,
            'updated' => 0,
            'skipped' => 0,
            'price_date' => null,
            'skipped_details' => [],
        ];
    }
}
