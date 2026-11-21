<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoStockSeeder extends Seeder
{
    /** Menyiapkan stok awal demo satu kali sesuai file seed stok demo. */
    public function run(): void
    {
        // Penanda yang dibuat oleh proses impor lama.
        $oldMarker = storage_path(
            'app/cafe-data-import/initial-import.json'
        );

        // Penanda untuk proses seeder ini.
        $marker = storage_path(
            'app/cafe-data-import/demo-stock-seeder.json'
        );

        if (is_file($oldMarker) || is_file($marker)) {
            $this->command?->warn(
                'Stok demo sudah pernah diterapkan. Tidak ada stok yang diubah.'
            );

            return;
        }

        $path = database_path(
            'data/Varian_C_Kafe/Data_Seeder_CSV/seed_stok_demo.csv'
        );

        if (! is_file($path)) {
            throw new RuntimeException(
                'File seed_stok_demo.csv tidak ditemukan.'
            );
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException('File stok demo tidak dapat dibuka.');
        }

        $headers = fgetcsv($handle, null, ',', '"', '');

        if (! is_array($headers)) {
            fclose($handle);
            throw new RuntimeException('Header CSV stok demo tidak valid.');
        }

        $headers = array_map(
            fn ($header) => trim((string) $header),
            $headers
        );

        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        foreach (['nama_bahan', 'jumlah', 'satuan'] as $required) {
            if (! in_array($required, $headers, true)) {
                fclose($handle);
                throw new RuntimeException(
                    "Kolom {$required} tidak ditemukan."
                );
            }
        }

        $updates = [];
        $line = 1;

        while (($values = fgetcsv($handle, null, ',', '"', '')) !== false) {
            $line++;

            if (count($values) !== count($headers)) {
                throw new RuntimeException(
                    "Jumlah kolom tidak sesuai pada baris {$line}."
                );
            }

            $row = array_combine($headers, $values);

            $name = $this->cleanName($row['nama_bahan'] ?? '');
            $quantity = $row['jumlah'] ?? '';
            $unit = strtolower(trim((string) ($row['satuan'] ?? '')));

            if ($name === '' || ! is_numeric($quantity) || (float) $quantity <= 0) {
                throw new RuntimeException(
                    "Data stok tidak valid pada baris {$line}."
                );
            }

            $unitInfo = match ($unit) {
                'kg' => ['base' => 'g', 'factor' => 1000],
                'g', 'gram', 'grams' => ['base' => 'g', 'factor' => 1],
                'liter', 'litre', 'l' => ['base' => 'ml', 'factor' => 1000],
                'ml' => ['base' => 'ml', 'factor' => 1],
                'pcs', 'pc' => ['base' => 'pcs', 'factor' => 1],
                default => null,
            };

            if (! $unitInfo) {
                throw new RuntimeException(
                    "Satuan tidak dikenal pada baris {$line}."
                );
            }

            $ingredient = DB::table('ingredients')
                ->where('name', $name)
                ->first();

            if (! $ingredient) {
                throw new RuntimeException(
                    "Bahan {$name} belum tersedia. Impor bahan baku terlebih dahulu."
                );
            }

            if ($ingredient->base_unit !== $unitInfo['base']) {
                throw new RuntimeException(
                    "Satuan bahan {$name} tidak sesuai."
                );
            }

            $updates[] = [
                'id' => $ingredient->id,
                'stock' => round(
                    (float) $quantity * $unitInfo['factor'],
                    3
                ),
            ];
        }

        fclose($handle);

        if (count($updates) === 0) {
            throw new RuntimeException('Tidak ada data stok demo yang valid.');
        }

        DB::transaction(function () use ($updates) {
            foreach ($updates as $item) {
                $ingredient = DB::table('ingredients')
                    ->where('id', $item['id'])
                    ->lockForUpdate()
                    ->first();

                if (! $ingredient) {
                    throw new RuntimeException(
                        'Bahan tidak ditemukan saat memperbarui stok.'
                    );
                }

                DB::table('ingredients')
                    ->where('id', $item['id'])
                    ->update([
                        'current_stock' => $item['stock'],
                        'updated_at' => now(),
                    ]);
            }
        });

        $directory = dirname($marker);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        file_put_contents($marker, json_encode([
            'applied_at' => now()->toDateTimeString(),
        ], JSON_PRETTY_PRINT));

        $this->command?->info(
            'Stok demo berhasil diterapkan.'
        );
    }

    /** Menormalkan spasi nama bahan dari CSV stok demo. */
    private function cleanName(mixed $value): string
    {
        return preg_replace(
            '/\s+/u',
            ' ',
            trim((string) $value)
        ) ?? '';
    }
}
