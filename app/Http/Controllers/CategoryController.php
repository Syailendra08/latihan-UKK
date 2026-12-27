<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.string' => 'Nama kategori wajib berupa teks.',
            'name.max' => 'Nama kategori tidak boleh lebih dari 100 karakter.',
            'name.unique' => 'Nama kategori sudah digunakan.',
            'description.string' => 'Deskripsi wajib berupa teks.',
        ]);

        $createdCategory = Category::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        if ($createdCategory) {
            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Kategori alat berhasil ditambahkan.');
        }

        return back()->with('error', 'Gagal membuat kategori. Mohon dicoba kembali.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.string' => 'Nama kategori wajib berupa teks.',
            'name.max' => 'Nama kategori tidak boleh lebih dari 100 karakter.',
            'name.unique' => 'Nama kategori sudah digunakan.',
            'description.string' => 'Deskripsi wajib berupa teks.',
        ]);

        $updateCategory = Category::where('id', $id)->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        if ($updateCategory) {
            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Kategori berhasil diperbarui!');
        }

        return back()->with('failed', 'Kategori gagal diperbarui!');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->tools()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih digunakan oleh data alat.'
            );
        }

        $deleteData = Category::where('id', $id)->delete();

        if ($deleteData) {
            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Kategori berhasil dihapus!');
        }
        return back()->with('failed', 'Kategori gagal dihapus. Silakan coba lagi.');
    }
}
