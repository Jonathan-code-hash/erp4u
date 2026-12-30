<?php

namespace App\Http\Controllers\Actl;

use App\Http\Controllers\Controller;
use App\Models\TaxRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaxRateController extends Controller
{
    public function TaxRateAll()
    {
        $taxRates = TaxRate::latest()->get();

        return view('backend.taxRate.taxRate_all', compact('taxRates'));
    }

    public function TaxRateAdd()
    {
        return view('backend.taxRate.taxRate_add');
    }

    public function TaxRateStore(Request $request)
    {
        $request->validate([
            'taxRateCode' => 'required|integer|unique:TaxRate',
            'descriptionTaxRate' => 'required|max:100',
            'taxRate' => 'required|numeric|between:0,100',
        ]);
        TaxRate::create([
            'taxRateCode' => $request->taxRateCode,
            'descriptionTaxRate' => $request->descriptionTaxRate,
            'taxRate' => $request->taxRate,
            'created_by' => Auth::id(),
        ]);
        $notification = [
            'message' => 'Taxa de IVA Adicionada Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('taxRate.all')->with($notification);
    }

    public function TaxRateEdit($id)
    {
        $taxRate = TaxRate::findOrFail($id);

        return view('backend.taxRate.taxRate_edit', compact('taxRate'));
    }

    public function TaxRateUpdate(Request $request)
    {
        $request->validate([
            'taxRateCode' => 'required|integer|unique:TaxRate,taxRateCode,'.$request->id,
            'descriptionTaxRate' => 'required|max:100',
            'taxRate' => 'required|numeric|between:0,100',
        ]);
        TaxRate::findOrFail($request->id)->update([
            'taxRateCode' => $request->taxRateCode,
            'descriptionTaxRate' => $request->descriptionTaxRate,
            'taxRate' => $request->taxRate,
            'updated_by' => Auth::id(),
        ]);
        $notification = [
            'message' => 'Taxa de IVA Atualizada Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('taxRate.all')->with($notification);
    }

    public function TaxRateDelete($id)
    {
        TaxRate::findOrFail($id)->delete();
        $notification = [
            'message' => 'Taxa de IVA Eliminada Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('taxRate.all')->with($notification);
    }
}
