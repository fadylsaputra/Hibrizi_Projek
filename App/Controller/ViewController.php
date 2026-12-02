<?php
require_once 'App/Config/DatabaseConfig.php';
require_once 'App/Models/ProductModel.php';
require_once 'App/Models/BannerModel.php';



class ViewController {

    public function beranda() {

        $database = new Database();
        $db = $database->getConnection();

        // Produk
        $productModel = new Product($db);
        $products = $productModel->getAllProducts();

        // Banner
        $bannerModel = new Banner($db);
        $banners = $bannerModel->getActiveBanners();

    require_once 'App/Public/Views/beranda.php';
    }

    public function login() {
        require_once 'App/Public/Views/login.php';
    }

    public function register() {

        // Membuat token CSRF untuk form registrasi (diverifikasi di index.php)
        $_SESSION['register_token'] = bin2hex(random_bytes(32));

        require_once 'App/Public/Views/register.php';

    }

    // ===== Halaman publik tambahan =====

    public function category($kategori) {

        $database = new Database();
        $db = $database->getConnection();

        $productModel = new Product($db);

        $judul = $kategori === 'iphone' ? 'iPhone' : 'Android';
        $products = $productModel->getByCategory($kategori);

        require_once 'App/Public/Views/kategori.php';
    }

    public function detailProduk() {

        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID produk tidak valid.");
        }

        $database = new Database();
        $db = $database->getConnection();

        $productModel = new Product($db);
        $product = $productModel->getProductById($id);

        if (!$product) {
            http_response_code(404);
            exit("Produk tidak ditemukan.");
        }

