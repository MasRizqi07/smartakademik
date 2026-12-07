<?php

namespace App\Imports;

use App\Models\Guru;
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

class GuruImport implements SkipsOnError, SkipsOnFailure, ToModel, WithChunkReading, WithHeadingRow, WithValidation
{
    use SkipsErrors, SkipsFailures;

    public int $importedCount = 0;

    public function model(array $row)
    {
        $nip = trim((string) $row['nip_nuptk']);
        $nama = trim((string) $row['nama']);
        $email = trim((string) $row['email']);

        $existingGuru = Guru::where('nip_nuptk', $nip)->first();
        $user = $existingGuru?->user_id ? User::find($existingGuru->user_id) : null;

        if (! $user) {
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $nama,
                    'password' => Hash::make($nip),
                    'must_change_password' => true,
                ]
            );
        } else {
            $user->update([
                'name' => $nama,
                'email' => $email,
            ]);
        }

        if (! $user->hasRole('guru')) {
            $user->assignRole('guru');
        }

        Guru::updateOrCreate(
            ['nip_nuptk' => $nip],
            [
                'user_id' => $user->id,
                'nama' => $nama,
            ]
        );

        $this->importedCount++;

        return null;
    }

    public function rules(): array
    {
        return [
            'nip_nuptk' => 'required',
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            foreach ($validator->getData() as $rowNum => $row) {
                $nip = trim((string) ($row['nip_nuptk'] ?? ''));
                $email = trim((string) ($row['email'] ?? ''));

                if ($nip === '' || $email === '') {
                    continue;
                }

                $existingGuru = Guru::where('nip_nuptk', $nip)->first();
                $existingUser = User::where('email', $email)->first();

                if ($existingUser && (! $existingGuru || $existingGuru->user_id !== $existingUser->id)) {
                    $validator->errors()->add("{$rowNum}.email", "Email {$email} sudah digunakan oleh pengguna lain.");
                }
            }
        });
    }

    public function chunkSize(): int
    {
        return 250;
    }
}
