<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('menus')->orderBy('name')->get();

        return view('categories.index', [
            'pageTitle' => 'Kategori Menu',
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $slug = Str::slug($request->input('name'));
        $request->merge(['slug' => $slug]);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'max:50', 'unique:categories,name'],
            'slug' => ['required', 'unique:categories,slug'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori ini sudah ada.',
            'slug.unique' => 'Kategori ini sudah ada.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('open_modal', 'create');
        }

        Category::create([
            'name' => $request->input('name'),
            'slug' => $slug,
            'description' => $request->input('description'),
        ]);

        return redirect()->route('categories.index')
            ->with('toast', ['icon' => 'success', 'title' => 'Kategori disimpan.']);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $slug = Str::slug($request->input('name'));
        $request->merge(['slug' => $slug]);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'max:50', Rule::unique('categories', 'name')->ignore($category->id)],
            'slug' => ['required', Rule::unique('categories', 'slug')->ignore($category->id)],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Kategori ini sudah ada.',
            'slug.unique' => 'Kategori ini sudah ada.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('open_modal', 'edit-' . $category->id);
        }

        $category->update([
            'name' => $request->input('name'),
            'slug' => $slug,
            'description' => $request->input('description'),
        ]);

        return redirect()->route('categories.index')
            ->with('toast', ['icon' => 'success', 'title' => 'Kategori disimpan.']);
    }

    public function destroy(Category $category): RedirectResponse
    {
        $count = $category->menus()->count();
        if ($count > 0) {
            return back()->with('error', "Masih ada {$count} menu di kategori ini. Pindahkan dulu.");
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('toast', ['icon' => 'success', 'title' => 'Kategori dihapus.']);
    }
}
