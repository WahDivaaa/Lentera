<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\category;
use Illuminate\Http\Request;

class categoryController extends Controller
{
    public function showCategory($id)
    {
        $carts = Cart::all();
        $category = Category::with('products')->find($id);

        return view('categoryDetail', compact('category', 'carts'));
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.category', compact('categories'));
    }


    public function create()
    {
        return view('admin.createcategory');
    }

    public function store(Request $request)
    {
        category::create([
            'category' => $request->category,
        ]);

        return redirect()->route('adminpage.category.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        $data = $category;
        return view('index', compact('data'));
    }



    public function edit(category $category)
    {
        $data = $category;
        return view('admin.editcategory', compact('data'));
    }

    public function update(Request $request, category $category)
    {
        category::where('id', $category->id)->update([
            'category' => $request->category,
        ]);

        return redirect()->route('adminpage.category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category)
    {
        //
        category::where('id', $category->id)->delete();

        return redirect()->route('adminpage.category.index');
    }
}
