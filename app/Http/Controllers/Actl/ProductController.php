<?php

namespace App\Http\Controllers\Actl;

use App\Http\Controllers\Controller;
use App\Models\Family;
use App\Models\Product;
use App\Models\TaxRate;
use App\Models\UnitMeasure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ProductController extends Controller
{
    public function ProductAll()
    {
        $products = Product::with('codeRateLink')->latest()->get();

        return view('backend.product.product_all', compact('products'));
    }

    public function ProductAdd()
    {
        $families = Family::orderBy('family')->get();
        $units = UnitMeasure::orderBy('unit')->get();
        $taxRates = TaxRate::orderBy('taxRateCode')->get();

        return view('backend.product.product_add', compact('families', 'units', 'taxRates'));
    }

    public function ProductStore(Request $request)
    {
        $request->validate([
            'code' => 'required|max:21|unique:Product,code',
            'description' => 'required',
            'product_family' => 'required',
            'product_unit' => 'required',
            'taxRateCode_Product' => 'required',
            'quantity' => 'nullable|numeric|min:0',
            'salePrice' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $save_url = 'upload/no_image.jpg';
        try {
            if ($request->hasFile('image')) {
                $imageFile = $request->file('image');
                $transformName = hexdec(uniqid()).'.'.$imageFile->getClientOriginalExtension();
                $destinationPath = public_path('upload/product');
                if (! file_exists($destinationPath)) {
                    mkdir($destinationPath, 0777, true);
                }
                $manager = new ImageManager(new Driver);
                $image = $manager->decode($imageFile->getPathname());
                $image->resize(200, 200);
                $image->save($destinationPath.'/'.$transformName);
                $save_url = 'upload/product/'.$transformName;
            }
            Product::create([
                'code' => $request->code,
                'description' => $request->description,
                'family' => $request->product_family,
                'unit' => $request->product_unit,
                'taxRateCode' => $request->taxRateCode_Product,
                'quantity' => $request->quantity ?? 0,
                'salePrice' => $request->salePrice ?? 0,
                'image' => $save_url,
                'created_by' => Auth::id(),
            ]);
            $notification = [
                'message' => 'Artigo Adicionado Corretamente.',
                'alert-type' => 'success',
            ];

            return redirect()->route('product.all')->with($notification);
        } catch (\Exception $e) {
            if ($save_url !== 'upload/no_image.jpg' && file_exists(public_path($save_url))) {
                unlink(public_path($save_url));
            }
            report($e);

            return back()->withInput()->with([
                'message' => 'Não foi possível gravar o artigo.',
                'alert-type' => 'error',
            ]);
        }
    }

    public function ProductEdit($id)
    {
        $product = Product::findOrFail($id);
        $families = Family::orderBy('family')->get();
        $units = UnitMeasure::orderBy('unit')->get();
        $taxRates = TaxRate::orderBy('taxRateCode')->get();

        return view('backend.product.product_edit',
            compact('product', 'families', 'units', 'taxRates'));
    }

    public function ProductUpdate(Request $request)
    {
        $request->validate([
            'description' => 'required',
            'product_family' => 'required',
            'product_unit' => 'required',
            'taxRateCode_Product' => 'required',
            'quantity' => 'nullable|numeric|min:0',
            'salePrice' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'image.image' => 'O ficheiro tem de ser uma imagem.',
            'image.mimes' => 'A imagem tem de ser jpg, jpeg, png ou webp.',
            'image.max' => 'A imagem não pode ultrapassar 2 MB.',
        ]);
        $product = Product::findOrFail($request->id);
        $oldImage = $product->image;
        $newImagePath = $oldImage;
        if ($request->remove_image == '1') {
            if (! empty($oldImage) && $oldImage !== 'upload/no_image.jpg'
&& file_exists(public_path($oldImage))) {
                unlink(public_path($oldImage));
            }
            $newImagePath = 'upload/no_image.jpg';
        }
        if ($request->hasFile('image')) {
            if (! empty($oldImage) && $oldImage !== 'upload/no_image.jpg'
            && file_exists(public_path($oldImage))) {
                unlink(public_path($oldImage));
            }
            $file = $request->file('image');
            $filename = hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('upload/product/'), $filename);
            $newImagePath = 'upload/product/'.$filename;
        }
        $product->update([
            'description' => $request->description,
            'family' => $request->product_family,
            'unit' => $request->product_unit,
            'taxRateCode' => $request->taxRateCode_Product,
            'quantity' => $request->quantity ?? 0,
            'salePrice' => $request->salePrice ?? 0,
            'image' => $newImagePath,
            'updated_by' => Auth::id(),
        ]);
        $notification = [
            'message' => 'Artigo Atualizado Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('product.all')->with($notification);
    }

    public function ProductDelete($id)
    {
        $product = Product::findOrFail($id);
        if (! empty($product->image) && $product->image !== 'upload/no_image.jpg'
        && File::exists(public_path($product->image))) {
            File::delete(public_path($product->image));
        }
        $product->delete();
        $notification = [
            'message' => 'Artigo Eliminado Corretamente.',
            'alert-type' => 'success',
        ];

        return redirect()->route('product.all')->with($notification);
    }
    // os outros métodos entram aqui, nos slides seguintes
}
