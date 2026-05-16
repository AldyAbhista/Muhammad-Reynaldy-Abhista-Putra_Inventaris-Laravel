<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang; // WAJIB: Agar controller bisa mengakses tabel barang

class AdminController extends Controller
{
    // Menampilkan Halaman Dashboard Utama
    public function admin()
    {
        return view('admin.beranda');
    }

    // Menampilkan Tabel Daftar Barang (Read)
    public function barang()
    {
        $data = Barang::paginate(2); // Menampilkan 2 data per halaman
        return view('admin.barang.index', compact('data'));
    }

    // Menampilkan Form Tambah Barang
    public function tambah_barang()
    {
        return view('admin.barang.tambah');
    }

    // Menyimpan Data Barang Baru ke Database (Create)
    public function simpan_barang(Request $req)
    {
        Barang::create($req->all()); // Mengambil semua inputan form
        notify()->success('Berhasil Disimpan'); // Notifikasi sukses
        return redirect('/admin/barang');
    }

    // Menampilkan Form Edit Barang berdasarkan ID
    public function edit_barang($id)
    {
        $data = Barang::find($id); // Cari data yang mau diedit
        return view('admin.barang.edit', compact('data'));
    }

    // Memperbarui Data Barang di Database (Update)
    public function update_barang(Request $req, $id)
    {
        Barang::find($id)->update($req->all());
        notify()->info('Berhasil Diupdate');
        return redirect('/admin/barang');
    }

    // Menghapus Data Barang (Delete)
    public function delete_barang($id)
    {
        Barang::find($id)->delete();
        emotify('success', 'Berhasil Di Hapus');
        return back();
    }
}