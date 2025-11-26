<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\View;
use Spatie\Browsershot\Browsershot;
use App\Models\Supplier;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Mulai query builder
        $query = Product::with('supplier');

        // Cek apakah ada parameter 'search' di request
        if ($request->has('search') && $request->search != '') {
            // Melakukan pencarian berdasarkan nama produk atau informasi
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', '%' . $search . '%');
            });
        }

        // Sorting
        $sortColumn = $request->get('sort', null); // default tidak ada sorting
        $sortDirection = $request->get('direction', 'asc'); // default ascending

        // Validasi kolom yang bisa di-sort
        $allowedColumns = ['product_name', 'unit', 'type', 'information', 'qty', 'producer', 'supplier'];

        if ($sortColumn && in_array($sortColumn, $allowedColumns)) {
            if ($sortColumn === 'supplier') {
                // Sorting berdasarkan nama supplier (relasi)
                $query->join('supplier', 'product.supplier_id', '=', 'supplier.id')
                    ->orderBy('supplier.supplier_name', $sortDirection)
                    ->select('product.*'); 
            } else {
                $query->orderBy($sortColumn, $sortDirection);
            }
        }

        // Jika tidak ada parameter 'search', langsung ambil produk dengan paginasi
        $data = $query->paginate(10);
        // return $data;

        return view("master-data.product-master.index-product", compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $supplier = Supplier::all();
        return view("master-data.product-master.create-product", compact('supplier'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validasi_data = $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|in:kg,ltr,pcs,box',
            'type' => 'required|string|max:50',
            'information' => 'nullable|string',
            'qty' => 'required|integer|min:1',
            'producer' => 'required|string|max:255',
            'supplier_id' => 'required|exists:supplier,id',
        ], [
            // Custom error messages dalam Bahasa Indonesia
            'product_name.required' => 'Nama produk wajib diisi.',
            'product_name.max' => 'Nama produk maksimal 255 karakter.',
            'unit.required' => 'Unit wajib dipilih.',
            'unit.in' => 'Unit yang dipilih tidak valid.',
            'type.required' => 'Tipe produk wajib diisi.',
            'type.max' => 'Tipe produk maksimal 50 karakter.',
            'qty.required' => 'Jumlah wajib diisi.',
            'qty.integer' => 'Jumlah harus berupa angka.',
            'qty.min' => 'Jumlah minimal 1.',
            'producer.required' => 'Producer wajib diisi.',
            'producer.max' => 'Producer maksimal 255 karakter.',
        ]);

        try {
            Product::create($validasi_data);
            return redirect()->back()->with('success', 'Produk berhasil ditambahkan!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Gagal menambahkan produk. Silakan coba lagi.'])
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::with('supplier')->findOrFail($id);
    return view('master-data.product-master.detail-product', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $supplier = Supplier::all();
        $product = Product::findOrFail($id);
        return view('master-data.product-master.edit-product', compact('product', 'supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'type' => 'required|string|max:255',
            'information' => 'nullable|string',
            'qty' => 'required|integer|min:1',
            'producer' => 'required|string|max:255',
            'supplier_id' => 'required|exists:supplier,id',
        ], [
            // Custom error messages dalam Bahasa Indonesia
            'product_name.required' => 'Nama produk wajib diisi.',
            'product_name.max' => 'Nama produk maksimal 255 karakter.',
            'unit.required' => 'Unit wajib dipilih.',
            'unit.in' => 'Unit yang dipilih tidak valid.',
            'type.required' => 'Tipe produk wajib diisi.',
            'type.max' => 'Tipe produk maksimal 255 karakter.',
            'qty.required' => 'Jumlah wajib diisi.',
            'qty.integer' => 'Jumlah harus berupa angka.',
            'qty.min' => 'Jumlah minimal 1.',
            'producer.required' => 'Produsen wajib diisi.',
            'producer.max' => 'Produsen maksimal 255 karakter.',
        ]);

        try {
            $product = Product::findOrFail($id);
            $product->update([
                'product_name' => $request->product_name,
                'unit' => $request->unit,
                'type' => $request->type,
                'information' => $request->information,
                'qty' => $request->qty,
                'producer' => $request->producer,
                'supplier_id' => $request->supplier_id,
            ]);

            return redirect()->back()->with('success', 'Produk berhasil diperbarui!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Gagal memperbarui produk. Silakan coba lagi.'])
                ->withInput();
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        if ($product) {
            $product->delete();
            return redirect()->back()->with('success', 'Product berhasil dihapus.');
        }
        return redirect()->back()->with('error', 'Product tidak ditemukan.');
    }

    public function exportExcel()
    {
        return Excel::download(new ProductsExport, 'products.xlsx');
    }


    public function exportPdf()
{
    $products = Product::with('supplier')->get();
    $periode_mulai = Product::min('created_at');
    $periode_selesai = Product::max('created_at');

    $pdf = Pdf::loadView('exports.product-pdf', compact('products', 'periode_mulai', 'periode_selesai'))
        ->setPaper('a4', 'landscape');

    return $pdf->download('product.pdf');
}

public function exportJpg()
{
    $products = Product::with('supplier')->get(); // Tambahkan with('supplier')
    $periode_mulai = Product::min('created_at');
    $periode_selesai = Product::max('created_at');
    
    $html = View::make('exports.product-pdf', compact('products', 'periode_mulai', 'periode_selesai'))->render();

    // Pastikan folder exports ada, jika tidak buat foldernya
    $exportDir = public_path('exports');
    if (!file_exists($exportDir)) {
        mkdir($exportDir, 0755, true);
    }

    $Path = public_path('exports/product.jpg');

    Browsershot::html($html)
        ->windowSize(1920, 1080) // Ubah ukuran agar lebih lebar untuk kolom supplier
        ->save($Path);

    // Download ke device user dan hapus file dari server setelah download
    return response()->download($Path)->deleteFileAfterSend(true);
}
}
