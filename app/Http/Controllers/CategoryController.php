<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryController extends Controller
{
    protected $categoryRepository;
    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * Menampilkan halaman daftar semua kategori.
     */
    public function index()
    {

        $categories = $this->categoryRepository->getAll();

        return view('categories.index', [
            'categories' => $categories
        ]);
    }
    /**
     * CREATE 
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Menyimpan data kategori baru dari form.
     * 
     */
    public function store(Request $request)
    {
   
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);


        $this->categoryRepository->create($data);


        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * SHOW
     */
    public function show($id)
    {
        $category = $this->categoryRepository->findById($id);

        return view('categories.show', ['category' => $category]);
    }

    /**
     * EDIT
     * 
     */
    public function edit($id)
    {
        $category = $this->categoryRepository->findById($id);

        return view('categories.edit', ['category' => $category]);
    }

    /**
     * UPDATE
     * 
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate(['name' => 'required|string|max:255|unique:categories,name,'.$id]);

        $this->categoryRepository->update($id, $data);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * DESTROY 
     * 
     */
    public function destroy($id)
    {
        $this->categoryRepository->delete($id);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}