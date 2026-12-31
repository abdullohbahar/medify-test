<?php

namespace App\Http\Controllers;

use App\Models\ItemCategory;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ItemCategoriesController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = ItemCategory::select('kode', 'nama')
                ->when($request->kode, function ($query) use ($request) {
                    $query->where('kode', $request->kode);
                })
                ->when($request->nama, function ($query) use ($request) {
                    $query->where('nama', $request->nama);
                })
                ->orderBy('id')
                ->get();

            return json_encode([
                'status' => 200,
                'data' => $data
            ]);
        }

        return view('item-category.index');
    }

    public function form($id = null)
    {
        if ($id) {
            $itemCategory = ItemCategory::where('id', $id)->firstorfail();
        } else {
            $itemCategory = new ItemCategory();
        }

        $data = [
            'itemCategory' => $itemCategory,
            'id' => $id,
        ];

        return view('item-category.form', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = ItemCategory::where('kode', $kode)
            ->with('masterItems')
            ->first();


        return view('item-category.single.index', $data);
    }

    public function save(Request $request, $id = null)
    {
        if ($id) {
            $itemCategory = ItemCategory::find($id);
        } else {
            $itemCategory = new ItemCategory();
            $kode = ItemCategory::withTrashed()->count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            $itemCategory->kode = $kode;
        }

        $itemCategory->nama = $request->nama;
        $itemCategory->save();

        return redirect()->route("item-category.index");
    }

    public function delete($id)
    {
        ItemCategory::find($id)->delete();
        return redirect()->route('item-category.index');
    }

    public function exportPdf($id)
    {
        $itemCategory = ItemCategory::where('id', $id)
            ->with('masterItems')
            ->first();

        $data = [
            'data' => $itemCategory
        ];

        $pdf = Pdf::loadView('item-category.single.pdf', $data);
        return $pdf->download($itemCategory->nama . '.pdf');
    }
}
