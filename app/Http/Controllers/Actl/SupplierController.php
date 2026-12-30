<?php

namespace App\Http\Controllers\Actl;

use App\Http\Controllers\Controller;
use App\Models\PostalCode;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    public function SupplierAll()
    {
        $suppliers = Supplier::with('postalCodeLink')->latest()->get();

        return view('backend.supplier.supplier_all', compact('suppliers'));
    }

    public function SupplierAdd()
    {
        $postalCodes = PostalCode::orderBy('postalCode')->get();

        return view('backend.supplier.supplier_add', compact('postalCodes'));
    }

    public function SupplierStore(Request $request)
    {
        $request->validate([
            'code' => ['required', 'integer', 'unique:Supplier,code'],
            'name' => ['required', 'max:100'],
            'address1' => ['required', 'max:100'],
            'address2' => ['nullable', 'max:100'],
            'town' => ['required', 'max:60'],
            'postalCode' => ['required', 'max:8', 'exists:PostalCode,postalCode'],
            'nif' => ['required', 'max:20'],
        ]);
        Supplier::create([
            'code' => $request->code,
            'name' => $request->name,
            'address1' => $request->address1,
            'address2' => $request->address2,
            'town' => $request->town,
            'postalCode' => $request->postalCode,
            'nif' => $request->nif,
            'created_by' => Auth::id(),
        ]);
        $notification = [
            'message' => 'Fornecedor Adicionado Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('supplier.all')->with($notification);
    }

    public function SupplierEdit($id)
    {
        $supplier = Supplier::findOrFail($id);
        $postalCodes = PostalCode::orderBy('postalCode')->get();

        return view('backend.supplier.supplier_edit', compact('supplier', 'postalCodes'));
    }

    public function SupplierUpdate(Request $request)
    {
        $request->validate([
            'code' => ['required', 'integer', 'unique:Supplier,code,'.$request->id],
            'name' => ['required', 'max:100'],
            'address1' => ['required', 'max:100'],
            'address2' => ['nullable', 'max:100'],
            'town' => ['required', 'max:60'],
            'postalCode' => ['required', 'max:8', 'exists:PostalCode,postalCode'],
            'nif' => ['required', 'max:20'],
        ]);
        Supplier::findOrFail($request->id)->update([
            'code' => $request->code,
            'name' => $request->name,
            'address1' => $request->address1,
            'address2' => $request->address2,
            'town' => $request->town,
            'postalCode' => $request->postalCode,
            'nif' => $request->nif,
            'updated_by' => Auth::id(),
        ]);
        $notification = [
            'message' => 'Fornecedor Atualizado Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('supplier.all')->with($notification);
    }

    public function SupplierDelete($id)
    {
        Supplier::findOrFail($id)->delete();
        $notification = [
            'message' => 'Fornecedor Eliminado Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('supplier.all')->with($notification);
    }
}
