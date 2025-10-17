<?php

namespace App\Imports;

use App\Models\Unit;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithSkipDuplicates;

class UnitsImport implements ToModel, WithSkipDuplicates
{
    /**
     * @param array $row
     *
     * @return Unit|null
     */
    public function model(array $row)
    {
        if (!isset($row[1])) {
            return null;
        }
        return new Unit([
           'name' => $row[1],
        ]);
    }


    public function startRow(): int
    {
        return 2;
    }
}

