<?php

namespace App\Imports;

use App\Models\Course;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithSkipDuplicates;
use Maatwebsite\Excel\Concerns\WithStartRow;

class CoursesByProgramIdImport implements ToModel, WithStartRow, WithSkipDuplicates
{
    protected $program_id;

    public function __construct($program_id)
    {
        $this->program_id = $program_id;
    }

    /**
     * @param array $row
     *
     * @return Course|null
     */
    public function model(array $row)
    {
        if (!isset($row[0])) {
            return null;
        }
        return new Course([
            'program_id' => $this->program_id,
            'code' => (string) $row[0],
            'name' => (string)$row[1],
            'credits' => (int)$row[2],
            'total_hours' => (int)$row[3],
            'semester' => (int)$row[4],
        ]);
    }

    public function startRow(): int
    {
        return 2;
    }
}

