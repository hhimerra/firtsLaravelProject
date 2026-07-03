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
        return 2;
    }
    public function model(array $row): mixed
    {
        if(!CompanyAddress::query()->where('address', $row['adres_ozhf'])->exists()) {
            $this->addedCount++;
        return new CompanyAddress([
            'address' => $row['adres_ozhf'],
        ]);
        }
        else{
            $this->skippedCount++;
            return null;
        }
    }
}

