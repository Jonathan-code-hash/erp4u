<?php

namespace App\Http\Controllers\Actl;

use App\Http\Controllers\Controller;
use App\Models\PostalCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostalCodeController extends Controller
{
    public function PostalCodeAll()
    {
        $postalCodes = PostalCode::latest()->get();

        return view('backend.postalCode.postalCode_all', compact('postalCodes'));
    }

    public function PostalCodeAdd()
    {
        return view('backend.postalCode.postalCode_add');
    }

    public function PostalCodeStore(Request $request)
    {
        $request->validate([
            'postalCode' => ['required', 'max:8', 'regex:/^\d{4}-\d{3}$/', 'unique:PostalCode,postalCode'],
            'location' => ['required', 'max:60'],
        ]);
        PostalCode::create([
            'postalCode' => $request->postalCode,
            'location' => $request->location,
            'created_by' => Auth::id(),
        ]);
        $notification = [
            'message' => 'CP Adicionado Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('postalCode.all')->with($notification);
    }

    public function PostalCodeEdit($id)
    {
        $postalCode = PostalCode::findOrFail($id);

        return view('backend.postalCode.postalCode_edit', compact('postalCode'));
    }

    public function PostalCodeUpdate(Request $request)
    {
        $request->validate([
            'postalCode' => ['required', 'max:8', 'regex:/^\d{4}-\d{3}$/',
                'unique:PostalCode,postalCode,'.$request->id],
            'location' => ['required', 'max:60'],
        ]);
        PostalCode::findOrFail($request->id)->update([
            'postalCode' => $request->postalCode,
            'location' => $request->location,
            'updated_by' => Auth::id(),
        ]);
        $notification = [
            'message' => 'CP Atualizado Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('postalCode.all')->with($notification);
    }

    public function PostalCodeDelete($id)
    {
        PostalCode::findOrFail($id)->delete();
        $notification = [
            'message' => 'CP Eliminado Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('postalCode.all')->with($notification);
    }
}
