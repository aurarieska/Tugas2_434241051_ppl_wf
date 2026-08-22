<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdukController extends Controller
{
    /**
     * Data contoh. Pada Modul 4 data ini akan diganti
     * dengan hasil kueri model Eloquent ke PostgreSQL.
     */
    private array $produk = [
        ['id' => 1, 'nama' => 'Keyboard Mekanik',  'harga' => 750000,  'kategori' => 'aksesoris'],
        ['id' => 2, 'nama' => 'Monitor 24 inci',   'harga' => 1850000, 'kategori' => 'elektronik'],
        ['id' => 3, 'nama' => 'Mouse Nirkabel',    'harga' => 220000,  'kategori' => 'aksesoris'],
        ['id' => 4, 'nama' => 'SSD NVMe 1 TB',     'harga' => 1150000, 'kategori' => 'komponen'],
    ];

    /** Menampilkan seluruh produk. */
    public function index(Request $request): View
    {
        $kategori = $request->query('kategori');

        $data = $kategori
            ? array_values(array_filter(
                $this->produk,
                fn (array $p): bool => $p['kategori'] === $kategori
            ))
            : $this->produk;

        // Controller hanya memilih view dan mengirim data.
        return view('produk.index', [
            'produk'   => $data,
            'kategori' => $kategori,
        ]);
    }

    /** Menampilkan produk berdasarkan kategori. */
    public function byKategori(string $nama): View
    {
        $data = array_values(array_filter(
            $this->produk,
            fn (array $p): bool => $p['kategori'] === $nama
        ));

        return view('produk.index', [
            'produk'   => $data,
            'kategori' => $nama,
        ]);
    }

    /** Menampilkan satu produk berdasarkan id. */
    public function show(int $id): View
    {
        $item = collect($this->produk)->firstWhere('id', $id);

        abort_if($item === null, 404, 'Produk tidak ditemukan.');

        return view('produk.show', ['produk' => $item]);
    }
}
