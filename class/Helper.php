<?php
class Helper
{
    public static function e($nilai)
    {
        return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
    }

    public static function formatRupiah($angka)
    {
        return 'Rp ' . number_format((float)$angka, 0, ',', '.');
    }

    public static function kategori()
    {
        return [
            'Komputer'   => 'Komputer',
            'Elektronik' => 'Elektronik',
            'Hand Phone' => 'Hand Phone',
        ];
    }

    public static function csrfToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function csrfValid($token)
    {
        return is_string($token)
            && isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

        public static function redirect($url)
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Location: ' . $url);
        exit;
    }

    public static function validasiBarang(array $post)
    {
        $ambil = static fn($kunci) =>
            is_string($post[$kunci] ?? null) ? trim($post[$kunci]) : '';

        $data = [
            'nama'       => $ambil('nama'),
            'kategori'   => $ambil('kategori'),
            'harga_jual' => $ambil('harga_jual'),
            'harga_beli' => $ambil('harga_beli'),
            'stok'       => $ambil('stok'),
        ];
        $error = [];

        if ($data['nama'] === '') {
            $error[] = 'Nama barang wajib diisi.';
        } elseif (mb_strlen($data['nama']) > 50) {
            $error[] = 'Nama barang maksimal 50 karakter.';
        }

        if (!array_key_exists($data['kategori'], self::kategori())) {
            $error[] = 'Kategori tidak valid.';
        }

        foreach (['harga_jual' => 'Harga jual', 'harga_beli' => 'Harga beli'] as $kolom => $label) {
            if (!ctype_digit($data[$kolom]) || strlen($data[$kolom]) > 10) {
                $error[] = $label . ' harus berupa angka (tanpa titik, koma, atau "Rp"), maksimal 10 digit.';
            }
        }

        if (!ctype_digit($data['stok']) || strlen($data['stok']) > 4) {
            $error[] = 'Stok harus berupa angka 0 sampai 9999.';
        }

        return [$data, $error];
    }

    public static function uploadGambar($file, $folder)
    {
        // mengembalikan [namaFile|null, pesanError|null]
        $kode = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($kode === UPLOAD_ERR_NO_FILE) {
            return [null, null]; // tidak ada file dipilih, bukan kesalahan
        }
        if ($kode !== UPLOAD_ERR_OK) {
            return [null, 'Upload gambar gagal (kode ' . $kode . ').'];
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            return [null, 'Ukuran gambar maksimal 2 MB.'];
        }

        $diizinkan = [
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'gif'  => 'image/gif',
            'webp' => 'image/webp',
        ];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!isset($diizinkan[$ext])) {
            return [null, 'Format gambar harus JPG, PNG, GIF, atau WEBP.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        if ($finfo->file($file['tmp_name']) !== $diizinkan[$ext]) {
            return [null, 'Isi file tidak sesuai dengan format gambar.'];
        }

        $nama = bin2hex(random_bytes(8)) . '.' . $ext;
        $tujuan = rtrim($folder, '/\\') . DIRECTORY_SEPARATOR . $nama;
        if (!move_uploaded_file($file['tmp_name'], $tujuan)) {
            return [null, 'Gagal menyimpan file gambar.'];
        }
        return [$nama, null];
    }
}