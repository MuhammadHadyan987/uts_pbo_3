<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\Request;
class EquipmentController extends EquipmentController
{
// 1. READ: Menampilkan daftar peralatan beserta nama kategorinya
public function index()
{
$equipments = Equipment::with('category')->latest()->get();
return view('equipments.index', compact('equipments'));
}
// 2. CREATE (Form): Mengirim daftar kategori untuk dropdown pilihan
public function create()
{
$categories = Category::all();
return view('equipments.create', compact('categories'));
}
// 3. CREATE (Simpan): Menyimpan record baru ke tabel equipments
public function store(Request $request)
{
Equipment::create($request->all());
return redirect()->route('equipments.index')
->with('success', 'Data peralatan berhasil ditambahkan.');
}
// 4. UPDATE (Form): Mengambil data spesifik berdasarkan ID
public function edit(string $id)
{
$equipment = Equipment::findOrFail($id);
$categories = Category::all();
return view('equipments.edit', compact('equipment', 'categories'));
}
// 5. UPDATE (Simpan): Memperbarui record di database
public function update(Request $request, string $id)
{
$equipment = Equipment::findOrFail($id);
$equipment->update($request->all());
return redirect()->route('equipments.index')
->with('success', 'Data peralatan berhasil diperbarui.');
}
// 6. DELETE: Menghapus record dari database
public function destroy(string $id)
{
$equipment = Equipment::findOrFail($id);
$equipment->delete();
return redirect()->route('equipments.index')
->with('success', 'Data peralatan berhasil dihapus.');
}
}