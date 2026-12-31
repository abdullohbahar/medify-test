<?php

namespace App\Exports;

use App\Models\MasterItem;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class MasterItemsExport implements FromView
{
    public function view(): View
    {
        $masterItems = MasterItem::with('ItemCategory')->get();

        $data = [
            'masterItems' => $masterItems
        ];

        return view('master_items.index.excel', $data);
    }
}
