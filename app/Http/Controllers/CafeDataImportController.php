<?php

namespace App\Http\Controllers;

use App\Services\CafeDataImportService;
use Illuminate\Http\Request;
use Throwable;

class CafeDataImportController extends Controller
{
    /** Menampilkan halaman unggah tiga file data awal. */
    public function index()
    {
        return view('data-import.index');
    }

    /** Memvalidasi file CSV lalu menyerahkannya ke service impor. */
    public function store(
        Request $request,
        CafeDataImportService $importer
    ) {
        $validated = $request->validate([
            'bahan_csv' => [
                'required',
                'file',
                'mimes:csv,txt',
                'max:10240',
            ],
            'menu_csv' => [
                'required',
                'file',
                'mimes:csv,txt',
                'max:10240',
            ],
            'resep_csv' => [
                'required',
                'file',
                'mimes:csv,txt',
                'max:10240',
            ],
        ], [
            'bahan_csv.required' => 'File bahan.csv wajib diunggah.',
            'menu_csv.required' => 'File menu.csv wajib diunggah.',
            'resep_csv.required' => 'File resep.csv wajib diunggah.',
            '*.mimes' => 'File harus menggunakan format CSV.',
            '*.max' => 'Ukuran setiap file maksimal 10 MB.',
        ]);

        try {
            $result = $importer->import(
                $validated['bahan_csv'],
                $validated['menu_csv'],
                $validated['resep_csv']
            );

            return redirect()
                ->route('data-import.index')
                ->with('import_result', $result)
                ->with('success', 'Proses impor CSV berhasil dijalankan.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'import' => 'Impor gagal. Periksa format dan isi ketiga file CSV, lalu coba kembali.',
            ]);
        }
    }

    /** Mengunduh laporan baris CSV yang dilewati saat impor. */
    public function downloadReport(string $filename)
    {
        abort_unless(
            preg_match('/\Acafe-import-[0-9]{8}-[0-9]{6}-[0-9]{6}\.csv\z/', $filename) === 1,
            404
        );

        $path = storage_path('app/cafe-import-reports/' . $filename);

        abort_unless(is_file($path), 404);

        return response()->download(
            $path,
            $filename,
            ['Content-Type' => 'text/csv; charset=UTF-8']
        );
    }
}
