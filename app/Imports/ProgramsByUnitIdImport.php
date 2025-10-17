<?php

namespace App\Imports;

use App\Enums\Program\ProgramType;
use App\Models\Program;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithSkipDuplicates;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ProgramsByUnitIdImport implements ToModel, WithStartRow, WithSkipDuplicates
{
    protected $unit_id;

    public function __construct($unit_id)
    {
        $this->unit_id = $unit_id;
    }

    /**
     * @param array $row
     *
     * @return Program|null
     */
    public function model(array $row)
    {
        if (!isset($row[0])) {
            return null;
        }
        return new Program([
            'unit_id' => $this->unit_id,
            'code' => (string) $row[0],
            'plan_year' => (string) $row[1],
            'name' => $row[2],
            'type' => $row[3],
            'grade_name' => $row[4],
            'grade_type' => $row[5],
        ]);
    }

    public function startRow(): int
    {
        return 2;
    }
}

