<?php

namespace App\Http\Controllers\Actl;

use App\Http\Controllers\Controller;
use App\Models\Family;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FamilyController extends Controller
{
    public function FamilyAll(): View
    {
        $families = Family::latest()->get();

        return view('backend.family.family_all', compact('families'));
    }

    public function FamilyAdd(): View
    {
        return view('backend.family.family_add');
    }

    public function FamilyStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'family' => ['required', 'string', 'max:25', 'unique:Family,family'],
        ]);

        Family::create([
            'family' => $validated['family'],
            'created_by' => Auth::id(),
        ]);

        $notification = [
            'message' => 'Família Adicionada Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('family.all')->with($notification);
    }

    public function FamilyEdit(string $id): View
    {
        $family = Family::findOrFail($id);

        return view('backend.family.family_edit', compact('family'));
    }

    public function FamilyUpdate(Request $request): RedirectResponse
    {
        $validatedId = $request->validate([
            'id' => ['required', 'integer', 'exists:Family,id'],
        ]);

        $family = Family::findOrFail($validatedId['id']);

        $validated = $request->validate([
            'family' => [
                'required',
                'string',
                'max:25',
                Rule::unique('Family', 'family')->ignore($family),
            ],
        ]);

        $family->update([
            'family' => $validated['family'],
            'updated_by' => Auth::id(),
        ]);

        $notification = [
            'message' => 'Família Atualizada Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('family.all')->with($notification);
    }

    public function FamilyDelete(string $id): RedirectResponse
    {
        Family::findOrFail($id)->delete();

        $notification = [
            'message' => 'Família Eliminada Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('family.all')->with($notification);
    }
}
