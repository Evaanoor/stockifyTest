<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\SupplierRepositoryInterface;
//use App\Repositories\Interfaces\SupplierRepositoryInterface;

class SupplierController extends Controller
{
    protected $supplierRepository;

    public function __construct(SupplierRepositoryInterface $supplierRepository)
    {
        $this->supplierRepository = $supplierRepository;
    }

    /**
     * Menampilkan daftar semua supplier.
     */
    public function index()
    {
        $suppliers = $this->supplierRepository->getAll();
        return view('suppliers.index', ['suppliers' => $suppliers]);
    }

    /**
     * Menampilkan form untuk membuat supplier baru.
     */
    public function create()
    {
        return view('suppliers.create');
    }

    /**
     * Menyimpan supplier baru ke database
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $this->supplierRepository->create($data);

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit supplier
     */
    public function edit($id)
    {
        $supplier = $this->supplierRepository->findById($id);
        return view('suppliers.edit', ['supplier' => $supplier]);
    }

    /**
     * Memperbarui data supplier di database
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $this->supplierRepository->update($id, $data);

        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil diperbarui!');
    }

    /**
     * Menghapus supplier dari database
     */
    public function destroy($id)
    {
        $this->supplierRepository->delete($id);
        return redirect()->route('suppliers.index')->with('success', 'Supplier berhasil dihapus!');
    }
}