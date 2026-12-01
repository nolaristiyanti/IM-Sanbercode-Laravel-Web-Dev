<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            'auth',
            new Middleware('admin', except: ['index', 'show']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::get();

        return view('product.index', ["products" => $products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::get();

        return view('product.create', ["categories" => $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => ["required", "max:255", "min:3"],
            "image" => ["required", "mimes:png,jpg,jpeg", "max:2048"],
            "description" => ["required"],
            "price" => ["required"],
            "stock" => ["required"],
            "category_id" => ["required"],
        ]);

        $imageName = time(). '.' . $request->image->extension();
        $request->image->move(public_path('image'), $imageName);

        $product =  new Product;
        $product->name = $request->input("name");
        $product->image = $imageName;
        $product->description = $request->input("description");
        $product->price = $request->input("price");
        $product->stock = $request->input("stock");     
        $product->category_id = $request->input("category_id");
        $product->save();
        
        return redirect("/product")->with("success", "Berhasil tambah data product!");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::find($id);

        return view('product.show', ["product" => $product]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::find($id);
        $categories = Category::get();

        return view('product.edit', ["product" => $product, "categories" => $categories]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "name" => ["required", "max:255", "min:3"],
            "image" => ["required", "mimes:png,jpg,jpeg", "max:2048"],
            "description" => ["required"],
            "price" => ["required"],
            "stock" => ["required"],
            "category_id" => ["required"],
        ]);

        $product = Product::find($id);

        if($request->hasFile("image")) {
            if($product->image) {
                if(File::exists(public_path("image/" . $product->image))) {
                    File::delete(public_path("image/" . $product->image));
                }

                $imageName = time(). '.' . $request->image->extension();
                $request->image->move(public_path('image'), $imageName);

                $product->image = $imageName;
            }
        }

        $product->name = $request->input("name");
        $product->description = $request->input("description");
        $product->price = $request->input("price");
        $product->stock = $request->input("stock");     
        $product->category_id = $request->input("category_id");
        $product->save();
        
        return redirect("/product")->with("success", "Berhasil update data product!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);

        if($product->image) {
            if(File::exists(public_path("image/" . $product->image))) {
                File::delete(public_path("image/" . $product->image));
            }
        }

        $product->delete();

        return redirect("/product")->with("success", "Berhasil delete product!");;
    }
}
