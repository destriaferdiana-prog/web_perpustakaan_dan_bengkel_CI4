<?php

namespace App\Controllers;

use App\Models\KategoriPartModel;
use App\Models\SukuCadangModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class SukuCadang extends BaseController
{
    protected $helpers = ['form'];

    private const FOLDER_FOTO = 'uploads/suku_cadang/';

    /**
     * Aturan validasi. $id diisi saat edit agar kode_part milik sendiri
     * tidak dianggap duplikat.
     */
    private function aturan(?int $id = null): array
    {
        $pesan = [
            'required'              => '{field} wajib diisi.',
            'min_length'            => '{field} minimal {param} karakter.',
            'max_length'            => '{field} maksimal {param} karakter.',
            'is_unique'             => '{field} sudah dipakai, gunakan kode lain.',
            'is_not_unique'         => '{field} tidak valid.',
            'is_natural'            => '{field} harus berupa angka bulat 0 atau lebih.',
            'is_natural_no_zero'    => '{field} harus berupa angka bulat lebih dari 0.',
            'greater_than_equal_to' => '{field} minimal Rp 1.000.',
            'is_image'              => '{field} harus berupa gambar.',
            'mime_in'               => '{field} harus berformat JPG atau PNG.',
            'max_size'              => '{field} terlalu besar, maksimal 1 MB.',
        ];

        $aturan = [
            'kode_part' => [
                'label'  => 'Kode part', 'errors' => $pesan,
                'rules'  => 'required|min_length[3]|max_length[20]'
                          . '|is_unique[suku_cadang.kode_part,id,' . ($id ?? 0) . ']',
            ],
            'nama_part' => [
                'label'  => 'Nama part', 'errors' => $pesan,
                'rules'  => 'required|min_length[3]|max_length[100]',
            ],
            'kategori_id' => [
                'label'  => 'Kategori', 'errors' => $pesan,
                'rules'  => 'required|is_natural_no_zero|is_not_unique[kategori_part.id]',
            ],
            'harga' => [
                'label' => 'Harga', 'errors' => $pesan,
                'rules' => 'required|is_natural_no_zero|greater_than_equal_to[1000]',
            ],
            'stok' => [
                'label' => 'Stok', 'errors' => $pesan,
                'rules' => 'required|is_natural',
            ],
        ];

        // Foto bersifat opsional: divalidasi hanya jika pengguna memilih file.
        $file = $this->request->getFile('foto');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $aturan['foto'] = [
                'label' => 'Foto', 'errors' => $pesan,
                'rules' => 'is_image[foto]'
                         . '|mime_in[foto,image/jpg,image/jpeg,image/png]'
                         . '|max_size[foto,1024]',
            ];
        }

        return $aturan;
    }

    /** Memindahkan foto ke public/uploads. Hasil: nama file, atau null. */
    private function simpanFoto(): ?string
    {
        $file = $this->request->getFile('foto');
        if ($file === null || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $nama = $file->getRandomName();
        $file->move(FCPATH . self::FOLDER_FOTO, $nama);

        return $nama;
    }

    private function hapusFile(?string $nama): void
    {
        if ($nama && is_file(FCPATH . self::FOLDER_FOTO . $nama)) {
            unlink(FCPATH . self::FOLDER_FOTO . $nama);
        }
    }

    public function index()
    {
        $model      = new SukuCadangModel();
        $keyword    = $this->request->getGet('q');
        $kategoriId = (int) $this->request->getGet('kategori');

        return view('suku_cadang/index', [
            'title'      => 'Stok Suku Cadang',
            'part'       => $model->daftar($keyword, $kategoriId ?: null, 5),
            'pager'      => $model->pager,
            'keyword'    => $keyword,
            'kategoriId' => $kategoriId,
            'kategori'   => (new KategoriPartModel())->findAll(),
        ]);
    }

    public function tambah()
    {
        return view('suku_cadang/form', [
            'title'    => 'Tambah Suku Cadang',
            'aksi'     => site_url('suku-cadang/simpan'),
            'kategori' => (new KategoriPartModel())->findAll(),
        ]);
    }

    public function simpan()
    {
        if (! $this->validate($this->aturan())) {
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost(
            ['kode_part', 'nama_part', 'kategori_id', 'harga', 'stok']
        );
        $data['foto'] = $this->simpanFoto();
        (new SukuCadangModel())->insert($data);

        return redirect()->to('/suku-cadang')
                         ->with('success', 'Suku cadang berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $part = (new SukuCadangModel())->find($id);
        if (! $part) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('suku_cadang/form', [
            'title'    => 'Edit Suku Cadang',
            'aksi'     => site_url('suku-cadang/update/' . $id),
            'part'     => $part,
            'kategori' => (new KategoriPartModel())->findAll(),
        ]);
    }

    public function update($id)
    {
        $model = new SukuCadangModel();
        $part  = $model->find($id);
        if (! $part) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! $this->validate($this->aturan((int) $id))) {
            return redirect()->back()->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost(
            ['kode_part', 'nama_part', 'kategori_id', 'harga', 'stok']
        );

        // Ganti foto hanya jika ada file baru; file lama dihapus dari disk.
        $fotoBaru = $this->simpanFoto();
        if ($fotoBaru !== null) {
            $this->hapusFile($part['foto']);
            $data['foto'] = $fotoBaru;
        }

        $model->update($id, $data);

        return redirect()->to('/suku-cadang')
                         ->with('success', 'Suku cadang berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $model = new SukuCadangModel();
        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Soft delete: baris ditandai terhapus, file foto dibiarkan.
        $model->delete($id);

        return redirect()->to('/suku-cadang')
                         ->with('success', 'Suku cadang berhasil dihapus.');
    }
}
