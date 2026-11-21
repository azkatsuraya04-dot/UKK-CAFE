<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class CafeDataImportService
{
    private array $summary = [];
    private array $reportRows = [];

    /** Mengatur urutan validasi, impor bahan/menu/resep, dan pembuatan laporan. */
    public function import(
        UploadedFile $ingredientFile,
        UploadedFile $menuFile,
        UploadedFile $recipeFile
    ): array {
        $this->summary = [
            'ingredients_created' => 0,
            'ingredients_existing' => 0,
            'ingredients_skipped' => 0,
            'menus_created' => 0,
            'menus_existing' => 0,
            'menus_skipped' => 0,
            'recipe_details_created' => 0,
            'recipe_details_existing' => 0,
            'recipe_rows_skipped' => 0,
            'menus_without_valid_recipe' => 0,
        ];

        $this->reportRows = [];

        // Baca ketiga file terlebih dahulu.
        // Jika header salah, data belum akan diubah.
        $ingredientRows = $this->readCsv(
            $ingredientFile,
            'bahan.csv',
            ['kode', 'nama_bahan', 'satuan', 'stok_awal', 'harga_per_satuan']
        );

        $menuRows = $this->readCsv(
            $menuFile,
            'menu.csv',
            ['kode', 'nama_menu', 'kategori', 'harga_jual']
        );

        $recipeRows = $this->readCsv(
            $recipeFile,
            'resep.csv',
            ['kode_menu', 'nama_bahan', 'takaran', 'satuan']
        );

        $this->importIngredients($ingredientRows);
        $this->importMenus($menuRows);
        $this->importRecipes($recipeRows);
        $this->checkMenusWithoutRecipe();

        $this->summary['report_file'] = $this->writeReport();
        $this->summary['report_rows'] = count($this->reportRows);

        return $this->summary;
    }

    /** Membaca CSV, memeriksa header, dan menyimpan nomor baris sumber. */
    private function readCsv(
        UploadedFile $file,
        string $fileName,
        array $requiredHeaders
    ): array {
        $path = $file->getRealPath();

        if (! $path || ! is_file($path)) {
            throw new RuntimeException("File {$fileName} tidak dapat dibaca.");
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException("File {$fileName} gagal dibuka.");
        }

        $headers = fgetcsv($handle, null, ',', '"', '');

        if (! is_array($headers) || count($headers) === 0) {
            fclose($handle);
            throw new RuntimeException("Header {$fileName} tidak valid.");
        }

        $headers = array_map(
            fn ($header) => trim((string) $header),
            $headers
        );

        // Hilangkan BOM dari header pertama jika ada.
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        if (count(array_unique($headers)) !== count($headers)) {
            fclose($handle);
            throw new RuntimeException("Terdapat header duplikat pada {$fileName}.");
        }

        $missingHeaders = array_diff($requiredHeaders, $headers);

        if (count($missingHeaders) > 0) {
            fclose($handle);

            throw new RuntimeException(
                "Header {$fileName} tidak sesuai. Kolom yang dibutuhkan: " .
                implode(', ', $requiredHeaders)
            );
        }

        $rows = [];
        $line = 1;

        while (($values = fgetcsv($handle, null, ',', '"', '')) !== false) {
            $line++;

            if (count($values) === 1 && trim((string) $values[0]) === '') {
                continue;
            }

            if (count($values) !== count($headers)) {
                $this->addReport(
                    $fileName,
                    $line,
                    'SKIP',
                    'Jumlah kolom tidak sesuai dengan header CSV.'
                );

                continue;
            }

            $rows[] = [
                'data' => array_combine($headers, $values),
                'line' => $line,
            ];
        }

        fclose($handle);

        return $rows;
    }

    /** Merapikan spasi pada nama sebelum pencocokan data. */
    private function cleanName(mixed $value): string
    {
        return preg_replace('/\s+/u', ' ', trim((string) $value)) ?? '';
    }

    /** Membuat kunci nama agar pencocokan tidak terpengaruh kapitalisasi. */
    private function nameKey(mixed $value): string
    {
        $name = $this->cleanName($value);

        return function_exists('mb_strtolower')
            ? mb_strtolower($name, 'UTF-8')
            : strtolower($name);
    }

    /** Mengubah satuan CSV ke satuan dasar beserta faktor konversinya. */
    private function unitInfo(string $unit): ?array
    {
        $unit = strtolower(trim($unit));

        return match ($unit) {
            'kg' => ['base' => 'g', 'factor' => 1000],
            'g', 'gram', 'grams' => ['base' => 'g', 'factor' => 1],
            'liter', 'litre', 'l' => ['base' => 'ml', 'factor' => 1000],
            'ml' => ['base' => 'ml', 'factor' => 1],
            'pcs', 'pc' => ['base' => 'pcs', 'factor' => 1],
            default => null,
        };
    }

    /** Memastikan nilai angka yang dipakai lebih besar dari nol. */
    private function positiveNumber(mixed $value): ?float
    {
        $value = trim((string) $value);

        if ($value === '' || ! is_numeric($value)) {
            return null;
        }

        $number = (float) $value;

        if (! is_finite($number) || $number <= 0) {
            return null;
        }

        return $number;
    }

    /** Menambahkan satu catatan hasil impor ke laporan CSV. */
    private function addReport(
        string $file,
        int|string $line,
        string $status,
        string $message
    ): void {
        $this->reportRows[] = [
            'file' => $file,
            'baris' => $line,
            'status' => $status,
            'keterangan' => $message,
        ];
    }

    /** Mengimpor bahan tanpa menimpa stok dan harga bahan yang sudah ada. */
    private function importIngredients(array $rows): void
    {
        $seenCodes = [];
        $seenNames = [];

        $existingByCode = [];
        $existingByName = [];

        foreach (DB::table('ingredients')->get() as $ingredient) {
            if ($ingredient->supplier_code) {
                $existingByCode[$ingredient->supplier_code] = $ingredient;
            }

            $existingByName[$this->nameKey($ingredient->name)] = $ingredient;
        }

        foreach ($rows as $item) {
            $row = $item['data'];
            $line = $item['line'];

            $file = 'bahan.csv';
            $code = trim((string) ($row['kode'] ?? ''));
            $name = $this->cleanName($row['nama_bahan'] ?? '');
            $key = $this->nameKey($name);

            $unit = $this->unitInfo((string) ($row['satuan'] ?? ''));
            $stock = $this->positiveNumber($row['stok_awal'] ?? null);
            $price = $this->positiveNumber($row['harga_per_satuan'] ?? null);

            if (
                $code === '' ||
                $name === '' ||
                ! $unit ||
                $stock === null ||
                $price === null
            ) {
                $this->summary['ingredients_skipped']++;

                $this->addReport(
                    $file,
                    $line,
                    'SKIP',
                    'Kode, nama, satuan, stok, atau harga tidak valid.'
                );

                continue;
            }

            if (isset($seenCodes[$code]) || isset($seenNames[$key])) {
                $this->summary['ingredients_skipped']++;

                $this->addReport(
                    $file,
                    $line,
                    'SKIP',
                    'Kode atau nama bahan duplikat pada CSV.'
                );

                continue;
            }

            $seenCodes[$code] = true;
            $seenNames[$key] = true;

            try {
                // Bahan berdasarkan kode sudah tersedia.
                if (isset($existingByCode[$code])) {
                    $existing = $existingByCode[$code];

                    if ($existing->base_unit !== $unit['base']) {
                        $this->summary['ingredients_skipped']++;

                        $this->addReport(
                            $file,
                            $line,
                            'SKIP',
                            'Satuan bahan berbeda dengan data yang sudah ada.'
                        );

                        continue;
                    }

                    $this->summary['ingredients_existing']++;

                    $this->addReport(
                        $file,
                        $line,
                        'EXISTING',
                        'Bahan dengan kode tersebut sudah tersedia. Data lama dipertahankan.'
                    );

                    continue;
                }

                // Bahan berdasarkan nama sudah tersedia.
                if (isset($existingByName[$key])) {
                    $existing = $existingByName[$key];

                    if ($existing->base_unit !== $unit['base']) {
                        $this->summary['ingredients_skipped']++;

                        $this->addReport(
                            $file,
                            $line,
                            'SKIP',
                            'Nama bahan sudah ada, tetapi satuannya berbeda.'
                        );

                        continue;
                    }

                    // Tambahkan kode supplier hanya jika belum memiliki kode.
                    if (! $existing->supplier_code) {
                        DB::table('ingredients')
                            ->where('id', $existing->id)
                            ->update([
                                'supplier_code' => $code,
                                'updated_at' => now(),
                            ]);

                        $existing->supplier_code = $code;
                        $existingByCode[$code] = $existing;
                    }

                    $this->summary['ingredients_existing']++;

                    $this->addReport(
                        $file,
                        $line,
                        'EXISTING',
                        'Bahan dengan nama tersebut sudah tersedia. Stok dan harga lama dipertahankan.'
                    );

                    continue;
                }

                $stockBase = round($stock * $unit['factor'], 3);
                $priceBase = round($price / $unit['factor'], 4);

                $id = DB::table('ingredients')->insertGetId([
                    'supplier_code' => $code,
                    'name' => $name,
                    'base_unit' => $unit['base'],
                    'current_stock' => $stockBase,
                    'minimum_stock' => 0,
                    'unit_price' => $priceBase,
                    'price_updated_at' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $newIngredient = (object) [
                    'id' => $id,
                    'supplier_code' => $code,
                    'name' => $name,
                    'base_unit' => $unit['base'],
                ];

                $existingByCode[$code] = $newIngredient;
                $existingByName[$key] = $newIngredient;

                $this->summary['ingredients_created']++;

                $this->addReport(
                    $file,
                    $line,
                    'CREATED',
                    'Bahan berhasil ditambahkan.'
                );
            } catch (Throwable $e) {
                $this->summary['ingredients_skipped']++;

                $this->addReport(
                    $file,
                    $line,
                    'ERROR',
                    'Gagal menyimpan bahan: ' . $e->getMessage()
                );
            }
        }
    }

    /** Mengimpor menu dan mencocokkannya dengan kategori yang tersedia. */
    private function importMenus(array $rows): void
    {
        $categoryMap = [];

        foreach (DB::table('menu_categories')->get() as $category) {
            $categoryMap[$this->nameKey($category->name)] = $category;
        }

        $existingCodes = DB::table('menus')
            ->pluck('id', 'code')
            ->all();

        $seenCodes = [];

        foreach ($rows as $item) {
            $row = $item['data'];
            $line = $item['line'];

            $file = 'menu.csv';
            $code = trim((string) ($row['kode'] ?? ''));
            $name = $this->cleanName($row['nama_menu'] ?? '');
            $categoryName = $this->cleanName($row['kategori'] ?? '');
            $price = $this->positiveNumber($row['harga_jual'] ?? null);

            if (
                $code === '' ||
                $name === '' ||
                $categoryName === '' ||
                $price === null
            ) {
                $this->summary['menus_skipped']++;

                $this->addReport(
                    $file,
                    $line,
                    'SKIP',
                    'Kode, nama, kategori, atau harga menu tidak valid.'
                );

                continue;
            }

            if (isset($seenCodes[$code])) {
                $this->summary['menus_skipped']++;

                $this->addReport(
                    $file,
                    $line,
                    'SKIP',
                    'Kode menu duplikat pada CSV.'
                );

                continue;
            }

            $seenCodes[$code] = true;

            $category = $categoryMap[$this->nameKey($categoryName)] ?? null;

            if (! $category) {
                $this->summary['menus_skipped']++;

                $this->addReport(
                    $file,
                    $line,
                    'SKIP',
                    'Kategori menu tidak ditemukan. Periksa data kategori.'
                );

                continue;
            }

            if (isset($existingCodes[$code])) {
                $this->summary['menus_existing']++;

                $this->addReport(
                    $file,
                    $line,
                    'EXISTING',
                    'Menu sudah tersedia. Harga jual dan data lama dipertahankan.'
                );

                continue;
            }

            try {
                $id = DB::table('menus')->insertGetId([
                    'code' => $code,
                    'category_id' => $category->id,
                    'name' => $name,
                    'selling_price' => $price,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $existingCodes[$code] = $id;

                $this->summary['menus_created']++;

                $this->addReport(
                    $file,
                    $line,
                    'CREATED',
                    'Menu berhasil ditambahkan.'
                );
            } catch (Throwable $e) {
                $this->summary['menus_skipped']++;

                $this->addReport(
                    $file,
                    $line,
                    'ERROR',
                    'Gagal menyimpan menu: ' . $e->getMessage()
                );
            }
        }
    }

    /** Memetakan bahan resep; baris dengan bahan yang tidak dikenal dilewati. */
    private function importRecipes(array $rows): void
    {
        $ingredientMap = [];

        foreach (DB::table('ingredients')->get() as $ingredient) {
            $ingredientMap[$this->nameKey($ingredient->name)] = $ingredient;
        }

        $menuMap = [];

        foreach (DB::table('menus')->get() as $menu) {
            $menuMap[$menu->code] = $menu;
        }

        $seenDetails = [];
        $menuCompleteness = [];

        foreach ($rows as $item) {
            $row = $item['data'];
            $line = $item['line'];

            $file = 'resep.csv';
            $menuCode = trim((string) ($row['kode_menu'] ?? ''));
            $ingredientName = $this->cleanName($row['nama_bahan'] ?? '');
            $quantity = $this->positiveNumber($row['takaran'] ?? null);
            $unit = $this->unitInfo((string) ($row['satuan'] ?? ''));
            $menuForRow = $menuMap[$menuCode] ?? null;

            if ($menuForRow) {
                $menuCompleteness[$menuForRow->id] ??= true;
            }

            if (
                $menuCode === '' ||
                $ingredientName === '' ||
                $quantity === null ||
                ! $unit
            ) {
                if ($menuForRow) {
                    $menuCompleteness[$menuForRow->id] = false;
                }

                $this->summary['recipe_rows_skipped']++;

                $this->addReport(
                    $file,
                    $line,
                    'SKIP',
                    'Data resep atau takaran tidak valid.'
                );

                continue;
            }

            $menu = $menuForRow;

            if (! $menu) {
                $this->summary['recipe_rows_skipped']++;

                $this->addReport(
                    $file,
                    $line,
                    'SKIP',
                    'Kode menu tidak ditemukan.'
                );

                continue;
            }

            // Alias khusus sesuai petunjuk normalisasi.
            if (
                $menuCode === 'MNU-005' &&
                $this->nameKey($ingredientName) === $this->nameKey('Biji kopi arabica')
            ) {
                $ingredientName = 'Biji kopi arabika';
            }

            $ingredient = $ingredientMap[$this->nameKey($ingredientName)] ?? null;

            if (! $ingredient) {
                $menuCompleteness[$menu->id] = false;
                $this->summary['recipe_rows_skipped']++;

                $this->addReport(
                    $file,
                    $line,
                    'SKIP',
                    "Bahan tidak ditemukan: {$ingredientName}."
                );

                continue;
            }

            if ($ingredient->base_unit !== $unit['base']) {
                $menuCompleteness[$menu->id] = false;
                $this->summary['recipe_rows_skipped']++;

                $this->addReport(
                    $file,
                    $line,
                    'SKIP',
                    'Satuan resep tidak sesuai dengan satuan dasar bahan.'
                );

                continue;
            }

            $detailKey = $menu->id . ':' . $ingredient->id;

            if (isset($seenDetails[$detailKey])) {
                $this->summary['recipe_details_existing']++;

                $this->addReport(
                    $file,
                    $line,
                    'EXISTING',
                    'Detail resep duplikat pada CSV.'
                );

                continue;
            }

            $seenDetails[$detailKey] = true;

            try {
                $result = DB::transaction(function () use (
                    $menu,
                    $ingredient,
                    $quantity,
                    $unit
                ) {
                    $recipe = DB::table('recipes')
                        ->where('menu_id', $menu->id)
                        ->first();

                    if (! $recipe) {
                        $recipeId = DB::table('recipes')->insertGetId([
                            'menu_id' => $menu->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $recipeId = $recipe->id;
                    }

                    $exists = DB::table('recipe_details')
                        ->where('recipe_id', $recipeId)
                        ->where('ingredient_id', $ingredient->id)
                        ->exists();

                    if ($exists) {
                        return false;
                    }

                    DB::table('recipe_details')->insert([
                        'recipe_id' => $recipeId,
                        'ingredient_id' => $ingredient->id,
                        'quantity' => round($quantity * $unit['factor'], 3),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    return true;
                });

                if ($result) {
                    $this->summary['recipe_details_created']++;

                    $this->addReport(
                        $file,
                        $line,
                        'CREATED',
                        'Detail resep berhasil ditambahkan.'
                    );
                } else {
                    $this->summary['recipe_details_existing']++;

                    $this->addReport(
                        $file,
                        $line,
                        'EXISTING',
                        'Detail resep sudah tersedia. Takaran lama dipertahankan.'
                    );
                }
            } catch (Throwable $e) {
                $menuCompleteness[$menu->id] = false;
                $this->summary['recipe_rows_skipped']++;

                $this->addReport(
                    $file,
                    $line,
                    'ERROR',
                    'Gagal menyimpan detail resep: ' . $e->getMessage()
                );
            }
        }

        foreach ($menuCompleteness as $menuId => $isComplete) {
            DB::table('recipes')
                ->where('menu_id', $menuId)
                ->update([
                    'is_complete' => $isComplete,
                    'updated_at' => now(),
                ]);
        }
    }

    /** Memeriksa menu yang tidak memiliki komposisi resep valid/lengkap. */
    private function checkMenusWithoutRecipe(): void
    {
        $this->summary['menus_without_valid_recipe'] = DB::table('menus')
            ->leftJoin('recipes', 'menus.id', '=', 'recipes.menu_id')
            ->leftJoin('recipe_details', 'recipes.id', '=', 'recipe_details.recipe_id')
            ->where(function ($query) {
                $query->whereNull('recipe_details.id')
                    ->orWhere('recipes.is_complete', false);
            })
            ->distinct()
            ->count('menus.id');
    }

    /** Menulis laporan hasil impor dan baris CSV yang dilewati. */
    private function writeReport(): string
    {
        $directory = storage_path('app/cafe-import-reports');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = 'cafe-import-' . now()->format('Ymd-His-u') . '.csv';
        $path = $directory . DIRECTORY_SEPARATOR . $filename;

        $handle = fopen($path, 'w');

        if ($handle === false) {
            throw new RuntimeException('Laporan impor tidak dapat dibuat.');
        }

        // BOM agar karakter Indonesia terbaca baik di Excel.
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'file',
            'baris',
            'status',
            'keterangan',
        ]);

        foreach ($this->reportRows as $report) {
            fputcsv($handle, [
                $report['file'],
                $report['baris'],
                $report['status'],
                $report['keterangan'],
            ]);
        }

        fclose($handle);

        return $filename;
    }
}
