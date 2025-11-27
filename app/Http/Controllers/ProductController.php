<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

use Illuminate\View\View; //(untuk yang error)

use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function index()
    {
        //contoh coding untuk get atau cara ambil data(10 data)
        $products = Product::latest()->paginate(10);

        //ini coding akses ke view dengan membawa data
        return view('tampilan.index', compact('products'));
    }
 
    public function create()
    {
        return view('tampilan.tambahproduk'); //coding tanpa membawa data
    }

    public function store(Request $request): RedirectResponse
    {
        //coding untuk membuat validasi
        $request->validate([ //ini untuk menjalankan fungsi validasi 
            'txtnama' => 'required', //format masing2 textfield
            'txtdeskripsi' => 'required|min:5',
            'txtharga' => 'required|numeric',
            'txtstok' => 'required|numeric'
        ]);
            //coding oper data ke model lalu di simpan ke database
        Product::create([ //memanggil model product lalu menjalankan query simpan
            'title' => $request->txtnama, //format untuk simpan
            'description' => $request->txtdeskripsi,
            'price' => $request->txtharga,
            'stock' => $request->txtstok,
        ]);
        return redirect()->route('products.index');
    }
    public function edit(string $id):View
    {
        $products = Product::findOrFail($id);
        return view('tampilan.editproduk', compact('products'));
    }
    public function update(Request $request, $id):RedirectResponse
    {
        //coding untuk membuat validasi
        $request->validate([ //ini untuk menjalankan fungsi validasi 
            'txtnama' => 'required', //format masing2 textfield
            'txtdeskripsi' => 'required|min:5',
            'txtharga' => 'required|numeric',
            'txtstok' => 'required|numeric'
        ]);

        $products =Product::findOrFail($id);

        $products->update([ //memanggil model product lalu menjalankan query update
            'title' => $request->txtnama, //format untuk simpan
            'description' => $request->txtdeskripsi,
            'price' => $request->txtharga,
            'stock' => $request->txtstok,
        ]);
        return redirect()->route('products.index');
    }
    

public function destroy(string $id): RedirectResponse
    {
        $products = Product::findOrFail($id);
        $products->delete();
        return redirect()->route('products.index');
    }

}