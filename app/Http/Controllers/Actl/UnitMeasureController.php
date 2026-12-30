<?php

namespace App\Http\Controllers\Actl;

use App\Http\Controllers\Controller;
use App\Models\UnitMeasure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnitMeasureController extends Controller
{
    public function UnitMeasureAll()
    {
        $unitMeasures = UnitMeasure::latest()->get();

        return view('backend.unitMeasure.unitMeasure_all', compact('unitMeasures'));
    }

    public function UnitMeasureAdd()
    {
        return view('backend.unitMeasure.unitMeasure_add');
    }

    public function UnitMeasureStore(Request $request)
    {
        $request->validate([
            'unit' => ['required', 'max:25', 'unique:UnitMeasure,unit'],
        ]);
        UnitMeasure::create([
            'unit' => $request->unit,
            'created_by' => Auth::id(),
        ]);
        $notification = [
            'message' => 'Unidade Adicionada Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('unitMeasure.all')->with($notification);
    }

    public function UnitMeasureEdit($id)
    {
        $unitMeasure = UnitMeasure::findOrFail($id);

        return view('backend.unitMeasure.unitMeasure_edit', compact('unitMeasure'));
    }

    public function UnitMeasureUpdate(Request $request)
    {
        $request->validate([
            'unit' => ['required', 'max:25', 'unique:UnitMeasure,unit,'.$request->id],
        ]);
        UnitMeasure::findOrFail($request->id)->update([
            'unit' => $request->unit,
            'updated_by' => Auth::id(),
        ]);
        $notification = [
            'message' => 'Unidade Atualizada Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('unitMeasure.all')->with($notification);
    }

    public function UnitMeasureDelete($id)
    {
        UnitMeasure::findOrFail($id)->delete();
        $notification = [
            'message' => 'Unidade Eliminada Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('unitMeasure.all')->with($notification);
    }
}
