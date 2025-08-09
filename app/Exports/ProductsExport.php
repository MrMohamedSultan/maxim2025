<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection
{
    protected $data;
    
    public function __construct($data)
    {
        $this->data = $data;
    }
    
    public function collection()
    {
        return collect($this->data);
    }
    
    public function headings() :array
    {
        return [
            'id',
            'name_ar',
            'name_en',
            'description_ar',
            'description_en',
            'image',
            'category',
            'price',
            'weight'
        ];
    }
}
