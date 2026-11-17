<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller {
    public function index(Request $request) {
        $keyword = $request->input('q');
        $query = Supplier::query();

        if (!empty($keyword)) {
            $query->where(function($q) use ($keyword) {
                $q->where('kode_supplier', 'like', "%{$keyword}%")
                  ->orWhere('nama_supplier', 'like', "%{$keyword}%")
                  ->orWhere('alamat', 'like', "%{$keyword}%")
                  ->orWhere('legalitas', 'like', "%{$keyword}%")
                  ->orWhere('nomor_legalitas', 'like', "%{$keyword}%")
                  ->orWhere('pic', 'like', "%{$keyword}%")
                  ->orWhere('jabatan', 'like', "%{$keyword}%")
                  ->orWhere('telepon', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        $suppliers = $query->orderBy('id', 'desc')->get();
        $totalData = $suppliers->count();

        $dataEdit = null;
        if ($request->has('edit')) {
            $dataEdit = Supplier::find($request->input('edit'));
        }

        return view('supplier.index', compact('suppliers', 'totalData', 'keyword', 'dataEdit'));
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'kode_supplier' => 'required|string|max:20|unique:supplier,kode_supplier',
            'nama_supplier' => 'required|string|max:100',
            'alamat' => 'required|string',
            'legalitas' => 'required|string',
            'nomor_legalitas' => 'nullable|string|max:50',
            'pic' => 'required|string|max:100',
            'jabatan' => 'nullable|string|max:100',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email|max:100',
        ]);

        Supplier::create($validated);
        return redirect()->route('suppliers.index')->with('success', 'Data supplier berhasil ditambahkan.');
    }

    public function update(Request $request, $id) {
        $supplier = Supplier::findOrFail($id);
        $validated = $request->validate([
            'kode_supplier' => 'required|string|max:20|unique:supplier,kode_supplier,' . $id,
            'nama_supplier' => 'required|string|max:100',
            'alamat' => 'required|string',
            'legalitas' => 'required|string',
            'nomor_legalitas' => 'nullable|string|max:50',
            'pic' => 'required|string|max:100',
            'jabatan' => 'nullable|string|max:100',
            'telepon' => 'required|string|max:20',
            'email' => 'required|email|max:100',
        ]);

        $supplier->update($validated);
        return redirect()->route('suppliers.index')->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy($id) {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Data supplier berhasil dihapus.');
    }
}