        require_once 'App/Public/Views/detailProduk.php';
    }

    // ===== Dashboard admin =====

    public function dashboard() {

        $database = new Database();
        $db = $database->getConnection();

        $productStats = (new Product($db))->getStats();
        $bannerStats = (new Banner($db))->getStats();

        require_once 'App/Public/Views/Admin/dashboard.php';
    }

    // Menyimpan gambar upload dan mengembalikan nama file (atau exit jika gagal)
    private function uploadImage($field, $uploadDir) {

        if (
            !isset($_FILES[$field]) ||
            $_FILES[$field]['error'] !== UPLOAD_ERR_OK
        ) {
            exit("Gambar gagal diunggah.");
        }

        $tmpName = $_FILES[$field]['tmp_name'];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($tmpName);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            exit("Format gambar harus JPG, PNG, atau WEBP.");
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (!move_uploaded_file($tmpName, $uploadDir . $fileName)) {
            exit("Gagal menyimpan gambar.");
        }

        return $fileName;
    }

    // Mengubah input datetime-local menjadi format DATETIME MySQL
    private function toDatetime($value) {
        return !empty($value) ? str_replace('T', ' ', $value) . ':00' : null;
    }

    // Menghapus file lama dengan aman (basename mencegah path traversal)
    private function removeFile($dir, $fileName) {

        if (!$fileName) {
            return;
        }

        $path = $dir . basename($fileName);

        if (is_file($path)) {
            unlink($path);
        }
    }

    public function createProduct() {

    
        require_once 'App/Public/Views/Admin/create.php';
    }

    public function products() {

        $database = new Database();
        $db = $database->getConnection();

        $productModel = new Product($db);

        $products = $productModel->getAllProducts();

        require_once 'App/Public/Views/Admin/products.php';
    }

    public function storeProduct() {

    // 1. Membuat koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // 2. Membuat objek Product
        $productModel = new Product($db);

        // 3. Memeriksa apakah foto berhasil dikirim
        if (
            !isset($_FILES['foto']) ||
            $_FILES['foto']['error'] !== UPLOAD_ERR_OK
        ) {
            die("Foto gagal diunggah.");
        }

        // 4. Memeriksa jenis file gambar
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['foto']['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mime])) {
            die("Format foto harus JPG, PNG, atau WEBP.");
        }

        // 5. Membuat nama file unik
        $foto = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

        // 6. Memindahkan foto ke folder Uploads
        $uploadDir = 'App/Public/Uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (!move_uploaded_file(
            $_FILES['foto']['tmp_name'],
            $uploadDir . $foto
        )) {
            die("Foto gagal disimpan.");
        }

        // 7. Mengumpulkan data dari form
        $data = [
            'nama_produk' => $_POST['nama_produk'],
            'merek' => $_POST['merek'],
            'harga' => $_POST['harga'],
            'stok' => $_POST['stok'],
            'kondisi' => $_POST['kondisi'],
            'warna' => $_POST['warna'],
            'ram' => $_POST['ram'],
            'memori_internal' => $_POST['memori_internal'],
            'deskripsi' => $_POST['deskripsi'],
            'foto' => $foto
        ];

        // 8. Menyimpan produk ke database
        $result = $productModel->createProduct($data);

        if ($result) {
            header('Location: index.php?action=products-admin');
            exit;
        }

        die("Produk gagal disimpan.");
    }


    public function editProduct() {

        // 1. Mengambil ID dari URL
        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID produk tidak valid.");
        }

        // 2. Koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // 3. Membuat objek Product
        $productModel = new Product($db);

        // 4. Mengambil produk berdasarkan ID
        $product = $productModel->getProductById($id);

        // 5. Memeriksa apakah produk ditemukan
        if (!$product) {
            http_response_code(404);
            exit("Produk tidak ditemukan.");
        }

        // 6. Menampilkan halaman edit
        require_once 'App/Public/Views/Admin/edit.php';
    }

    public function updateProduct() {

        // 1. Mengambil ID produk dari URL
        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID produk tidak valid.");
        }

        // 2. Membuat koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // 3. Membuat objek Product
        $productModel = new Product($db);

        // 4. Mengambil data produk lama
        $product = $productModel->getProductById($id);

        if (!$product) {
            http_response_code(404);
            exit("Produk tidak ditemukan.");
        }

        // 5. Menentukan foto yang digunakan
        $foto = $product['foto'];

        // 6. Memeriksa apakah admin mengunggah foto baru
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
                exit("Foto gagal diunggah.");
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['foto']['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mime])) {
                exit("Format foto harus JPG, PNG, atau WEBP.");
            }

            $newFoto = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];

            $uploadDir = 'App/Public/Uploads/';

            if (!move_uploaded_file(
                $_FILES['foto']['tmp_name'],
                $uploadDir . $newFoto
            )) {
                exit("Foto gagal disimpan.");
            }

            $foto = $newFoto;
        }

        // 7. Mengumpulkan data dari form
        $data = [
            'nama_produk' => $_POST['nama_produk'],
            'merek' => $_POST['merek'],
            'harga' => $_POST['harga'],
            'stok' => $_POST['stok'],
            'kondisi' => $_POST['kondisi'],
            'warna' => $_POST['warna'],
            'ram' => $_POST['ram'],
            'memori_internal' => $_POST['memori_internal'],
            'deskripsi' => $_POST['deskripsi'],
            'foto' => $foto
        ];

        // 8. Memperbarui database
        $result = $productModel->updateProduct($id, $data);

        if ($result) {
            header('Location: index.php?action=products-admin');
            exit;
        }

        exit("Produk gagal diperbarui.");
    }

    public function deleteProduct() {

        // 1. Mengambil ID dari URL
        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID produk tidak valid.");
        }

        // 2. Koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // 3. Membuat objek Product
        $productModel = new Product($db);

        // 4. Memeriksa apakah produk tersedia
        $product = $productModel->getProductById($id);

        if (!$product) {
            http_response_code(404);
            exit("Produk tidak ditemukan.");
        }

        // 5. Menghapus produk dari database
        $result = $productModel->deleteProduct($id);

        if ($result) {
            // Hapus juga file foto dari folder Uploads
            $this->removeFile('App/Public/Uploads/', $product['foto']);
            header('Location: index.php?action=products-admin');
            exit;
        }

        exit("Produk gagal dihapus.");
    }

    public function banners() {

        $database = new Database();
        $db = $database->getConnection();

        $bannerModel = new Banner($db);

        $banners = $bannerModel->getAllBanners();

        require_once 'App/Public/Views/Admin/banner/banner.php';
    }

    public function createBanner() {

        require_once 'App/Public/Views/Admin/banner/createBanner.php';
    }

    public function editBanner() {

        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID banner tidak valid.");
        }

        $database = new Database();
        $db = $database->getConnection();

        $bannerModel = new Banner($db);
        $banner = $bannerModel->getBannerById($id);

        if (!$banner) {
            http_response_code(404);
            exit("Banner tidak ditemukan.");
        }

        require_once 'App/Public/Views/Admin/banner/editBanner.php';
    }

    public function updateBanner() {

        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID banner tidak valid.");
        }

        $database = new Database();
        $db = $database->getConnection();

        $bannerModel = new Banner($db);
        $banner = $bannerModel->getBannerById($id);

        if (!$banner) {
            http_response_code(404);
            exit("Banner tidak ditemukan.");
        }

        $uploadDir = 'App/Public/Uploads/Banner/';
        $gambar = $banner['gambar'];

        // Gambar baru bersifat opsional
        if (
            isset($_FILES['gambar']) &&
            $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $gambar = $this->uploadImage('gambar', $uploadDir);
        }

        $data = [
            'product_id' => $banner['product_id'],
            'jenis' => $_POST['jenis'],
            'judul' => $_POST['judul'],
            'deskripsi' => $_POST['deskripsi'] ?? '',
            'gambar' => $gambar,
            'link' => !empty($_POST['link']) ? $_POST['link'] : null,
            'status' => $_POST['status'],
            'urutan' => $_POST['urutan'] ?? 0,
            'mulai_tampil' => $this->toDatetime($_POST['mulai_tampil'] ?? ''),
            'selesai_tampil' => $this->toDatetime($_POST['selesai_tampil'] ?? '')
        ];

        if ($bannerModel->updateBanner($id, $data)) {

            // Hapus gambar lama jika diganti
            if ($gambar !== $banner['gambar']) {
                $this->removeFile($uploadDir, $banner['gambar']);
            }

            header('Location: index.php?action=banners');
            exit;
        }

        exit("Banner gagal diperbarui.");
    }

    public function deleteBanner() {

        $id = $_GET['id'] ?? null;

        if (!$id || !ctype_digit((string) $id)) {
            http_response_code(400);
            exit("ID banner tidak valid.");
        }

        $database = new Database();
        $db = $database->getConnection();

        $bannerModel = new Banner($db);
        $banner = $bannerModel->getBannerById($id);

        if (!$banner) {
            http_response_code(404);
            exit("Banner tidak ditemukan.");
        }

        if ($bannerModel->deleteBanner($id)) {
            $this->removeFile('App/Public/Uploads/Banner/', $banner['gambar']);
            header('Location: index.php?action=banners');
            exit;
        }

        exit("Banner gagal dihapus.");
    }

    
    public function storeBanner() {

        // 1. Koneksi database
        $database = new Database();
        $db = $database->getConnection();

        // 2. Membuat objek Banner
        $bannerModel = new Banner($db);

        // 3. Mengambil data form
        $data = [
            'product_id' => null,
            'jenis' => $_POST['jenis'],
            'judul' => $_POST['judul'],
            'deskripsi' => $_POST['deskripsi'] ?? '',
            'gambar' => '',
            'link' => $_POST['link'] ?? null,
            'status' => $_POST['status'],
            'urutan' => $_POST['urutan'] ?? 0,
            'mulai_tampil' => !empty($_POST['mulai_tampil'])
                ? str_replace('T', ' ', $_POST['mulai_tampil']) . ':00'
                : null,
            'selesai_tampil' => !empty($_POST['selesai_tampil'])
                ? str_replace('T', ' ', $_POST['selesai_tampil']) . ':00'
                : null
        ];

        // 4. Upload gambar
        $fileName = $this->uploadImage('gambar', 'App/Public/Uploads/Banner/');

        $data['gambar'] = $fileName;

        // 7. Simpan ke database
        $result = $bannerModel->createBanner($data);

        if ($result) {
            header('Location: index.php?action=banners');
            exit;
        }

        exit("Banner gagal disimpan.");
}

}