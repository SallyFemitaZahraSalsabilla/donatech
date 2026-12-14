<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * [ANGGOTA 1] CRUD Kategori Program Donasi.
 */
class CategoryController extends Controller
{
    /** READ - daftar kategori + pencarian. */
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount('programs')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->q.'%');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    /** CREATE - form tambah. */
    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category(['color' => 'emerald'])]);
    }

    /** CREATE - simpan data baru. */
    public function store(Request $request): RedirectResponse
    {
        Category::create($this->validated($request));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /** UPDATE - form edit. */
    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    /** UPDATE - simpan perubahan. */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /** DELETE - hapus kategori (ditolak jika masih dipakai program). */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->programs()->exists()) {
            return back()->with('error', 'Kategori "'.$category->name.'" masih digunakan oleh program donasi sehingga tidak dapat dihapus.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category?->id)],
            'color' => ['required', Rule::in(array_keys(Category::COLORS))],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
