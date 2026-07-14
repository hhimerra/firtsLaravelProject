<?php

namespace App\Imports;

use App\Models\CompanyAddress;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AddressesImport implements ToModel, WithHeadingRow
{
    public int $addedCount = 0;
    public int $skippedCount = 0;
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function headingRow(): int
    {
        return 1;
    }
    public function model(array $row): mixed
    {
        $address = $row['adres'] ?? $row['адрес'] ?? $row['Адрес'] ?? null;
        if(!$address || !$address = trim($address)) {
            return null;
        }
        if(!CompanyAddress::query()->where('address', $address)->exists()) {
            $this->addedCount++;
        return new CompanyAddress([
            'address' => $address,
        ]);
        }
        else{
            $this->skippedCount++;
            return null;
        }
    }
}

