<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class CafeDataImportService
{
    private array $summary = [];
    private array $reportRows = [];

    private string $basePath;

    public function __construct()
    {
        $this->basePath = database_path('data/Varian_C_Kafe');
    }

    public function import(): array
    {
        $this->summary = [
            'categories_created' => 0,
            'categories_existing' => 0,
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
            'demo_stock' => 'belum diterapkan',
        ];

        $this->reportRows = [];

        // 1. Kategori menu
        $this->importCategories();

        // 2. Bahan baku
        $this->importIngredients();

        // 3. Menu
        $this->importMenus();

        // 4. Resep
        $this->importRecipes();

        // 5. Periksa menu yang belum memiliki resep valid
        $this->checkMenusWithoutRecipe();

        // 6. Terapkan stok demo
        $this->importDemoStock();

        // 7. Buat laporan hasil import
        $this->writeReport();

        return $this->summary;
    }

    /**
     * Membaca file CSV dan mengubahnya menjadi array asosiatif.
     */
    private function readCsv(string $relativePath): array
    {
        $path = $this->basePath . '/' . $relativePath;

        if (! file_exists($path)) {
            throw new RuntimeException("File CSV tidak ditemukan: {$path}");
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException("File CSV tidak dapat dibuka: {$path}");
        }

        $headers = fgetcsv($handle, null, ',', '"', '');

        if (! is_array($headers)) {
            fclose($handle);
            throw new RuntimeException("Header CSV tidak valid: {$path}");
        }

        $headers = array_map(
            fn ($header) => trim((string) $header),
            $headers
        );

        // Menghapus BOM jika ada pada kolom pertama.
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        $rows = [];
        $line = 1;

        while (($values = fgetcsv($handle, null, ',', '"', '')) !== false) {
            $line++;

            if (count($values) === 1 && trim((string) $values[0]) === '') {
                continue;
            }

            if (count($values) !== count($headers)) {
                $this->addReport(
                    $relativePath,
                    $line,
                    'SKIP',
                    'Jumlah kolom tidak sesuai header CSV.'
                );

                continue;
            }

            $row = array_combine($headers, $values);
            $row['_line'] = $line;

            $rows[] = $row;
        }

        fclose($handle);

        return $rows;
    }

    /**
     * Membersihkan nama dengan menghapus spasi berlebih.
     */
    private function cleanName(mixed $value): string
    {
        $name = preg_replace('/\s+/u', ' ', trim((string) $value));

        return $name ?? '';
    }

    /**
     * Membuat kunci nama agar perbandingan tidak sensitif
     * terhadap huruf besar/kecil dan spasi berlebih.
     */
    private function nameKey(mixed $value): string
    {
        $name = $this->cleanName($value);

        return function_exists('mb_strtolower')
            ? mb_strtolower($name, 'UTF-8')
            : strtolower($name);
    }

    /**
     * Mengubah satuan sumber menjadi satuan dasar.
     *
     * kg     -> g  (x 1000)
     * liter  -> ml (x 1000)
     * g/ml/pcs tetap.
     */
    private function unitInfo(string $unit): ?array
    {
        $unit = strtolower(trim($unit));

        return match ($unit) {
            'kg' => ['base' => 'g', 'factor' => 1000],
            'g', 'gram', 'grams' => ['base' => 'g', 'factor' => 1],

            'liter', 'litre', 'l' => [
                'base' => 'ml',
                'factor' => 1000,
            ],

            'ml' => ['base' => 'ml', 'factor' => 1],

            'pcs', 'pc' => ['base' => 'pcs', 'factor' => 1],

            default => null,
        };
    }

    /**
     * Memeriksa angka positif.
     */
    private function positiveNumber(mixed $value): ?float
    {
        if (! is_numeric($value)) {
            return null;
        }

        $number = (float) $value;

        if (! is_finite($number) || $number <= 0) {
            return null;
        }

        return $number;
    }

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

    /**
     * IMPORT KATEGORI
     */
    private function importCategories(): void
    {
        $file = 'Data_Seeder_CSV/master_kategori_menu.csv';
        $rows = $this->readCsv($file);

        $seenNames = [];

        foreach ($rows as $row) {
            $code = trim((string) ($row['kode_kategori'] ?? ''));
            $name = $this->cleanName($row['nama_kategori'] ?? '');
            $key = $this->nameKey($name);
            $line = $row['_line'];

            if ($code === '' || $name === '') {
                $this->addReport($file, $line, 'SKIP', 'Kode atau nama kategori kosong.');
                continue;
            }

            if (isset($seenNames[$key])) {
                $this->addReport($file, $line, 'SKIP', 'Kategori duplikat pada CSV.');
                continue;
            }

            $seenNames[$key] = true;

            try {
                $existing = DB::table('menu_categories')
                    ->where('name', $name)
                    ->first();

                if ($existing) {
                    $this->summary['categories_existing']++;
                    $this->addReport($file, $line, 'EXISTING', 'Kategori sudah tersedia.');
                    continue;
                }

                $codeExists = DB::table('menu_categories')
                    ->where('code', $code)
                    ->exists();

                if ($codeExists) {
                    $this->addReport($file, $line, 'SKIP', 'Kode kategori sudah digunakan.');
                    continue;
                }

                DB::table('menu_categories')->insert([
                    'code' => $code,
                    'name' => $name,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $this->summary['categories_created']++;
                $this->addReport($file, $line, 'CREATED', 'Kategori berhasil ditambahkan.');
            } catch (Throwable $e) {
                $this->addReport($file, $line, 'ERROR', $e->getMessage());
            }
        }
    }

    /**
     * IMPORT BAHAN BAKU
     */
    private function importIngredients(): void
    {
        $file = 'Data_Awal/bahan.csv';
        $rows = $this->readCsv($file);

        $seenCodes = [];
        $seenNames = [];

        foreach ($rows as $row) {
            $code = trim((string) ($row['kode'] ?? ''));
            $name = $this->cleanName($row['nama_bahan'] ?? '');
            $line = $row['_line'];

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
                $this->addReport($file, $line, 'SKIP', 'Kode atau nama bahan duplikat pada CSV.');
                continue;
            }

            $seenCodes[$code] = true;
            $seenNames[$key] = true;

            try {
                $existingCode = DB::table('ingredients')
                    ->where('supplier_code', $code)
                    ->first();

                if ($existingCode) {
                    if ($existingCode->base_unit !== $unit['base']) {
                        $this->summary['ingredients_skipped']++;
                        $this->addReport($file, $line, 'SKIP', 'Satuan bahan berbeda dengan data yang sudah ada.');
                        continue;
                    }

                    $this->summary['ingredients_existing']++;
                    $this->addReport($file, $line, 'EXISTING', 'Bahan dengan kode ini sudah tersedia.');
                    continue;
                }

                $existingName = DB::table('ingredients')
                    ->where('name', $name)
                    ->first();

                if ($existingName) {
                    if ($existingName->base_unit !== $unit['base']) {
                        $this->summary['ingredients_skipped']++;
                        $this->addReport($file, $line, 'SKIP', 'Nama bahan ada, tetapi satuannya berbeda.');
                        continue;
                    }

                    if (! $existingName->supplier_code) {
                        DB::table('ingredients')
                            ->where('id', $existingName->id)
                            ->update([
                                'supplier_code' => $code,
                                'updated_at' => now(),
                            ]);
                    }

                    $this->summary['ingredients_existing']++;
                    $this->addReport($file, $line, 'EXISTING', 'Bahan dengan nama ini sudah tersedia.');
                    continue;
                }

                $stockBase = round($stock * $unit['factor'], 3);
                $priceBase = round($price / $unit['factor'], 4);

                DB::table('ingredients')->insert([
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

                $this->summary['ingredients_created']++;
                $this->addReport($file, $line, 'CREATED', 'Bahan berhasil ditambahkan.');
            } catch (Throwable $e) {
                $this->summary['ingredients_skipped']++;
                $this->addReport($file, $line, 'ERROR', $e->getMessage());
            }
        }
    }

    /**
     * IMPORT MENU
     */
    private function importMenus(): void
    {
        $file = 'Data_Awal/menu.csv';
        $rows = $this->readCsv($file);

        $seenCodes = [];

        foreach ($rows as $row) {
            $code = trim((string) ($row['kode'] ?? ''));
            $name = $this->cleanName($row['nama_menu'] ?? '');
            $categoryName = $this->cleanName($row['kategori'] ?? '');
            $price = $this->positiveNumber($row['harga_jual'] ?? null);
            $line = $row['_line'];

            if (
                $code === '' ||
                $name === '' ||
                $categoryName === '' ||
                $price === null
            ) {
                $this->summary['menus_skipped']++;
                $this->addReport($file, $line, 'SKIP', 'Data menu tidak valid.');
                continue;
            }

            if (isset($seenCodes[$code])) {
                $this->summary['menus_skipped']++;
                $this->addReport($file, $line, 'SKIP', 'Kode menu duplikat pada CSV.');
                continue;
            }

            $seenCodes[$code] = true;

            try {
                $category = DB::table('menu_categories')
                    ->where('name', $categoryName)
                    ->first();

                if (! $category) {
                    $this->summary['menus_skipped']++;
                    $this->addReport($file, $line, 'SKIP', 'Kategori menu tidak ditemukan.');
                    continue;
                }

                $existing = DB::table('menus')
                    ->where('code', $code)
                    ->first();

                if ($existing) {
                    $this->summary['menus_existing']++;
                    $this->addReport($file, $line, 'EXISTING', 'Menu dengan kode ini sudah tersedia.');
                    continue;
                }

                DB::table('menus')->insert([
                    'code' => $code,
                    'category_id' => $category->id,
                    'name' => $name,
                    'selling_price' => $price,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $this->summary['menus_created']++;
                $this->addReport($file, $line, 'CREATED', 'Menu berhasil ditambahkan.');
            } catch (Throwable $e) {
                $this->summary['menus_skipped']++;
                $this->addReport($file, $line, 'ERROR', $e->getMessage());
            }
        }
    }

    /**
     * IMPORT RESEP
     */
    private function importRecipes(): void
    {
        $file = 'Data_Awal/resep.csv';
        $rows = $this->readCsv($file);

        $ingredientMap = [];

        foreach (DB::table('ingredients')->get() as $ingredient) {
            $ingredientMap[$this->nameKey($ingredient->name)] = $ingredient;
        }

        $menuMap = [];

        foreach (DB::table('menus')->get() as $menu) {
            $menuMap[$menu->code] = $menu;
        }

        $seenDetails = [];

        foreach ($rows as $row) {
            $menuCode = trim((string) ($row['kode_menu'] ?? ''));
            $ingredientName = $this->cleanName($row['nama_bahan'] ?? '');
            $quantity = $this->positiveNumber($row['takaran'] ?? null);
            $unit = $this->unitInfo((string) ($row['satuan'] ?? ''));
            $line = $row['_line'];

            if ($menuCode === '' || $ingredientName === '' || $quantity === null || ! $unit) {
                $this->summary['recipe_rows_skipped']++;
                $this->addReport($file, $line, 'SKIP', 'Data resep atau takaran tidak valid.');
                continue;
            }

            if (! isset($menuMap[$menuCode])) {
                $this->summary['recipe_rows_skipped']++;
                $this->addReport($file, $line, 'SKIP', 'Kode menu tidak ditemukan.');
                continue;
            }

            /*
             * Alias typo yang memang disetujui:
             * Biji kopi arabica pada MNU-005
             * dipetakan ke Biji kopi arabika.
             *
             * Nama bahan lain yang tidak ditemukan tetap dilewati.
             */
            if (
                $menuCode === 'MNU-005' &&
                $this->nameKey($ingredientName) === $this->nameKey('Biji kopi arabica')
            ) {
                $ingredientName = 'Biji kopi arabika';
            }

            $ingredientKey = $this->nameKey($ingredientName);
            $ingredient = $ingredientMap[$ingredientKey] ?? null;

            if (! $ingredient) {
                $this->summary['recipe_rows_skipped']++;
                $this->addReport($file, $line, 'SKIP', "Bahan tidak ditemukan: {$ingredientName}.");
                continue;
            }

            if ($ingredient->base_unit !== $unit['base']) {
                $this->summary['recipe_rows_skipped']++;
                $this->addReport($file, $line, 'SKIP', 'Satuan resep tidak sesuai dengan satuan dasar bahan.');
                continue;
            }

            $menu = $menuMap[$menuCode];
            $detailKey = $menuCode . ':' . $ingredient->id;

            if (isset($seenDetails[$detailKey])) {
                $this->summary['recipe_details_existing']++;
                $this->addReport($file, $line, 'EXISTING', 'Bahan resep duplikat pada CSV.');
                continue;
            }

            $seenDetails[$detailKey] = true;

            try {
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

                $existingDetail = DB::table('recipe_details')
                    ->where('recipe_id', $recipeId)
                    ->where('ingredient_id', $ingredient->id)
                    ->exists();

                if ($existingDetail) {
                    $this->summary['recipe_details_existing']++;
                    $this->addReport($file, $line, 'EXISTING', 'Detail resep sudah tersedia.');
                    continue;
                }

                DB::table('recipe_details')->insert([
                    'recipe_id' => $recipeId,
                    'ingredient_id' => $ingredient->id,
                    'quantity' => round($quantity * $unit['factor'], 3),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $this->summary['recipe_details_created']++;
                $this->addReport($file, $line, 'CREATED', 'Detail resep berhasil ditambahkan.');
            } catch (Throwable $e) {
                $this->summary['recipe_rows_skipped']++;
                $this->addReport($file, $line, 'ERROR', $e->getMessage());
            }
        }
    }

    /**
     * Menghitung menu yang belum mempunyai detail resep valid.
     */
    private function checkMenusWithoutRecipe(): void
    {
        $count = DB::table('menus')
            ->leftJoin('recipes', 'menus.id', '=', 'recipes.menu_id')
            ->leftJoin('recipe_details', 'recipes.id', '=', 'recipe_details.recipe_id')
            ->whereNull('recipe_details.id')
            ->count();

        $this->summary['menus_without_valid_recipe'] = $count;
    }

    /**
     * Stok demo harus di-set, bukan ditambahkan.
     * Contoh: 0.3 liter = tepat 300 ml.
     *
     * Marker mencegah stok demo diterapkan ulang ketika
     * command dijalankan kembali.
     */
    private function importDemoStock(): void
    {
        $file = 'Data_Seeder_CSV/seed_stok_demo.csv';

        $markerPath = storage_path('app/cafe-data-import/initial-import.json');

        if (file_exists($markerPath)) {
            $this->summary['demo_stock'] = 'sudah diterapkan sebelumnya';
            return;
        }

        $rows = $this->readCsv($file);

        if (count($rows) === 0) {
            $this->summary['demo_stock'] = 'tidak ada data stok demo';
            return;
        }

        $successCount = 0;
        $allSuccessful = true;

        foreach ($rows as $row) {
            $name = $this->cleanName($row['nama_bahan'] ?? '');
            $quantity = $this->positiveNumber($row['jumlah'] ?? null);
            $unit = $this->unitInfo((string) ($row['satuan'] ?? ''));
            $line = $row['_line'];

            if ($name === '' || $quantity === null || ! $unit) {
                $allSuccessful = false;
                $this->addReport($file, $line, 'SKIP', 'Data stok demo tidak valid.');
                continue;
            }

            $ingredient = DB::table('ingredients')
                ->where('name', $name)
                ->first();

            if (! $ingredient) {
                $allSuccessful = false;
                $this->addReport($file, $line, 'SKIP', "Bahan stok demo tidak ditemukan: {$name}.");
                continue;
            }

            if ($ingredient->base_unit !== $unit['base']) {
                $allSuccessful = false;
                $this->addReport($file, $line, 'SKIP', 'Satuan stok demo tidak sesuai.');
                continue;
            }

            DB::table('ingredients')
                ->where('id', $ingredient->id)
                ->update([
                    'current_stock' => round($quantity * $unit['factor'], 3),
                    'updated_at' => now(),
                ]);

            $successCount++;

            $this->addReport(
                $file,
                $line,
                'UPDATED',
                "Stok {$name} diatur menjadi " .
                round($quantity * $unit['factor'], 3) . " {$unit['base']}."
            );
        }

        if ($successCount > 0 && $allSuccessful) {
            $directory = dirname($markerPath);

            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            file_put_contents($markerPath, json_encode([
                'applied_at' => now()->toDateTimeString(),
            ], JSON_PRETTY_PRINT));

            $this->summary['demo_stock'] = 'berhasil diterapkan';
        } else {
            $this->summary['demo_stock'] = 'belum berhasil sepenuhnya';
        }
    }

    /**
     * Menyimpan laporan baris yang dibuat, dilewati, atau gagal.
     */
    private function writeReport(): void
    {
        $directory = storage_path('app/cafe-import-reports');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = 'cafe-import-' . now()->format('Ymd-His') . '.csv';
        $path = $directory . '/' . $filename;

        $handle = fopen($path, 'w');

        if ($handle === false) {
            throw new RuntimeException('Tidak dapat membuat file laporan import.');
        }

        fputcsv($handle, ['file', 'baris', 'status', 'keterangan'], ',', '"', '');

        foreach ($this->reportRows as $report) {
            fputcsv($handle, [
                $report['file'],
                $report['baris'],
                $report['status'],
                $report['keterangan'],
            ], ',', '"', '');
        }

        fclose($handle);

        $this->summary['report_file'] = $path;
        $this->summary['report_rows'] = count($this->reportRows);
    }
}