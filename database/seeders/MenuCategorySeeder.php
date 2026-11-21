<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MenuCategorySeeder extends Seeder
{
    /** Mengimpor master kategori secara aman tanpa membuat data duplikat. */
    public function run(): void
    {
        $path = database_path(
            'data/Varian_C_Kafe/Data_Seeder_CSV/master_kategori_menu.csv'
        );

        if (! is_file($path)) {
            throw new RuntimeException(
                'File master_kategori_menu.csv tidak ditemukan.'
            );
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException('File kategori tidak dapat dibuka.');
        }

        $headers = fgetcsv($handle, null, ',', '"', '');

        if (! is_array($headers)) {
            fclose($handle);
            throw new RuntimeException('Header CSV kategori tidak valid.');
        }

        $headers = array_map(
            fn ($header) => trim((string) $header),
            $headers
        );

        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        if (
            ! in_array('kode_kategori', $headers, true) ||
            ! in_array('nama_kategori', $headers, true)
        ) {
            fclose($handle);
            throw new RuntimeException('Kolom CSV kategori tidak sesuai.');
        }

        $existingByCode = [];
        $existingByName = [];

        foreach (DB::table('menu_categories')->get() as $category) {
            $existingByCode[$category->code] = $category;
            $existingByName[$this->nameKey($category->name)] = $category;
        }

        $created = 0;
        $existing = 0;
        $line = 1;

        DB::transaction(function () use (
            $handle,
            $headers,
            &$existingByCode,
            &$existingByName,
            &$created,
            &$existing,
            &$line
        ) {
            while (($values = fgetcsv($handle, null, ',', '"', '')) !== false) {
                $line++;

                if (count($values) !== count($headers)) {
                    $this->command?->warn(
                        "Baris {$line} dilewati: jumlah kolom tidak sesuai."
                    );
                    continue;
                }

                $row = array_combine($headers, $values);

                $code = trim((string) ($row['kode_kategori'] ?? ''));
                $name = $this->cleanName($row['nama_kategori'] ?? '');
                $key = $this->nameKey($name);

                if ($code === '' || $name === '') {
                    $this->command?->warn(
                        "Baris {$line} dilewati: kode atau nama kosong."
                    );
                    continue;
                }

                $byCode = $existingByCode[$code] ?? null;
                $byName = $existingByName[$key] ?? null;

                if ($byCode || $byName) {
                    $sameCategory =
                        $byCode &&
                        $byName &&
                        $byCode->id === $byName->id;

                    if (! $sameCategory) {
                        throw new RuntimeException(
                            "Konflik kode atau nama kategori pada baris {$line}."
                        );
                    }

                    $existing++;

                    continue;
                }

                $id = DB::table('menu_categories')->insertGetId([
                    'code' => $code,
                    'name' => $name,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $category = (object) [
                    'id' => $id,
                    'code' => $code,
                    'name' => $name,
                ];

                $existingByCode[$code] = $category;
                $existingByName[$key] = $category;

                $created++;
            }
        });

        fclose($handle);

        $this->command?->info("Kategori ditambahkan: {$created}");
        $this->command?->info("Kategori sudah tersedia: {$existing}");
    }

    /** Merapikan spasi pada nama kategori. */
    private function cleanName(mixed $value): string
    {
        return preg_replace(
            '/\s+/u',
            ' ',
            trim((string) $value)
        ) ?? '';
    }

    /** Membuat kunci nama kategori untuk pemeriksaan duplikasi. */
    private function nameKey(mixed $value): string
    {
        $name = $this->cleanName($value);

        return function_exists('mb_strtolower')
            ? mb_strtolower($name, 'UTF-8')
            : strtolower($name);
    }
}
