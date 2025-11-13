<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;

class JobsImportTemplateExport implements WithHeadings
{
    /**
    * @return array
    */
    public function headings(): array
    {
        // Sesuaikan dengan urutan di JobsImport (Langkah 7)
        return [
            'title',
            'description',
            'location',
            'company',
            'salary',
        ];
    }
}