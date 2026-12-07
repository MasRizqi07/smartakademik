<?php

namespace App\Imports;

use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class KelasImport implements SkipsOnError, SkipsOnFailure, ToModel, WithChunkReading, WithHeadingRow, WithValidation
{
    use SkipsErrors, SkipsFailures;

    public int $importedCount = 0;

    public function model(array $row)
    {
        Kelas::updateOrCreate(
            ['nama_kelas' => trim((string) $row['nama_kelas'])],
            ['tingkat' => trim((string) $row['tingkat'])]
        );

        $this->importedCount++;

        return null;
    }

    public function rules(): array
    {
        return [
            'nama_kelas' => 'required|string|max:50',
            'tingkat' => 'required|string|in:X,XI,XII',
        ];
    }

    public function chunkSize(): int
    {
        return 250;
    }
}
