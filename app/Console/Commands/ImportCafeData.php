<?php

namespace App\Console\Commands;

use App\Services\CafeDataImportService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Throwable;

#[Signature('cafe:import-data')]
#[Description('Import data awal kafe dari file CSV')]
class ImportCafeData extends Command
{
    public function handle(CafeDataImportService $importer): int
    {
        try {
            $this->info('Memulai proses import data kafe...');

            $result = $importer->import();

            $this->newLine();
            $this->info('Proses import selesai.');

            if (is_array($result)) {
                $this->table(
                    ['Informasi', 'Hasil'],
                    collect($result)->map(fn ($value, $key) => [
                        $key,
                        is_scalar($value)
                            ? (string) $value
                            : json_encode($value, JSON_UNESCAPED_UNICODE),
                    ])->values()->all()
                );
            }

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->newLine();
            $this->error('Import gagal: ' . $e->getMessage());

            report($e);

            return self::FAILURE;
        }
    }
}