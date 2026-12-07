<?php

namespace App\Imports;

use App\Models\Mapel;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class MapelImport implements SkipsOnError, SkipsOnFailure, ToModel, WithChunkReading, WithHeadingRow, WithValidation
{
    use SkipsErrors, SkipsFailures;

    public int $importedCount = 0;

    public function model(array $row)
    {
        Mapel::updateOrCreate(
            ['kode_mapel' => trim((string) $row['kode_mapel'])],
            ['nama_mapel' => trim((string) $row['nama_mapel'])]
        );

        $this->importedCount++;

        return null;
    }

    public function rules(): array
    {
        return [
            'kode_mapel' => 'required|string|max:50',
            'nama_mapel' => 'required|string|max:255',
        ];
    }

    public function chunkSize(): int
    {
        return 250;
    }
}
