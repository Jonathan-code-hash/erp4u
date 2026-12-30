<?php

namespace App\Http\Controllers\Actl;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\PostalCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function ClientAll()
    {
        $clients = Client::with('postalCodeLink')->latest()->get();

        return view('backend.client.client_all', compact('clients'));
    }

    public function ClientAdd()
    {
        $postalCodes = PostalCode::orderBy('postalCode')->get();

        return view('backend.client.client_add', compact('postalCodes'));
    }

    public function ClientStore(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'integer', 'unique:Client,code'],
            'name' => ['required', 'string', 'max:100'],
            'address1' => ['required', 'string', 'max:100'],
            'address2' => ['nullable', 'string', 'max:100'],
            'town' => ['required', 'string', 'max:60'],
            'postalCode' => ['required', 'string', 'max:8', 'exists:PostalCode,postalCode'],
            'nif' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        Client::create($validated + ['created_by' => Auth::id()]);

        return redirect()->route('client.all')->with([
            'message' => 'Cliente adicionado corretamente.',
            'alert-type' => 'success',
        ]);
    }

    public function ClientEdit($id)
    {
        $client = Client::findOrFail($id);
        $postalCodes = PostalCode::orderBy('postalCode')->get();

        return view('backend.client.client_edit', compact('client', 'postalCodes'));
    }

    public function ClientUpdate(Request $request)
    {
        $client = Client::findOrFail($request->id);
        $validated = $request->validate([
            'code' => [
                'required',
                'integer',
                Rule::unique(Client::class, 'code')->ignore($client->id),
            ],
            'name' => ['required', 'string', 'max:100'],
            'address1' => ['required', 'string', 'max:100'],
            'address2' => ['nullable', 'string', 'max:100'],
            'town' => ['required', 'string', 'max:60'],
            'postalCode' => ['required', 'string', 'max:8', 'exists:PostalCode,postalCode'],
            'nif' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $client->update($validated + ['updated_by' => Auth::id()]);

        return redirect()->route('client.all')->with([
            'message' => 'Cliente atualizado corretamente.',
            'alert-type' => 'success',
        ]);
    }

    public function ClientDelete($id)
    {
        Client::findOrFail($id)->delete();

        return redirect()->route('client.all')->with([
            'message' => 'Cliente eliminado.',
            'alert-type' => 'success',
        ]);
    }
}
