<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryController extends Controller
{
    // Atribut untuk menyimpan object repository
    protected $categoryRepository;
    
    // Meminta object repository melalui constructor (Dependency Injection)
    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * Menampilkan halaman daftar semua kategori.
     */
    public function index()
    {
        // 1. Controller meminta untuk mengambil seluruh kategori
        $categories = $this->categoryRepository->getAll();

        // 2. Controller menampilkan hasilnya ke pengguna dalam sebuah view
        return view('categories.index', [
            'categories' => $categories
        ]);
    }
    /**
     * CREATE (Form Tambah)
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Menyimpan data kategori baru dari form.
     * Ini adalah method yang dipanggil untuk route POST /categories
     */
    public function store(Request $request)
    {
        //Validasi
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        //Controller membuat kaegori baru dengan data yg sudah diinput
        $this->categoryRepository->create($data);

        // Controller mengarahkan user kembali ke halaman daftar kategori
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * SHOW (Lihat Detail)
     */
    public function show($id)
    {
        $category = $this->categoryRepository->findById($id);

        return view('categories.show', ['category' => $category]);
    }

    /**
     * EDIT (Form Ubah)
     * Menampilkan halaman dengan form untuk mengubah data kategori.
     */
    public function edit($id)
    {
        $category = $this->categoryRepository->findById($id);

        // Anda perlu membuat file view di:
        // resources/views/categories/edit.blade.php
        return view('categories.edit', ['category' => $category]);
    }

    /**
     * UPDATE (Proses Ubah)
     * Memperbarui data kategori di database berdasarkan data dari form `edit`.
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate(['name' => 'required|string|max:255|unique:categories,name,'.$id]);

        $this->categoryRepository->update($id, $data);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * DESTROY (Proses Hapus)
     * Menghapus data kategori dari database.
     */
    public function destroy($id)
    {
        $this->categoryRepository->delete($id);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}