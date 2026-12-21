<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::with('category')->orderBy('name')->get();

        return view('menus.index', [
            'pageTitle' => 'Katalog Menu',
            'menus' => $menus,
        ]);
    }

    public function create(): View
    {
        return view('menus.create', [
            'pageTitle' => 'Tambah Menu',
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'gt:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'name.required' => 'Nama menu wajib diisi.',
            'category_id.required' => 'Pilih salah satu kategori.',
            'price.required' => 'Harga harus angka lebih dari 0.',
            'price.gt' => 'Harga harus angka lebih dari 0.',
            'stock.required' => 'Stok harus bilangan bulat 0 atau lebih.',
            'stock.integer' => 'Stok harus bilangan bulat 0 atau lebih.',
            'stock.min' => 'Stok harus bilangan bulat 0 atau lebih.',
            'photo.mimes' => 'Gunakan file JPG atau PNG.',
            'photo.image' => 'Gunakan file JPG atau PNG.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $originalFilename = null;
        $encryptedFilename = null;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $originalFilename = $file->getClientOriginalName();
            $encryptedFilename = $file->hashName();
            $file->storeAs('menus', $encryptedFilename, 'public');
        }

        Menu::create([
            'name' => $request->input('name'),
            'category_id' => $request->input('category_id'),
            'price' => $request->input('price'),
            'stock' => $request->input('stock'),
            'description' => $request->input('description'),
            'original_filename' => $originalFilename,
            'encrypted_filename' => $encryptedFilename,
        ]);

        return redirect()->route('menus.index')
            ->with('toast', ['icon' => 'success', 'title' => 'Menu disimpan.']);
    }

    public function show(Menu $menu): View
    {
        $menu->load('category');
        return view('menus.show', [
            'pageTitle' => $menu->name,
            'menu' => $menu,
        ]);
    }

    public function edit(Menu $menu): View
    {
        return view('menus.edit', [
            'pageTitle' => 'Edit Menu',
            'menu' => $menu,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'gt:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'name.required' => 'Nama menu wajib diisi.',
            'category_id.required' => 'Pilih salah satu kategori.',
            'price.required' => 'Harga harus angka lebih dari 0.',
            'price.gt' => 'Harga harus angka lebih dari 0.',
            'stock.integer' => 'Stok harus bilangan bulat 0 atau lebih.',
            'stock.min' => 'Stok harus bilangan bulat 0 atau lebih.',
            'photo.mimes' => 'Gunakan file JPG atau PNG.',
            'photo.image' => 'Gunakan file JPG atau PNG.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['name', 'category_id', 'price', 'stock', 'description']);

        if ($request->hasFile('photo')) {
            if ($menu->encrypted_filename && Storage::disk('public')->exists('menus/' . $menu->encrypted_filename)) {
                Storage::disk('public')->delete('menus/' . $menu->encrypted_filename);
            }

            $file = $request->file('photo');
            $data['original_filename'] = $file->getClientOriginalName();
            $data['encrypted_filename'] = $file->hashName();
            $file->storeAs('menus', $data['encrypted_filename'], 'public');
        }

        $menu->update($data);

        return redirect()->route('menus.index')
            ->with('toast', ['icon' => 'success', 'title' => 'Menu diperbarui.']);
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        if ($menu->orderDetails()->exists()) {
            return back()->with('error', 'Menu ini ada di riwayat transaksi. Ubah stok menjadi 0 agar tidak dijual.');
        }

        if ($menu->encrypted_filename && Storage::disk('public')->exists('menus/' . $menu->encrypted_filename)) {
            Storage::disk('public')->delete('menus/' . $menu->encrypted_filename);
        }

        $menu->delete();

        return redirect()->route('menus.index')
            ->with('toast', ['icon' => 'success', 'title' => 'Menu dihapus.']);
    }

    public function downloadPhoto(Menu $menu): StreamedResponse|RedirectResponse
    {
        if (! $menu->encrypted_filename || ! Storage::disk('public')->exists('menus/' . $menu->encrypted_filename)) {
            return back()->with('error', 'Foto menu belum tersedia.');
        }

        return Storage::disk('public')->download(
            'menus/' . $menu->encrypted_filename,
            $menu->original_filename ?? ($menu->encrypted_filename)
        );
    }
}
