<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Spatie\Permission\Models\Permission;

class PermissionExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Permission::select('id', 'name', 'group_name', 'guard_name')->get();
    }

    public function headings(): array
    {
        return [
            'ID',          // Coloana 1
            'Permission Name', // Coloana 2
            'Permission Group', // Coloana 3
            'Guard Name',  // Coloana 4
        ];
    }
}
