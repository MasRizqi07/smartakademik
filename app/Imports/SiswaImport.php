<?php

namespace App\Imports;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class SiswaImport implements SkipsOnError, SkipsOnFailure, ToModel, WithChunkReading, WithHeadingRow, WithValidation
{
    use SkipsErrors, SkipsFailures;

    public int $importedCount = 0;

    public function model(array $row)
    {
        $nisn = trim((string) $row['nisn']);
        $nama = trim((string) $row['nama']);
        $kelas = Kelas::where('tingkat', trim((string) $row['tingkat']))
            ->where('nama_kelas', trim((string) $row['nama_kelas']))
            ->first();

        if (! $kelas) {
            return null;
        }

        $existingSiswa = Siswa::where('nisn', $nisn)->first();
        $user = $existingSiswa?->user_id ? User::find($existingSiswa->user_id) : null;

        if (! $user) {
            $email = $nisn.'@siswa.smartakademik.local';
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $nama,
                    'password' => Hash::make($nisn),
                    'must_change_password' => true,
                ]
            );
        } else {
            $user->update(['name' => $nama]);
        }

        if (! $user->hasRole('siswa')) {
            $user->assignRole('siswa');
        }

        Siswa::updateOrCreate(
            ['nisn' => $nisn],
            [
                'nama' => $nama,
                'kelas_id' => $kelas->id,
                'user_id' => $user->id,
            ]
        );

        $this->importedCount++;

        return null;
    }

    public function rules(): array
    {
        return [
            'nisn' => 'required',
            'nama' => 'required|string|max:255',
            'tingkat' => 'required|string',
            'nama_kelas' => 'required|string|exists:kelas,nama_kelas',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            foreach ($validator->getData() as $rowNum => $row) {
                $tingkat = trim((string) ($row['tingkat'] ?? ''));
                $namaKelas = trim((string) ($row['nama_kelas'] ?? ''));

                if ($tingkat === '' || $namaKelas === '') {
                    continue;
                }

                if (Kelas::where('tingkat', $tingkat)->where('nama_kelas', $namaKelas)->doesntExist()) {
                    $validator->errors()->add("{$rowNum}.nama_kelas", "Kelas {$namaKelas} pada tingkat {$tingkat} tidak ditemukan.");
                }
            }
        });
    }

    public function chunkSize(): int
    {
        return 250;
    }
}
